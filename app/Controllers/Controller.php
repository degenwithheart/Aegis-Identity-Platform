<?php
namespace App\Controllers;

/**
 * Base Controller
 * All controllers extend this base class
 */
abstract class Controller {
    protected $container;
    
    public function __construct($container = null) {
        $this->container = $container;
    }
    
    /**
     * Render a view
     */
    protected function view($viewPath, $data = []) {
        extract($data);
        
        $viewFile = __DIR__ . '/../../resources/views/' . str_replace('.', '/', $viewPath) . '.php';
        
        if (!file_exists($viewFile)) {
            throw new \Exception("View not found: $viewPath");
        }
        
        ob_start();
        include $viewFile;
        return ob_get_clean();
    }
    
    /**
     * Redirect to URL
     */
    protected function redirect($url, $statusCode = 302) {
        header("Location: $url", true, $statusCode);
        exit;
    }
    
    /**
     * Return JSON response
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Get POST data
     */
    protected function post($key = null, $default = null) {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Get GET data
     */
    protected function get($key = null, $default = null) {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }
    
    /**
     * Validate CSRF token
     */
    protected function validateCsrf() {
        $token = $this->post('csrf_token');
        
        if (!$token || !isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            throw new \Exception('CSRF token validation failed');
        }
        
        return true;
    }
}
