<?php

use Core\Config;

function config($key, $default = null)
{
    global $container;

    $config = $container->make(Config::class);

    return $config->get($key, $default);
}