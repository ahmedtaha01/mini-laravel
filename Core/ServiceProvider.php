<?php

namespace Core;

class ServiceProvider
{
    protected $container;

    public function __construct($container)
    {
        $this->container = $container;
    }

    public function register()
    {
        // override
    }

    public function boot()
    {
        // override
    }
}