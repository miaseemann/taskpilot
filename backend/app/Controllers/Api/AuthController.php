<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\JsonStorage;
use App\Libraries\SecurityService;
use OpenApi\Attributes as OA;

class AuthController extends BaseController
{
    private int $accessTokenLifetime = 3600;      // 1 Stunde
    private int $refreshTokenLifetime = 604800;  // 7 Tage

    #[OA\Post(
        path: '/api/register',
        operationId: 'registerUser',
        summary: 'Benutzer registrieren',
        description: 'Erstellt einen neuen Benutzer in users.json. Das Passwort wird mit password_hash() sicher gehasht. Neue Benutzer erhalten automatisch die Rolle user.',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Registrierungsdaten des neuen Benutzers.',
            content: new OA\JsonContent(
                required: ['name', 'email', 'password'],
                properties: [
                    new OA\Property(
                        property: 'name',
                        description: 'Name des Benutzers. Maximal 80 Zeichen.',
                        type: 'string',
                        maxLength: 80,
                        example: 'Mia'
                    ),
                    new OA\Property(
                        property: 'email',
                        description: 'E-Mail-Adresse des Benutzers. Muss eindeutig sein.',
                        type: 'string',
                        format: 'email',
                        example: 'mia@test.de'
                    ),
                    new OA\Property(
                        property: 'password',
                        description: 'Passwort des Benutzers. Mindestens 8 Zeichen.',
                        type: 'string',
                        format: 'password',
                        minLength: 8,
                        example: '12345678'
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Benutzer erfolgreich registriert.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Registrierung erfolgreich.'),
                        new OA\Property(
                            property: 'user',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 3),
                                new OA\Property(property: 'name', type: 'string', example: 'Mia'),
                                new OA\Property(property: 'email', type: 'string', example: 'mia@test.de'),
                                new OA\Property(property: 'role', type: 'string', example: 'user'),
                                new OA\Property(property: 'active', type: 'boolean', example: true),
                                new OA\Property(property: 'created_at', type: 'string', example: '2026-06-03 18:30:00'),
                                new OA\Property(property: 'updated_at', type: 'string', nullable: true, example: null),
                            ],
                            type: 'object'
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Ungültige Eingabe.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Passwort muss mindestens 8 Zeichen lang sein.'),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 409,
                description: 'E-Mail-Adresse ist bereits registriert.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Diese E-Mail-Adresse ist bereits registriert.'),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 429,
                description: 'Rate Limit überschritten.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Zu viele Anfragen. Bitte später erneut versuchen.'),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Benutzer konnte nicht gespeichert werden.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Benutzer konnte nicht gespeichert werden.'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function register()
    {
        $security = new SecurityService();

        $body = $this->request->getJSON(true);

        if (! is_array($body)) {
            $security->log('register_bad_json', 'Ungültiges JSON bei Registrierung.', $this->request);

            return $this->jsonError('Ungültiges JSON.', 400);
        }

        $name = $this->cleanName($body['name'] ?? '');
        $email = strtolower(trim($body['email'] ?? ''));
        $password = (string) ($body['password'] ?? '');

        if ($name === '') {
            return $this->jsonError('Name ist erforderlich.', 400);
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $security->log('register_invalid_email', 'Ungültige Registrierungs-E-Mail.', $this->request, [
                'email' => $email,
            ]);

            return $this->jsonError('Ungültige E-Mail-Adresse.', 400);
        }

        if (strlen($password) < 8) {
            return $this->jsonError('Passwort muss mindestens 8 Zeichen lang sein.', 400);
        }

        if (strlen($password) > 200) {
            return $this->jsonError('Passwort ist zu lang.', 400);
        }

        $usersStorage = new JsonStorage('users.json');
        $users = $usersStorage->all();

        foreach ($users as $user) {
            if (
                isset($user['email']) &&
                strtolower($user['email']) === $email
            ) {
                $security->log('register_duplicate_email', 'Registrierung mit bereits vorhandener E-Mail.', $this->request, [
                    'email' => $email,
                ]);

                return $this->jsonError('Diese E-Mail-Adresse ist bereits registriert.', 409);
            }
        }

        $now = date('Y-m-d H:i:s');

        $newUser = [
            'id' => $usersStorage->nextId(),
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user',
            'active' => true,
            'created_at' => $now,
            'updated_at' => null,
        ];

        $users[] = $newUser;

        if (! $usersStorage->save($users)) {
            $security->log('register_save_failed', 'Benutzer konnte nicht gespeichert werden.', $this->request, [
                'email' => $email,
            ]);

            return $this->jsonError('Benutzer konnte nicht gespeichert werden.', 500);
        }

        $security->log('register_success', 'Benutzer registriert.', $this->request, [
            'email' => $email,
            'user_id' => $newUser['id'],
        ]);

        unset($newUser['password_hash']);

        return $this->response
            ->setStatusCode(201)
            ->setJSON([
                'success' => true,
                'message' => 'Registrierung erfolgreich.',
                'user' => $newUser,
            ]);
    }

