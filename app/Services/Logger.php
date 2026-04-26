<?php

namespace App\Services;

class Logger
{
    public function initFile()
    {
        $path = config('log.path');

        file_put_contents($path, "Logger initialized\n", FILE_APPEND);
    }
}