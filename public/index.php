<?php
/**
 * Entry Point
 * All requests are routed through this file
 */

// Bootstrap the application
$container = require_once __DIR__ . '/../app/bootstrap.php';

use App\Core\Http\Request;
use App\Core\Http\Response;

// Create request
$request = new Request();

// Load routes
$router = require_once __DIR__ . '/../routes/web.php';

// Dispatch request
try {
    $router->dispatch($request);
} catch (\Exception $e) {
    // Handle exceptions
    http_response_code(500);
    
    if (getenv('APP_DEBUG') === 'true') {
        echo "<h1>Error</h1>";
        echo "<p>{$e->getMessage()}</p>";
        echo "<pre>{$e->getTraceAsString()}</pre>";
    } else {
        include __DIR__ . '/../resources/views/errors/500.php';
    }
}
