<?php

namespace App\Providers;

use App\Services\Logger;
use App\Services\UserService;
use Core\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->container->singleton(UserService::class, function () {
            return new UserService();
        });

        $this->container->singleton(Logger::class, function () {
            $logger = new Logger();

            // $logger->initFile(); // ❌ config لسه مش loaded

            return $logger;
        });
    }

    public function boot()
    {
        // Example hook for post-registration boot logic.
        // $service = $this->container->make(UserService::class);
        $logger = $this->container->make(Logger::class);

        $logger->initFile();
    }
}
