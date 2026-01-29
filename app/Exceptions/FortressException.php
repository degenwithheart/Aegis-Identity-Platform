<?php
namespace App\Exceptions;

/**
 * Base Fortress Exception
 */
class FortressException extends \Exception {
    protected $statusCode = 500;
    
    public function getStatusCode() {
        return $this->statusCode;
    }
    
    public function render() {
        http_response_code($this->statusCode);
        
        if (getenv('APP_DEBUG') === 'true') {
            echo "<h1>Exception: " . get_class($this) . "</h1>";
            echo "<p>{$this->getMessage()}</p>";
            echo "<pre>{$this->getTraceAsString()}</pre>";
        } else {
            echo "<h1>Error</h1><p>An error occurred.</p>";
        }
    }
}
