<?php

namespace App\Providers;

use Core\ServiceProvider;
use Core\Config;

class ConfigServiceProvider extends ServiceProvider
{
    public function register()
    {
        // بس نسجل Config object
        $this->container->singleton(Config::class, function () {
            return new Config();
        });
    }

    public function boot()
    {
        $config = $this->container->make(Config::class);

        // load files
        $app = require __DIR__ . '/../../config/app.php';
        $log = require __DIR__ . '/../../config/log.php';

        foreach ($app as $key => $value) {
            $config->set("app.$key", $value);
        }

        foreach ($log as $key => $value) {
            $config->set("log.$key", $value);
        }
    }
}