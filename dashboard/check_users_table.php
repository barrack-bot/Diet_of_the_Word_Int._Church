<?php
require_once __DIR__ . '/../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Check if users table exists
    $stmt = $db->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() === 0) {
        die("Error: The 'users' table does not exist in the database.\n");
    }
    
    // Get table structure
    $stmt = $db->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Users table structure:\n";
    echo str_pad("Field", 20) . str_pad("Type", 20) . str_pad("Null", 10) . str_pad("Key", 10) . "Default\n";
    echo str_repeat("-", 70) . "\n";
    
    foreach ($columns as $column) {
        echo str_pad($column['Field'], 20) . 
             str_pad($column['Type'], 20) . 
             str_pad($column['Null'], 10) . 
             str_pad($column['Key'], 10) . 
             $column['Default'] . "\n";
    }
    
    // Check sample data
    echo "\nSample data (first 5 users):\n";
    $stmt = $db->query("SELECT id, full_name, email, role, status FROM users LIMIT 5");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($users) > 0) {
        foreach ($users as $user) {
            echo "ID: " . $user['id'] . 
                 " | Name: " . $user['full_name'] . 
                 " | Email: " . $user['email'] . 
                 " | Role: " . ($user['role'] ?? 'NULL') . 
                 " | Status: " . $user['status'] . "\n";
        }
    } else {
        echo "No users found in the database.\n";
    }
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage() . "\n");
}
?>
