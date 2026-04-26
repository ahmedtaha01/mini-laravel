<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\UserController;
use Core\Container;
use Core\Kernel;
use Core\Request;
use Core\Response;
use Core\Router;

$request = new Request();
$router = new Router();

/*
|--------------------------------------------------------------------------
| Routes
|--------------------------------------------------------------------------
*/

$router->get('/users', [UserController::class, 'index']);

$router->get('/users/{id}', [UserController::class, 'show']);


$container = new Container();

$kernel = new Kernel($router, $container);

$result = $kernel->handle($request);

$response = new Response($result);

return $kernel->send($response);

