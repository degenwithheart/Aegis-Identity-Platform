<?php
namespace App\Core;

class Env {
    protected static $loaded = false;
    protected static $vars = [];

    public static function load($path) {
        if (self::$loaded) return;
        
        if (!file_exists($path)) {
            throw new \Exception(".env file not found at: $path");
        }
        
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue;
            
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            
            // Remove quotes
            $value = trim($value, '"\'');
            
            putenv("$name=$value");
            $_ENV[$name] = $value;
            self::$vars[$name] = $value;
        }
        
        self::$loaded = true;
    }

    public static function get($key, $default = null) {
        return self::$vars[$key] ?? getenv($key) ?: $default;
    }
}
