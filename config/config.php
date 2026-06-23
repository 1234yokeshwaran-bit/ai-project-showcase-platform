<?php
/**
 * Global Configuration Settings
 * Anti Gravity AI Portfolio Hub
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error Reporting (Turn on during development, turn off in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database Connection Constants
define('DB_HOST', 'localhost');
define('DB_NAME', 'antigravity_portfolio');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// App Paths & URLs
define('APP_NAME', 'Anti Gravity AI Portfolio Hub');
// Dynamic BASE_URL detection
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$detected_base = '';
if (strpos($scriptName, '/Anti-Gravity-AI-Portfolio-Hub') === 0) {
    $detected_base = '/Anti-Gravity-AI-Portfolio-Hub';
}
define('BASE_URL', $detected_base);

/**
 * Sanitize User Input to prevent XSS
 * @param string $data
 * @return string
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Check if the user is authenticated
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if the logged-in user is an admin
 * @return bool
 */
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Redirect to a specific URL helper
 * @param string $path
 */
function redirect($path) {
    header("Location: " . BASE_URL . $path);
    exit;
}
?>
