<?php
class EnvLoader {
    private static $loaded = false;
    private static $vars = [];
    
    public static function load($path = null) {
        if (self::$loaded) {
            return;
        }

        if ($path === null) {
            $path = dirname(__DIR__) . '/.env';
        }

        if (!file_exists($path)) {
            error_log('Warning: .env file not found at: ' . $path . '. Using default values.');
            self::$loaded = true;
            return;
        }
        
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            // Skip comments
            if (strpos($line, '#') === 0) {
                continue;
            }
            
            // Parse key=value
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove quotes if present
                if ((strpos($value, '"') === 0 && strrpos($value, '"') === strlen($value) - 1) ||
                    (strpos($value, "'") === 0 && strrpos($value, "'") === strlen($value) - 1)) {
                    $value = substr($value, 1, -1);
                }
                
                // Handle variable substitution (${VAR})
                $value = preg_replace_callback('/\$\{([A-Z_]+)\}/', function($matches) {
                    return self::get($matches[1], '');
                }, $value);
                
                self::$vars[$key] = $value;
                
                // Also set as environment variable if not already set
                if (!getenv($key)) {
                    putenv("$key=$value");
                }
            }
        }
        
        self::$loaded = true;
    }
    
    public static function get($key, $default = null) {
        // First check our loaded vars
        if (isset(self::$vars[$key])) {
            return self::$vars[$key];
        }
        
        // Then check environment
        $value = getenv($key);
        if ($value !== false) {
            return $value;
        }
        
        return $default;
    }
    
    public static function required($key) {
        $value = self::get($key);
        
        if ($value === null || $value === '') {
            throw new Exception("Required environment variable '$key' is not set");
        }
        
        return $value;
    }
}
?>
