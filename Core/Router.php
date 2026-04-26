<?php

namespace Core;

class Router
{
    protected array $routes = [];

    public function get($uri, $action)
    {
        $this->routes['GET'][] = [
            'uri' => $uri,
            'action' => $action
        ];
    }

    public function resolve(Request $request)
    {
        $method = $request->method;
        $uri = $request->uri;

        foreach ($this->routes[$method] ?? [] as $route) {
            $pattern = $this->convertUriToRegex($route['uri']);


            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // remove full match
                return [
                    'action' => $route['action'],
                    'params' => $matches
                ];
            }
        }

        return null;
    }

    protected function convertUriToRegex($uri)
    {
        // تحويل /users/{id} إلى regex
        $uri = preg_replace('#\{[^}]+\}#', '([^/]+)', $uri);

        return "#^" . $uri . "$#";
    }
}