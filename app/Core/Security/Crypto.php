<?php
namespace App\Core\Security;

class Crypto {
    
    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }

    public static function hashPassword($password, $salt) {
        $pepper = getenv('SECURE_STATIC_PEPPER') ?: '';
        return hash('sha512', $password . $salt . $pepper);
    }

    public static function verifyPassword($password, $salt, $hash) {
        return self::hashPassword($password, $salt) === $hash;
    }

    public static function encrypt($data, $key) {
        $iv = random_bytes(16);
        $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
        return base64_encode($iv . $encrypted);
    }

    public static function decrypt($data, $key) {
        $data = base64_decode($data);
        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);
        return openssl_decrypt($encrypted, 'AES-256-CBC', $key, 0, $iv);
    }
}
