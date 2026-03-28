<?php
/**
 * Database Configuration File
 * Configure your MySQL database connection here
 */

// Database credentials - Update these for your Laragon setup
define('DB_HOST', 'localhost');
define('DB_NAME', 'rule_base_system');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default Laragon password is empty

// Database connection function
function getDatabaseConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Test database connection
function testDatabaseConnection() {
    try {
        $pdo = getDatabaseConnection();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// Global database connection variable
$pdo = getDatabaseConnection();
?>
