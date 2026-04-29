<?php
/**
 * Configuration File
 * Set your database credentials here
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'mahaqazat');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PORT', 3306);
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('APP_NAME', 'Mahaqazat');
define('APP_URL', 'http://localhost/Mahaqazat');
define('APP_ENV', 'development');

// Security Settings
define('SESSION_TIMEOUT', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('PASSWORD_MIN_LENGTH', 8);

// Error reporting
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
}

// Set default timezone
date_default_timezone_set('Asia/Kolkata');
?>
