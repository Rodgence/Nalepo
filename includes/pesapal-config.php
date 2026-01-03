<?php
require_once __DIR__ . '/env-loader.php';

EnvLoader::load();

class PesaPalConfig {
    const SANDBOX_BASE_URL = 'https://cybqa.pesapal.com/pesapalv3';
    const LIVE_BASE_URL = 'https://pay.pesapal.com/v3';
    
    public static function getEnvironment() {
        return EnvLoader::get('PESAPAL_ENVIRONMENT', 'sandbox');
    }
    
    public static function getConsumerKey() {
        $env = self::getEnvironment();
        $key = $env === 'sandbox' ? 'PESAPAL_SANDBOX_CONSUMER_KEY' : 'PESAPAL_LIVE_CONSUMER_KEY';
        $value = EnvLoader::required($key);

        // Check if it's a placeholder value
        if (strpos($value, 'your_') === 0 || strpos($value, '_here') !== false) {
            throw new Exception("Please configure your Pesapal credentials in the .env file. The $key is still set to a placeholder value.");
        }

        return $value;
    }

    public static function getConsumerSecret() {
        $env = self::getEnvironment();
        $key = $env === 'sandbox' ? 'PESAPAL_SANDBOX_CONSUMER_SECRET' : 'PESAPAL_LIVE_CONSUMER_SECRET';
        $value = EnvLoader::required($key);

        // Check if it's a placeholder value
        if (strpos($value, 'your_') === 0 || strpos($value, '_here') !== false) {
            throw new Exception("Please configure your Pesapal credentials in the .env file. The $key is still set to a placeholder value.");
        }

        return $value;
    }
    
    public static function getBaseUrl() {
        return self::getEnvironment() === 'sandbox' ? self::SANDBOX_BASE_URL : self::LIVE_BASE_URL;
    }
    
    public static function getCallbackUrl() {
        return EnvLoader::get('PESAPAL_CALLBACK_URL', EnvLoader::get('APP_URL', 'http://localhost/Nalepo') . '/payment-callback.php');
    }
    
    public static function getAppUrl() {
        return EnvLoader::get('APP_URL', 'http://localhost/Nalepo');
    }
}
?>