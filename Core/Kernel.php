<?php

namespace Core;

use App\Providers\AppServiceProvider;
use App\Providers\ConfigServiceProvider;

class Kernel
{
    protected $router;
    protected $container;

    protected $providers = [
        AppServiceProvider::class
        ConfigServiceProvider::class,
        AppServiceProvider::class,
    ];

    public function __construct($router, $container)
    {
        $this->router = $router;
        $this->container = $container;
    }

    public function bootProviders()
    {
        $instances = [];

        // 1. register phase
        foreach ($this->providers as $providerClass) {
            $provider = new $providerClass($this->container);
            $provider->register();
            $instances[] = $provider;
        }

        // 2. boot phase
        foreach ($instances as $provider) {
            $provider->boot();
        }
    }

    public function handle($request)
    {
        // 👇 أهم سطر
        $this->bootProviders();

        $route = $this->router->resolve($request);

        $dispatcher = new Dispatcher($this->container);

        $response = $dispatcher->dispatch(
            $route['action'],
            $route['params'],
            $request
        );

        return $response;
    }

    public function send($response)
    {
        $response->send();
    }
}