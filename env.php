<?php
/**
 * Environment Configuration Loader
 * Loads environment variables from .env file
 */

class EnvLoader {
    
    private static $loaded = false;
    private static $envVars = [];
    
    /**
     * Load environment variables from .env file
     */
    public static function load($envFile = null) {
        if (self::$loaded) {
            return;
        }
        
        if ($envFile === null) {
            $envFile = dirname(dirname(__DIR__)) . '/.env';
        }
        
        // If .env file doesn't exist, use default values
        if (!file_exists($envFile)) {
            self::setDefaults();
            self::$loaded = true;
            return;
        }
        
        try {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            
            if ($lines === false) {
                throw new Exception("Could not read .env file");
            }
            
            foreach ($lines as $line) {
                // Skip comments and empty lines
                $line = trim($line);
                if (empty($line) || strpos($line, '#') === 0) {
                    continue;
                }
                
                // Parse key=value pairs
                if (strpos($line, '=') !== false) {
                    list($key, $value) = explode('=', $line, 2);
                    $key = trim($key);
                    $value = trim($value);
                    
                    // Remove quotes if present
                    if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
                        (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
                        $value = substr($value, 1, -1);
                    }
                    
                    self::$envVars[$key] = $value;
                    $_ENV[$key] = $value;
                    putenv("$key=$value");
                }
            }
            
        } catch (Exception $e) {
            error_log("Error loading .env file: " . $e->getMessage());
            self::setDefaults();
        }
        
        self::$loaded = true;
    }
    
    /**
     * Set default environment values
     */
    private static function setDefaults() {
        $defaults = [
            'APP_ENV' => 'development',
            'BASE_URL' => 'http://localhost/ContructionLanding',
            'DB_HOST' => 'localhost',
            'DB_NAME' => 'bloom_constructions',
            'DB_USER' => 'root',
            'DB_PASS' => '',
            'CSRF_TOKEN_NAME' => 'csrf_token',
            'SESSION_LIFETIME' => '3600',
            'RATE_LIMIT_MAX_ATTEMPTS' => '3',
            'RATE_LIMIT_TIME_WINDOW' => '300'
        ];
        
        foreach ($defaults as $key => $value) {
            self::$envVars[$key] = $value;
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
    
    /**
     * Get environment variable value
     */
    public static function get($key, $default = null) {
        self::load();
        
        // Check in order: self::$envVars, $_ENV, getenv(), default
        if (isset(self::$envVars[$key])) {
            return self::$envVars[$key];
        }
        
        if (isset($_ENV[$key])) {
            return $_ENV[$key];
        }
        
        $value = getenv($key);
        if ($value !== false) {
            return $value;
        }
        
        return $default;
    }
    
    /**
     * Check if environment variable exists
     */
    public static function has($key) {
        self::load();
        return isset(self::$envVars[$key]) || isset($_ENV[$key]) || getenv($key) !== false;
    }
    
    /**
     * Get all environment variables
     */
    public static function all() {
        self::load();
        return array_merge($_ENV, self::$envVars);
    }
}

// Auto-load environment variables
EnvLoader::load();
