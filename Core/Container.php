<?php

namespace Core;

use ReflectionClass;

class Container
{
    protected $bindings = [];
    protected $instances = []; // 👈 مهم

    public function bind($key, $resolver)
    {
        $this->bindings[$key] = $resolver;
    }

    public function singleton($key, $resolver)
    {
        $this->bindings[$key] = $resolver;

        // نعلّم إنه singleton
        $this->instances[$key] = null;
    }

    public function make($key)
    {
        // 👇 لو singleton ومتعمل قبل كده
        if (array_key_exists($key, $this->instances) && $this->instances[$key] !== null) {
            return $this->instances[$key];
        }

        // لو متربط
        if (isset($this->bindings[$key])) {
            $object = $this->bindings[$key]($this);
        } else {
            $object = $this->build($key);
        }

        // 👇 لو singleton خزّنه
        if (array_key_exists($key, $this->instances)) {
            $this->instances[$key] = $object;
        }

        return $object;
    }

    protected function build($class)
    {
        $reflector = new ReflectionClass($class);

        if (!$reflector->isInstantiable()) {
            throw new \Exception("Class {$class} is not instantiable");
        }

        $constructor = $reflector->getConstructor();

        if (is_null($constructor)) {
            return new $class();
        }

        $parameters = $constructor->getParameters();

        $dependencies = [];

        foreach ($parameters as $param) {
            $type = $param->getType();

            if (!$type) {
                throw new \Exception("Cannot resolve {$param->getName()}");
            }

            $dependencies[] = $this->make($type->getName());
        }

        return $reflector->newInstanceArgs($dependencies);
    }
}