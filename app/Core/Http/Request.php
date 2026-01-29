<?php
namespace App\Core\Http;

/**
 * HTTP Request Handler
 */
class Request {
    protected $method;
    protected $uri;
    protected $params;
    
    public function __construct() {
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $this->params = array_merge($_GET, $_POST);
    }
    
    public function getMethod() {
        return $this->method;
    }
    
    public function getUri() {
        return $this->uri;
    }
    
    public function get($key, $default = null) {
        return $_GET[$key] ?? $default;
    }
    
    public function post($key, $default = null) {
        return $_POST[$key] ?? $default;
    }
    
    public function input($key, $default = null) {
        return $this->params[$key] ?? $default;
    }
    
    public function all() {
        return $this->params;
    }
    
    public function isPost() {
        return $this->method === 'POST';
    }
    
    public function isGet() {
        return $this->method === 'GET';
    }
    
    public function ip() {
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
    
    public function userAgent() {
        return $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    }
}