    #[OA\Post(
        path: '/api/login',
        operationId: 'loginUser',
        summary: 'Benutzer einloggen',
        description: 'Prüft E-Mail und Passwort. Bei Erfolg werden ein Access Token und ein Refresh Token zurückgegeben. Der Access Token wird für geschützte API-Endpunkte als Bearer Token verwendet.',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Login-Daten des Benutzers.',
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(
                        property: 'email',
                        description: 'E-Mail-Adresse des Benutzers.',
                        type: 'string',
                        format: 'email',
                        example: 'mia@test.de'
                    ),
                    new OA\Property(
                        property: 'password',
                        description: 'Passwort des Benutzers.',
                        type: 'string',
                        format: 'password',
                        example: '12345678'
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Login erfolgreich.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Login erfolgreich.'),
                        new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
                        new OA\Property(property: 'expires_in', type: 'integer', example: 3600),
                        new OA\Property(
                            property: 'access_token',
                            description: 'Access Token für geschützte Endpunkte. In Swagger unter Authorize einfügen.',
                            type: 'string',
                            example: '9f6c3c8f1d0f4dfd9e9f7f9fbdad8c0f4d7b6e5a1d3c2b1a0f9e8d7c6b5a4f3e'
                        ),
                        new OA\Property(
                            property: 'refresh_token',
                            description: 'Refresh Token zum Erzeugen eines neuen Access Tokens.',
                            type: 'string',
                            example: '7b3e6a5f8d9c2b1a0f4e3d2c1b9a8f7e6d5c4b3a2f1e0d9c8b7a6f5e4d3c2b1a0'
                        ),
                        new OA\Property(
                            property: 'user',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'name', type: 'string', example: 'Mia'),
                                new OA\Property(property: 'email', type: 'string', example: 'mia@test.de'),
                                new OA\Property(property: 'role', type: 'string', example: 'admin'),
                                new OA\Property(property: 'active', type: 'boolean', example: true),
                            ]
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Ungültiges JSON, ungültige E-Mail oder ungültiges Passwort.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Ungültige E-Mail-Adresse.'),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Login fehlgeschlagen.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Login fehlgeschlagen.'),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 423,
                description: 'Login temporär gesperrt wegen zu vieler Fehlversuche.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Zu viele fehlgeschlagene Login-Versuche. Bitte später erneut versuchen.'
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 429,
                description: 'Rate Limit überschritten.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Zu viele Anfragen. Bitte später erneut versuchen.'
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function login()
    {
        $security = new SecurityService();

        $body = $this->request->getJSON(true);

        if (! is_array($body)) {
            $security->log('bad_json', 'Ungültiges JSON beim Login.', $this->request);

            return $this->jsonError('Ungültiges JSON.', 400);
        }

        $email = strtolower(trim($body['email'] ?? ''));
        $password = (string) ($body['password'] ?? '');
        $ip = $this->request->getIPAddress();

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $security->log('invalid_email', 'Ungültige Login-E-Mail.', $this->request, [
                'email' => $email,
            ]);

            return $this->jsonError('Ungültige E-Mail-Adresse.', 400);
        }

        if ($security->isLoginBlocked($email, $ip)) {
            $security->log('login_blocked', 'Login wegen zu vieler Fehlversuche gesperrt.', $this->request, [
                'email' => $email,
            ]);

            return $this->jsonError('Zu viele fehlgeschlagene Login-Versuche. Bitte später erneut versuchen.', 423);
        }

        if (strlen($password) < 6 || strlen($password) > 200) {
            return $this->jsonError('Ungültiges Passwort.', 400);
        }

        $usersStorage = new JsonStorage('users.json');
        $users = $usersStorage->all();

        $user = null;

        foreach ($users as $item) {
            if (
                isset($item['email'], $item['password_hash']) &&
                strtolower($item['email']) === $email
            ) {
                $user = $item;
                break;
            }
        }

        usleep(250000);

        if (
            ! $user ||
            ! password_verify($password, $user['password_hash']) ||
            ! ($user['active'] ?? false)
        ) {
            $security->registerFailedLogin($email, $ip);

            $security->log('login_failed', 'Login fehlgeschlagen.', $this->request, [
                'email' => $email,
            ]);

            return $this->jsonError('Login fehlgeschlagen.', 401);
        }

        $security->clearLoginAttempts($email, $ip);

        $plainAccessToken = bin2hex(random_bytes(32));
        $plainRefreshToken = bin2hex(random_bytes(48));

        $now = time();

        $tokensStorage = new JsonStorage('tokens.json');
        $refreshStorage = new JsonStorage('refresh_tokens.json');

        $tokens = $this->cleanExpiredTokens($tokensStorage->all());
        $refreshTokens = $this->cleanExpiredTokens($refreshStorage->all());

        $tokens[] = [
            'token_hash' => hash('sha256', $plainAccessToken),
            'user_id' => $user['id'],
            'role' => $user['role'] ?? 'user',
            'created_at' => date('Y-m-d H:i:s', $now),
            'expires_at' => date('Y-m-d H:i:s', $now + $this->accessTokenLifetime),
            'ip' => $ip,
            'user_agent' => substr($this->request->getUserAgent()->getAgentString(), 0, 255),
        ];

        $refreshTokens[] = [
            'token_hash' => hash('sha256', $plainRefreshToken),
            'user_id' => $user['id'],
            'role' => $user['role'] ?? 'user',
            'created_at' => date('Y-m-d H:i:s', $now),
            'expires_at' => date('Y-m-d H:i:s', $now + $this->refreshTokenLifetime),
            'ip' => $ip,
            'user_agent' => substr($this->request->getUserAgent()->getAgentString(), 0, 255),
        ];

        if (! $tokensStorage->save($tokens) || ! $refreshStorage->save($refreshTokens)) {
            $security->log('login_token_save_failed', 'Tokens konnten nicht gespeichert werden.', $this->request, [
                'email' => $email,
                'user_id' => $user['id'],
            ]);

            return $this->jsonError('Login konnte nicht abgeschlossen werden.', 500);
        }

        unset($user['password_hash']);

        $security->log('login_success', 'Login erfolgreich.', $this->request, [
            'email' => $email,
            'user_id' => $user['id'],
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Login erfolgreich.',
            'token_type' => 'Bearer',
            'expires_in' => $this->accessTokenLifetime,
            'access_token' => $plainAccessToken,
            'refresh_token' => $plainRefreshToken,
            'user' => $user,
        ]);
    }

    #[OA\Post(
        path: '/api/refresh',
        operationId: 'refreshAccessToken',
        summary: 'Access Token erneuern',
        description: 'Erzeugt mit einem gültigen Refresh Token einen neuen Access Token. Der Refresh Token ist länger gültig als der Access Token.',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            description: 'Refresh Token aus dem Login verwenden.',
            content: new OA\JsonContent(
                required: ['refresh_token'],
                properties: [
                    new OA\Property(
                        property: 'refresh_token',
                        description: 'Refresh Token, der beim Login zurückgegeben wurde.',
                        type: 'string',
                        example: '7b3e6a5f8d9c2b1a0f4e3d2c1b9a8f7e6d5c4b3a2f1e0d9c8b7a6f5e4d3c2b1a0'
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Access Token erfolgreich erneuert.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Access Token erneuert.'),
                        new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
                        new OA\Property(property: 'expires_in', type: 'integer', example: 3600),
                        new OA\Property(
                            property: 'access_token',
                            type: 'string',
                            example: '6a4f3e2d1c0b9a8f7e6d5c4b3a2f1e0d9c8b7a6f5e4d3c2b1a0f9e8d7c6b5a4f'
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Ungültiges JSON.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Ungültiges JSON.'),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Refresh Token ungültig oder abgelaufen.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Refresh Token ungültig oder abgelaufen.'),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 429,
                description: 'Rate Limit überschritten.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Zu viele Anfragen. Bitte später erneut versuchen.'
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function refresh()
    {
        $security = new SecurityService();

        $body = $this->request->getJSON(true);

        if (! is_array($body)) {
            return $this->jsonError('Ungültiges JSON.', 400);
        }

        $refreshToken = trim($body['refresh_token'] ?? '');

        if ($refreshToken === '' || strlen($refreshToken) < 60 || strlen($refreshToken) > 250) {
            $security->log('refresh_invalid', 'Ungültiger Refresh Token.', $this->request);

            return $this->jsonError('Refresh Token ungültig.', 401);
        }

        $refreshHash = hash('sha256', $refreshToken);
        $refreshStorage = new JsonStorage('refresh_tokens.json');
        $refreshTokens = $this->cleanExpiredTokens($refreshStorage->all());

        $found = null;

        foreach ($refreshTokens as $item) {
            if (isset($item['token_hash']) && hash_equals($item['token_hash'], $refreshHash)) {
                $found = $item;
                break;
            }
        }

        if (! $found) {
            $security->log('refresh_failed', 'Refresh Token nicht gefunden oder abgelaufen.', $this->request);
            $refreshStorage->save($refreshTokens);

            return $this->jsonError('Refresh Token ungültig oder abgelaufen.', 401);
        }

        $plainAccessToken = bin2hex(random_bytes(32));
        $now = time();

        $tokensStorage = new JsonStorage('tokens.json');
        $tokens = $this->cleanExpiredTokens($tokensStorage->all());

        $tokens[] = [
            'token_hash' => hash('sha256', $plainAccessToken),
            'user_id' => $found['user_id'],
            'role' => $found['role'] ?? 'user',
            'created_at' => date('Y-m-d H:i:s', $now),
            'expires_at' => date('Y-m-d H:i:s', $now + $this->accessTokenLifetime),
            'ip' => $this->request->getIPAddress(),
            'user_agent' => substr($this->request->getUserAgent()->getAgentString(), 0, 255),
        ];

        if (! $tokensStorage->save($tokens) || ! $refreshStorage->save($refreshTokens)) {
            $security->log('refresh_save_failed', 'Neuer Access Token konnte nicht gespeichert werden.', $this->request, [
                'user_id' => $found['user_id'] ?? null,
            ]);

            return $this->jsonError('Token konnte nicht erneuert werden.', 500);
        }

        $security->log('refresh_success', 'Access Token erneuert.', $this->request, [
            'user_id' => $found['user_id'],
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Access Token erneuert.',
            'token_type' => 'Bearer',
            'expires_in' => $this->accessTokenLifetime,
            'access_token' => $plainAccessToken,
        ]);
    }

    #[OA\Post(
        path: '/api/logout',
        operationId: 'logoutUser',
        summary: 'Benutzer ausloggen',
        description: 'Löscht den aktuellen Access Token. Danach kann dieser Token nicht mehr für geschützte Endpunkte verwendet werden.',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Logout erfolgreich.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Logout erfolgreich.'),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Token fehlt oder ungültig.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Token fehlt.'),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 429,
                description: 'Rate Limit überschritten.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Zu viele Anfragen. Bitte später erneut versuchen.'
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function logout()
    {
        $security = new SecurityService();

        $accessToken = $this->getBearerToken();

        if (! $accessToken) {
            return $this->jsonError('Token fehlt.', 401);
        }

        $accessHash = hash('sha256', $accessToken);

        $tokensStorage = new JsonStorage('tokens.json');
        $tokens = $tokensStorage->all();

        $tokens = array_values(array_filter($tokens, static function ($item) use ($accessHash) {
            return ! isset($item['token_hash']) || ! hash_equals($item['token_hash'], $accessHash);
        }));

        if (! $tokensStorage->save($tokens)) {
            $security->log('logout_save_failed', 'Logout konnte Token-Datei nicht speichern.', $this->request);

            return $this->jsonError('Logout konnte nicht abgeschlossen werden.', 500);
        }

        $security->log('logout', 'Benutzer ausgeloggt.', $this->request);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Logout erfolgreich.',
        ]);
    }

    private function cleanExpiredTokens(array $tokens): array
    {
        $now = time();

        return array_values(array_filter($tokens, static function ($item) use ($now) {
            if (! isset($item['expires_at'])) {
                return false;
            }

            $expiresAt = strtotime($item['expires_at']);

            return $expiresAt !== false && $expiresAt > $now;
        }));
    }

    private function getBearerToken(): ?string
    {
        $authHeader = $this->request->getHeaderLine('Authorization');

        if (! preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return null;
        }

        $token = trim($matches[1]);

        if ($token === '' || strlen($token) < 40 || strlen($token) > 200) {
            return null;
        }

        return $token;
    }

    private function cleanName($value): string
    {
        $value = is_string($value) ? $value : '';
        $value = trim($value);
        $value = strip_tags($value);
        $value = preg_replace('/\s+/', ' ', $value);

        if (strlen($value) > 80) {
            $value = substr($value, 0, 80);
        }

        return $value;
    }

    private function jsonError(string $message, int $statusCode)
    {
        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON([
                'success' => false,
                'message' => $message,
            ]);
    }
}