<?php

namespace Core;

class Config
{
    protected $items = [];

    public function set($key, $value)
    {
        $this->items[$key] = $value;
    }

    public function get($key, $default = null)
    {
        return $this->items[$key] ?? $default;
    }
}