<?php

namespace Core;

use Core\Pipeline;

class Dispatcher
{

    protected $container;

    public function __construct($container)
    {
        $this->container = $container;
    }

    public function dispatch($action, $params = [], $request = null)
    {
        $pipeline = new Pipeline();

        $middlewares = [
            new \App\Middleware\LogMiddleware(),
            new \App\Middleware\AuthMiddleware()
        ];

        return $pipeline
            ->pipe($middlewares)
            ->then(function ($request) use ($action, $params) {

                if ($action instanceof \Closure) {
                    return $action(...array_values($params));
                }

                if (is_array($action)) {
                    [$controller, $method] = $action;

                    $controller = $this->container->make($controller);

                    return $controller->$method(...array_values($params));
                }

            })($request);
    }
}