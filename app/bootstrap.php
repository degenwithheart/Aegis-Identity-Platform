<?php
/**
 * Initializing Container, Autoloader, AI Defense, and Global Security Middlewares
 */

require_once __DIR__ . '/Core/Autoloader.php';
\App\Core\Autoloader::register();

use App\Core\DI\Container;
use App\Core\Env;
use App\Middleware\AIDefenseMiddleware;

// Load Env
Env::load(__DIR__ . '/../.env');

// Init Container
$container = new Container();

// Global Security Settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.cookie_secure', 1); // Require HTTPS
ini_set('display_errors', 0);
ini_set('log_errors', 1);

session_start();

// AI Defense Middleware
if (Env::get('AI_DEFENSE_ENABLED', true)) {
    $aiDefense = new AIDefenseMiddleware();
    $aiDefense->handle($_SERVER);
}

// Anti-Session Hijacking Logic
if (isset($_SESSION['user_id'])) {
    $fp = md5($_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']);
    if (!isset($_SESSION['fingerprint']) || $_SESSION['fingerprint'] !== $fp) {
        session_destroy();
        header("Location: /login?error=security_mismatch");
        exit;
    }
    
    // Session timeout check
    if (isset($_SESSION['last_activity'])) {
        $timeout = Env::get('SESSION_LIFETIME', 3600);
        if (time() - $_SESSION['last_activity'] > $timeout) {
            session_destroy();
            header("Location: /login?error=session_expired");
            exit;
        }
    }
    $_SESSION['last_activity'] = time();
}

// CSRF Token Generation
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

return $container;
