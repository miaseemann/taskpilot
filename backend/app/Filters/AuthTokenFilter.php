<?php

namespace App\Filters;

use App\Libraries\JsonStorage;
use App\Libraries\SecurityService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthTokenFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $security = new SecurityService();

        $authHeader = $request->getHeaderLine('Authorization');

        if (! preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            $security->log('auth_missing', 'Authorization Header fehlt.', $request);

            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'success' => false,
                    'message' => 'Token fehlt.',
                ]);
        }

        $plainToken = trim($matches[1]);

        if ($plainToken === '' || strlen($plainToken) < 40 || strlen($plainToken) > 200) {
            $security->log('auth_invalid_format', 'Token-Format ungültig.', $request);

            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'success' => false,
                    'message' => 'Token ungültig.',
                ]);
        }

        $tokenHash = hash('sha256', $plainToken);

        $tokensStorage = new JsonStorage('tokens.json');
        $tokens = $tokensStorage->all();

        $now = time();
        $validToken = null;
        $cleanTokens = [];

        foreach ($tokens as $item) {
            if (! isset($item['token_hash'], $item['expires_at'])) {
                continue;
            }

            $expiresAt = strtotime($item['expires_at']);

            if ($expiresAt === false || $expiresAt <= $now) {
                continue;
            }

            $cleanTokens[] = $item;

            if (hash_equals($item['token_hash'], $tokenHash)) {
                $validToken = $item;
            }
        }

        if (count($cleanTokens) !== count($tokens)) {
            $tokensStorage->save($cleanTokens);
        }

        if (! $validToken) {
            $security->log('auth_failed', 'Token ungültig oder abgelaufen.', $request);

            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'success' => false,
                    'message' => 'Token ungültig oder abgelaufen.',
                ]);
        }

        /**
         * Rollenprüfung:
         * Route: ['filter' => 'authToken:admin']
         */
        if (! empty($arguments)) {
            $allowedRoles = array_map('trim', $arguments);
            $userRole = $validToken['role'] ?? 'user';

            if (! in_array($userRole, $allowedRoles, true)) {
                $security->log('forbidden_role', 'Zugriff wegen Rolle verweigert.', $request, [
                    'required' => $allowedRoles,
                    'role' => $userRole,
                    'user_id' => $validToken['user_id'] ?? null,
                ]);

                return service('response')
                    ->setStatusCode(403)
                    ->setJSON([
                        'success' => false,
                        'message' => 'Keine Berechtigung.',
                    ]);
            }
        }

        /**
         * Für Controller optional nutzbar:
         */
        $request->user = [
            'id' => $validToken['user_id'] ?? null,
            'role' => $validToken['role'] ?? 'user',
        ];
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}