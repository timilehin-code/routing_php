<?php

declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function addRoute(string $path, Closure $handler): void
    {
        $this->routes[$path] = $handler;
    }

    // public function dispatch(string $requestUri): void
    // {
    //     if (array_key_exists($path, $this->$routes)) {
    //         $handler =  $this->routes[$path];
    //         call_user_func($handler);
    //     } else {
    //         echo "page not found";
    //     }
    // }
}
