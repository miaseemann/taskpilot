<?php

namespace App\Libraries;

use CodeIgniter\HTTP\IncomingRequest;

class SecurityService
{
    private JsonStorage $logStorage;
    private JsonStorage $attemptStorage;

    public function __construct()
    {
        $this->logStorage = new JsonStorage('security_log.json');
        $this->attemptStorage = new JsonStorage('login_attempts.json');
    }

    public function log(string $type, string $message, ?IncomingRequest $request = null, array $context = []): void
    {
        $logs = $this->logStorage->all();

        $logs[] = [
            'id' => count($logs) + 1,
            'type' => $type,
            'message' => $message,
            'ip' => $request ? $request->getIPAddress() : null,
            'user_agent' => $request ? substr($request->getUserAgent()->getAgentString(), 0, 255) : null,
            'context' => $context,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        /**
         * Log begrenzen, damit JSON nicht endlos wächst.
         */
        $logs = array_slice($logs, -500);

        $this->logStorage->save($logs);
    }

    public function isLoginBlocked(string $email, string $ip): bool
    {
        $attempts = $this->attemptStorage->all();
        $now = time();

        foreach ($attempts as $item) {
            if (
                ($item['email'] ?? '') === $email &&
                ($item['ip'] ?? '') === $ip &&
                isset($item['blocked_until']) &&
                strtotime($item['blocked_until']) > $now
            ) {
                return true;
            }
        }

        return false;
    }

    public function registerFailedLogin(string $email, string $ip): void
    {
        $attempts = $this->attemptStorage->all();
        $now = time();
        $windowSeconds = 15 * 60;
        $maxAttempts = 5;
        $blockSeconds = 15 * 60;

        $found = false;

        foreach ($attempts as &$item) {
            if (($item['email'] ?? '') === $email && ($item['ip'] ?? '') === $ip) {
                $firstAttempt = strtotime($item['first_attempt_at'] ?? '') ?: $now;

                if (($now - $firstAttempt) > $windowSeconds) {
                    $item['count'] = 1;
                    $item['first_attempt_at'] = date('Y-m-d H:i:s', $now);
                    $item['blocked_until'] = null;
                } else {
                    $item['count'] = ((int) ($item['count'] ?? 0)) + 1;

                    if ($item['count'] >= $maxAttempts) {
                        $item['blocked_until'] = date('Y-m-d H:i:s', $now + $blockSeconds);
                    }
                }

                $item['last_attempt_at'] = date('Y-m-d H:i:s', $now);
                $found = true;
                break;
            }
        }

        if (! $found) {
            $attempts[] = [
                'email' => $email,
                'ip' => $ip,
                'count' => 1,
                'first_attempt_at' => date('Y-m-d H:i:s', $now),
                'last_attempt_at' => date('Y-m-d H:i:s', $now),
                'blocked_until' => null,
            ];
        }

        $attempts = $this->cleanOldAttempts($attempts);
        $this->attemptStorage->save($attempts);
    }

    public function clearLoginAttempts(string $email, string $ip): void
    {
        $attempts = $this->attemptStorage->all();

        $attempts = array_values(array_filter($attempts, static function ($item) use ($email, $ip) {
            return !(($item['email'] ?? '') === $email && ($item['ip'] ?? '') === $ip);
        }));

        $this->attemptStorage->save($attempts);
    }

    private function cleanOldAttempts(array $attempts): array
    {
        $now = time();

        return array_values(array_filter($attempts, static function ($item) use ($now) {
            $last = strtotime($item['last_attempt_at'] ?? '') ?: 0;
            $blockedUntil = strtotime($item['blocked_until'] ?? '') ?: 0;

            return ($now - $last) < 86400 || $blockedUntil > $now;
        }));
    }
}