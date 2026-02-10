<?php
// WARNING: Never expose this file to the public or commit with real credentials.

/**
 * Database Configuration File
 * 
 * Establishes a secure connection to the MySQL database
 * for the Bonnie Computer Hub system.
 * 
 * @author Bonnie Computer Hub
 * @version 2.0
 */

// Check if the connection is already established
global $conn;
if (isset($conn) && $conn instanceof mysqli) {
    return $conn;
}

// Start session at the very beginning if not already started
if (session_status() === PHP_SESSION_NONE) {
    // Set session configuration before starting
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    
    // Set secure parameters if using HTTPS
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', '1');
    }
    
    session_start();
}



// Database connection credentials
$db_config = [
    'host' => 'localhost',
    'user' => 'root',
    'pass' => '',
    'name' => 'diet_church_system',
    'charset' => 'utf8mb4'
];

// Error handling function
if (!function_exists('handle_database_error')) {
    function handle_database_error($message, $error = null) {
        error_log('Database Error: ' . $message . ($error ? ' - ' . $error : ''));
        
        // In production, show a generic error message
        if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) {
            die('We are experiencing technical difficulties. Please try again later.');
        }
        
        // In development, show detailed error
        die('<h2>Database Error</h2><p>' . htmlspecialchars($message) . 
            ($error ? '<br>Error: ' . htmlspecialchars($error) : '') . '</p>');
    }
}

// Create a new MySQLi connection object
try {
    $conn = new mysqli(
        $db_config['host'],
        $db_config['user'],
        $db_config['pass'],
        $db_config['name']
    );

    // Check connection
    if ($conn->connect_error) {
        throw new Exception('Connection failed: ' . $conn->connect_error);
    }

    // Set the character set
    if (!$conn->set_charset($db_config['charset'])) {
        throw new Exception('Error setting charset: ' . $conn->error);
    }

    // Set timezone
    $conn->query("SET time_zone = '+03:00'");
    
    // Set error reporting for the connection
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    
} catch (Exception $e) {
    handle_database_error('Database connection failed', $e->getMessage());
}

// Define other application-wide constants
if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'Bonnie Computer Hub');
}
if (!defined('ADMIN_EMAIL')) {
    define('ADMIN_EMAIL', 'info@bonniecomputerhub.com');
}

// Return the connection object
return $conn;
?>
