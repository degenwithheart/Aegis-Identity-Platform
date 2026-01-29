<?php
namespace App\Core\DI;

use Exception;
use ReflectionClass;
use ReflectionParameter;

class Container {
    protected $instances = [];
    protected $bindings = [];

    public function bind($abstract, $concrete = null) {
        if ($concrete === null) $concrete = $abstract;
        $this->bindings[$abstract] = $concrete;
    }

    public function make($abstract) {
        if (isset($this->instances[$abstract])) return $this->instances[$abstract];
        $concrete = $this->bindings[$abstract] ?? $abstract;
        $object = $this->build($concrete);
        $this->instances[$abstract] = $object;
        return $object;
    }

    protected function build($concrete) {
        if ($concrete instanceof \Closure) return $concrete($this);
        $reflector = new ReflectionClass($concrete);
        if (!$reflector->isInstantiable()) throw new Exception("[$concrete] is not instantiable");
        $constructor = $reflector->getConstructor();
        if (is_null($constructor)) return new $concrete;
        $parameters = $constructor->getParameters();
        $dependencies = $this->resolveDependencies($parameters);
        return $reflector->newInstanceArgs($dependencies);
    }

    protected function resolveDependencies($parameters) {
        $dependencies = [];
        foreach ($parameters as $parameter) {
            $dependency = $parameter->getType() && !$parameter->getType()->isBuiltin() 
                ? $parameter->getType()->getName() : null;
            if (is_null($dependency)) {
                if ($parameter->isDefaultValueAvailable()) {
                    $dependencies[] = $parameter->getDefaultValue();
                } else {
                    throw new Exception("Cannot resolve dependency {$parameter->name}");
                }
            } else {
                $dependencies[] = $this->make($dependency);
            }
        }
        return $dependencies;
    }
}
