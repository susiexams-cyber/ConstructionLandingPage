<?php
/**
 * CSRF Token Utilities
 * Provides CSRF token generation and validation
 */

require_once dirname(__DIR__) . '/config/env.php';

class CSRF {
    
    private static function getTokenName() {
        return EnvLoader::get('CSRF_TOKEN_NAME', 'bloom_csrf_token');
    }
    
    public static function generateToken() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $token = bin2hex(random_bytes(32));
        $_SESSION[self::getTokenName()] = $token;
        
        return $token;
    }
    
    public static function getToken() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION[self::getTokenName()])) {
            return self::generateToken();
        }
        
        return $_SESSION[self::getTokenName()];
    }
    
    public static function validateToken($token) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION[self::getTokenName()])) {
            return false;
        }
        
        $sessionToken = $_SESSION[self::getTokenName()];
        
        // Use hash_equals to prevent timing attacks
        return hash_equals($sessionToken, $token);
    }
    
    public static function getTokenField() {
        $token = self::getToken();
        $tokenName = self::getTokenName();
        return "<input type='hidden' name='{$tokenName}' value='{$token}'>";
    }
    
    public static function validateRequest($method = 'POST') {
        $tokenName = self::getTokenName();
        
        if ($method === 'POST') {
            $token = $_POST[$tokenName] ?? '';
        } elseif ($method === 'GET') {
            $token = $_GET[$tokenName] ?? '';
        } else {
            return false;
        }
        
        return self::validateToken($token);
    }
    
    public static function regenerateToken() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        unset($_SESSION[self::getTokenName()]);
        return self::generateToken();
    }
}
