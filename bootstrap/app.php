<?php

use Core\Container;

$container = new Container();

// Example binding
$container->bind('config', function () {
    return [
        'app_name' => 'Mini Laravesal'
    ];
});

return $container;