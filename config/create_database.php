<?php
// Create database script
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'dietchurch';

try {
    // Connect to MySQL server (without specifying database)
    $conn = new mysqli($host, $user, $password);
    
    if ($conn->connect_error) {
        throw new Exception('Connection failed: ' . $conn->connect_error);
    }
    
    // Create database if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8 COLLATE utf8_general_ci";
    if ($conn->query($sql) === TRUE) {
        echo "✓ Database '$dbname' created successfully or already exists\n";
    } else {
        throw new Exception('Error creating database: ' . $conn->error);
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
