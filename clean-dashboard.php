<?php
/**
 * Mahaqazat - Qazat Department Portal
 * Core PHP Application - Clean Start
 */

// Start session
session_start();

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Define constants
define('ROOT_PATH', __DIR__);
define('APP_NAME', 'Mahaqazat');
define('APP_VERSION', '1.0.0');

// Load configuration
require_once ROOT_PATH . '/config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Load dependencies
require_once ROOT_PATH . '/includes/Database.php';
require_once ROOT_PATH . '/includes/Auth.php';
require_once ROOT_PATH . '/includes/helpers.php';

// Load templates
$page_title = 'Dashboard - ' . APP_NAME;
include ROOT_PATH . '/templates/header.php';
?>
