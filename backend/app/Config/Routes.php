<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->options('(:any)', static function () {
    return service('response')->setStatusCode(204);
});


$routes->get('impressum', 'HomeController::impressum');
$routes->get('datenschutz', 'HomeController::datenschutz');

$routes->get('swagger', 'SwaggerController::index', ['filter' => 'rateLimit:30,60']);
$routes->get('api-docs.json', 'SwaggerController::json', ['filter' => 'rateLimit:30,60']);

$routes->group('api', ['filter' => 'rateLimit:120,60'], static function ($routes) {
    $routes->post('login', 'Api\AuthController::login', ['filter' => 'rateLimit:10,60']);
    $routes->post('refresh', 'Api\AuthController::refresh', ['filter' => 'rateLimit:20,60']);
    $routes->post('register', 'Api\AuthController::register', ['filter' => 'rateLimit:5,60']);
    $routes->post('logout', 'Api\AuthController::logout', ['filter' => 'authToken']);

    $routes->group('', ['filter' => 'authToken'], static function ($routes) {
        $routes->get('tasks', 'Api\TaskController::index');
        $routes->get('tasks/(:num)', 'Api\TaskController::show/$1');
        $routes->post('tasks', 'Api\TaskController::create');
        $routes->put('tasks/(:num)', 'Api\TaskController::update/$1');
        $routes->delete('tasks/(:num)', 'Api\TaskController::delete/$1');
    });

    /**
     * Beispiel für Admin-only Route:
     * $routes->delete('admin/logs', 'Api\AdminController::clearLogs', ['filter' => 'authToken:admin']);
     */
});