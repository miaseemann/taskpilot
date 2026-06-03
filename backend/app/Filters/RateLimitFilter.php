<?php

namespace App\Filters;

use App\Libraries\JsonStorage;
use App\Libraries\SecurityService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RateLimitFilter implements FilterInterface
{
    /**
     * Standard: 60 Requests pro Minute/IP.
     * Route optional: ['filter' => 'rateLimit:20,60']
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $limit = isset($arguments[0]) ? (int) $arguments[0] : 60;
        $seconds = isset($arguments[1]) ? (int) $arguments[1] : 60;

        $ip = $request->getIPAddress();
        $key = hash('sha256', $ip . '|' . $request->getUri()->getPath());
        $now = time();

        $storage = new JsonStorage('rate_limits.json');
        $items = $storage->all();

        $current = null;

        foreach ($items as &$item) {
            if (($item['key'] ?? '') === $key) {
                $current = &$item;
                break;
            }
        }

        if (! $current) {
            $items[] = [
                'key' => $key,
                'ip' => $ip,
                'path' => $request->getUri()->getPath(),
                'count' => 1,
                'window_start' => $now,
            ];

            $storage->save($this->clean($items, $now, $seconds));

            return;
        }

        if (($now - (int) $current['window_start']) > $seconds) {
            $current['count'] = 1;
            $current['window_start'] = $now;

            $storage->save($this->clean($items, $now, $seconds));

            return;
        }

        $current['count'] = ((int) $current['count']) + 1;

        if ($current['count'] > $limit) {
            $storage->save($this->clean($items, $now, $seconds));

            (new SecurityService())->log('rate_limit', 'Rate Limit überschritten.', $request, [
                'limit' => $limit,
                'seconds' => $seconds,
            ]);

            return service('response')
                ->setStatusCode(429)
                ->setJSON([
                    'success' => false,
                    'message' => 'Zu viele Anfragen. Bitte später erneut versuchen.',
                ]);
        }

        $storage->save($this->clean($items, $now, $seconds));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }

    private function clean(array $items, int $now, int $seconds): array
    {
        return array_values(array_filter($items, static function ($item) use ($now, $seconds) {
            return isset($item['window_start']) && ($now - (int) $item['window_start']) <= ($seconds * 2);
        }));
    }
}