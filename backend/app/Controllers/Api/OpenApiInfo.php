<?php

namespace App\Controllers\Api;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'TaskPilot API',
    version: '1.0.0',
    description: 'TaskPilot ist eine sichere CodeIgniter 4 Demo-API für eine React-Native-App. Die API bietet Login, Access Token, Refresh Token, Rollen/Rechte, Rate Limiting, Security Logging und ein Aufgaben-CRUD mit JSON-Dateien.'
)]
#[OA\Server(
    url: 'https://taskpilot.mia.bio',
    description: 'Live API'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Token',
    description: 'Access Token aus dem Login verwenden. In Swagger nur den Token eintragen, ohne "Bearer".'
)]
#[OA\Tag(
    name: 'Auth',
    description: 'Login, Refresh Token und Logout'
)]
#[OA\Tag(
    name: 'Tasks',
    description: 'Geschütztes Aufgaben-CRUD'
)]
class OpenApiInfo
{
}