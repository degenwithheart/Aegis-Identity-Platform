<?php
namespace App\Core\Database;

use PDO;
use App\Core\Env;

class Connection {
    private static $instance = null;

    public static function getInstance() {
        if (self::$instance === null) {
            $host = Env::get('DB_HOST', '127.0.0.1');
            $dbname = Env::get('DB_DATABASE', 'fortress_pro_db');
            $user = Env::get('DB_USERNAME', 'root');
            $pass = Env::get('DB_PASSWORD', '');
            
            $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
            
            self::$instance = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        }
        
        return self::$instance;
    }
}
