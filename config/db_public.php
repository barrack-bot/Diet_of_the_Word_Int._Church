<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Detect environment
if (strpos($_SERVER['HTTP_HOST'], 'infinityfree.com') !== false || strpos(__DIR__, 'infinityfree.com') !== false) {
    // InfinityFree environment
    $host = 'sql301.byetcluster.com';
    $user = 'if0_39482155';
    $password = 'axAWXJ1Sjd';
    $dbname = 'if0_39482155_dietchurch';
} else {
    // Local environment
    $host = 'localhost';
    $user = 'root';
    $password = '';
    $dbname = 'dietchurch';
}

// Create mysqli connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Database connection failed.");
}

$conn->set_charset("utf8");
?>
