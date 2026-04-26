<?php

namespace App\Middleware;

class LogMiddleware
{
    public function handle($request, $next)
    {
        return $next($request);
    }
}