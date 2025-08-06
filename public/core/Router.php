<?php

namespace Core;

class Router
{
    private array $routes = [];

    public function get(string $action, callable $callback) {
        $this->routes['GET'][$action] = $callback;
    }

    public function post(string $action, callable $callback) {
        $this->routes['POST'][$action] = $callback;
    }

    public function dispatch(string $action) {
        $method = $_SERVER['REQUEST_METHOD'];
        $callback = $this->routes[$method][$action] ?? null;

        if ($callback) {
            call_user_func($callback);
        } else {
            http_response_code(404);
            echo "404 – brak trasy: $action";
        }
    }
}
