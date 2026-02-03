<?php
require_once 'vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTAuth {
    private static $key = 'laptop_parts_secret_2026!@#';

    public static function generateToken($userData) {
        $payload = [
            'iss' => 'laptopparts.ru',
            'aud' => 'laptopparts.ru',
            'iat' => time(),
            'nbf' => time(),
            'exp' => time() + (60 * 60 * 24),
            'data' => $userData
        ];
        return JWT::encode($payload, self::$key, 'HS256');
    }

    public static function validateToken($token) {
        try {
            $decoded = JWT::decode($token, new Key(self::$key, 'HS256'));
            return (array) $decoded->data; 
        } catch (Exception $e) {
            return false;
        }
    }
}
?>