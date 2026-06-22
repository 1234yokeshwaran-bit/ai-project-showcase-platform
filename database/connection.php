<?php
/**
 * Database Connection Module using PDO
 * Anti Gravity AI Portfolio Hub
 */

require_once __DIR__ . '/../config/config.php';

function get_db_connection() {
    static $pdo = null;
    
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (\PDOException $e) {
            // In development, display error; in production, log it quietly
            die("Database Connection Failed: " . $e->getMessage());
        }
    }
    
    return $pdo;
}
?>
