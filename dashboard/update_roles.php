<?php
require_once '../config/database.php';

header('Content-Type: text/plain');
echo "Starting role update...\n";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // 1. First, update all super_admin users to admin
    $stmt = $db->prepare("UPDATE users SET role = 'admin' WHERE role = 'super_admin'");
    $stmt->execute();
    $updated = $stmt->rowCount();
    
    echo "Updated $updated users from super_admin to admin\n";
    
    // 2. Now update the ENUM type if it exists
    try {
        $db->exec("ALTER TABLE users MODIFY COLUMN role ENUM('admin','bishop','instructor','sub_admin','student') DEFAULT 'student'");
        echo "Successfully updated role ENUM definition\n";
    } catch (PDOException $e) {
        echo "Note: Could not update ENUM definition (this might be expected if already updated): " . $e->getMessage() . "\n";
    }
    
    // 3. Verify the changes
    $stmt = $db->query("SELECT id, full_name, email, role FROM users WHERE role IN ('admin', 'super_admin')");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nCurrent admin users:\n";
    foreach ($admins as $admin) {
        echo "ID: {$admin['id']} | Name: {$admin['full_name']} | Email: {$admin['email']} | Role: {$admin['role']}\n";
    }
    
    echo "\nUpdate complete!\n";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage() . "\n");
}
?>
