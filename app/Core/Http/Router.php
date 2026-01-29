<?php
namespace App\Core\Http;

/**
 * Simple Router
 */
class Router {
    protected $routes = [];
    
    public function get($uri, $action) {
        $this->addRoute('GET', $uri, $action);
    }
    
    public function post($uri, $action) {
        $this->addRoute('POST', $uri, $action);
    }
    
    protected function addRoute($method, $uri, $action) {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'action' => $action
        ];
    }
    
    public function dispatch(Request $request) {
        foreach ($this->routes as $route) {
            if ($this->matches($route, $request)) {
                return $this->callAction($route['action']);
            }
        }
        
        // 404 Not Found
        http_response_code(404);
        echo "404 - Not Found";
    }
    
    protected function matches($route, $request) {
        if ($route['method'] !== $request->getMethod()) {
            return false;
        }
        
        return $route['uri'] === $request->getUri();
    }
    
    protected function callAction($action) {
        if (is_callable($action)) {
            return $action();
        }
        
        if (is_string($action)) {
            list($controller, $method) = explode('@', $action);
            $controller = "App\\Controllers\\$controller";
            
            if (class_exists($controller)) {
                $instance = new $controller();
                return $instance->$method();
            }
        }
    }
}
