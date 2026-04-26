<?php

namespace Core;

class Request
{
    public string $method;
    public string $uri;

    public function __construct()
    {
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->uri = $this->resolveUri();
    }

    protected function resolveUri()
    {
        return rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';
    }
}