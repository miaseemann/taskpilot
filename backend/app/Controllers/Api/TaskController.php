<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\JsonStorage;
use OpenApi\Attributes as OA;

class TaskController extends BaseController
{
    protected JsonStorage $storage;

    public function __construct()
    {
        $this->storage = new JsonStorage('tasks.json');
    }

    #[OA\Get(
        path: '/api/tasks',
        summary: 'Alle Aufgaben abrufen',
        tags: ['Tasks'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Aufgabenliste'),
            new OA\Response(response: 401, description: 'Token fehlt oder ungültig'),
        ]
    )]
    public function index()
    {
        $tasks = $this->storage->all();

        return $this->response->setJSON([
            'success' => true,
            'data' => array_values($tasks),
        ]);
    }

    #[OA\Get(
        path: '/api/tasks/{id}',
        summary: 'Einzelne Aufgabe abrufen',
        tags: ['Tasks'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 1
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Aufgabe gefunden'),
            new OA\Response(response: 404, description: 'Aufgabe nicht gefunden'),
            new OA\Response(response: 401, description: 'Token fehlt oder ungültig'),
        ]
    )]
    public function show($id)
    {
        $id = (int) $id;

        if ($id <= 0) {
            return $this->jsonError('Ungültige ID.', 400);
        }

        $tasks = $this->storage->all();

        foreach ($tasks as $task) {
            if ((int) ($task['id'] ?? 0) === $id) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => $this->sanitizeTask($task),
                ]);
            }
        }

        return $this->jsonError('Aufgabe nicht gefunden.', 404);
    }

    #[OA\Post(
        path: '/api/tasks',
        summary: 'Neue Aufgabe erstellen',
        tags: ['Tasks'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['title'],
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'CRUD in React Native bauen'),
                    new OA\Property(property: 'description', type: 'string', example: 'Liste, Create, Update und Delete verbinden'),
                    new OA\Property(property: 'status', type: 'string', enum: ['open', 'done'], example: 'open'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Aufgabe erstellt'),
            new OA\Response(response: 400, description: 'Ungültige Eingabe'),
            new OA\Response(response: 401, description: 'Token fehlt oder ungültig'),
        ]
    )]
    public function create()
    {
        $body = $this->request->getJSON(true);

        if (! is_array($body)) {
            return $this->jsonError('Ungültiges JSON.', 400);
        }

        $title = $this->cleanText($body['title'] ?? '', 120);
        $description = $this->cleanText($body['description'] ?? '', 1000);
        $status = $this->cleanStatus($body['status'] ?? 'open');

        if ($title === '') {
            return $this->jsonError('Titel ist erforderlich.', 400);
        }

        $tasks = $this->storage->all();

        $newTask = [
            'id' => $this->storage->nextId(),
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => null,
        ];

        $tasks[] = $newTask;

        $this->storage->save($tasks);

        return $this->response
            ->setStatusCode(201)
            ->setJSON([
                'success' => true,
                'message' => 'Aufgabe erstellt.',
                'data' => $newTask,
            ]);
    }

    #[OA\Put(
        path: '/api/tasks/{id}',
        summary: 'Aufgabe bearbeiten',
        tags: ['Tasks'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 1
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Aufgabe aktualisiert'),
            new OA\Response(response: 400, description: 'Ungültige Eingabe'),
            new OA\Response(response: 404, description: 'Aufgabe nicht gefunden'),
            new OA\Response(response: 401, description: 'Token fehlt oder ungültig'),
        ]
    )]
    public function update($id)
    {
        $id = (int) $id;

        if ($id <= 0) {
            return $this->jsonError('Ungültige ID.', 400);
        }

        $body = $this->request->getJSON(true);

        if (! is_array($body)) {
            return $this->jsonError('Ungültiges JSON.', 400);
        }

        $tasks = $this->storage->all();

        foreach ($tasks as &$task) {
            if ((int) ($task['id'] ?? 0) === $id) {
                if (array_key_exists('title', $body)) {
                    $title = $this->cleanText($body['title'], 120);

                    if ($title === '') {
                        return $this->jsonError('Titel darf nicht leer sein.', 400);
                    }

                    $task['title'] = $title;
                }

                if (array_key_exists('description', $body)) {
                    $task['description'] = $this->cleanText($body['description'], 1000);
                }

                if (array_key_exists('status', $body)) {
                    $task['status'] = $this->cleanStatus($body['status']);
                }

                $task['updated_at'] = date('Y-m-d H:i:s');

                $this->storage->save($tasks);

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Aufgabe aktualisiert.',
                    'data' => $this->sanitizeTask($task),
                ]);
            }
        }

        return $this->jsonError('Aufgabe nicht gefunden.', 404);
    }

    #[OA\Delete(
        path: '/api/tasks/{id}',
        summary: 'Aufgabe löschen',
        tags: ['Tasks'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 1
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Aufgabe gelöscht'),
            new OA\Response(response: 404, description: 'Aufgabe nicht gefunden'),
            new OA\Response(response: 401, description: 'Token fehlt oder ungültig'),
        ]
    )]
    public function delete($id)
    {
        $id = (int) $id;

        if ($id <= 0) {
            return $this->jsonError('Ungültige ID.', 400);
        }

        $tasks = $this->storage->all();
        $exists = false;

        $tasks = array_values(array_filter($tasks, function ($task) use ($id, &$exists) {
            if ((int) ($task['id'] ?? 0) === $id) {
                $exists = true;
                return false;
            }

            return true;
        }));

        if (! $exists) {
            return $this->jsonError('Aufgabe nicht gefunden.', 404);
        }

        $this->storage->save($tasks);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Aufgabe gelöscht.',
        ]);
    }

    private function cleanText($value, int $maxLength): string
    {
        $value = is_string($value) ? $value : '';
        $value = trim($value);
        $value = strip_tags($value);
        $value = preg_replace('/\s+/', ' ', $value);

        if (mb_strlen($value) > $maxLength) {
            $value = mb_substr($value, 0, $maxLength);
        }

        return $value;
    }

    private function cleanStatus($value): string
    {
        return in_array($value, ['open', 'done'], true) ? $value : 'open';
    }

    private function sanitizeTask(array $task): array
    {
        return [
            'id' => (int) ($task['id'] ?? 0),
            'title' => $this->cleanText($task['title'] ?? '', 120),
            'description' => $this->cleanText($task['description'] ?? '', 1000),
            'status' => $this->cleanStatus($task['status'] ?? 'open'),
            'created_at' => $task['created_at'] ?? null,
            'updated_at' => $task['updated_at'] ?? null,
        ];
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