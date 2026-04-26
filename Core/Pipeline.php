<?php

namespace Core;

class Pipeline
{
    protected array $middlewares = [];

    public function pipe(array $middlewares)
    {
        $this->middlewares = $middlewares;
        return $this;
    }

    public function then($destination)
    {
        $pipeline = array_reduce(
            array_reverse($this->middlewares),
            function ($next, $middleware) {
                return function ($request) use ($next, $middleware) {
                    return $middleware->handle($request, $next);
                };
            },
            $destination
        );
        
        return $pipeline;
    }
}