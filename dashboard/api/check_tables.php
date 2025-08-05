<?php
// Start session and set headers
session_start();
header('Content-Type: application/json');

// Include database configuration
require_once __DIR__ . '/../../config/database.php';

// Initialize response
$response = [
    'status' => 'success',
    'tables' => [],
    'missing_tables' => []
];

try {
    // Create database connection
    $database = new Database();
    $db = $database->getConnection();
    
    // List of required tables
    $requiredTables = ['users', 'activities', 'donations', 'events', 'sermons'];
    
    // Check each table
    foreach ($requiredTables as $table) {
        try {
            $result = $db->query("SHOW TABLES LIKE '$table'");
            if ($result->rowCount() > 0) {
                $response['tables'][$table] = 'exists';
                
                // Get table structure
                $columns = [];
                $stmt = $db->query("DESCRIBE $table");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $columns[$row['Field']] = $row['Type'];
                }
                $response['tables'][$table . '_columns'] = $columns;
            } else {
                $response['tables'][$table] = 'missing';
                $response['missing_tables'][] = $table;
            }
        } catch (PDOException $e) {
            $response['tables'][$table] = 'error: ' . $e->getMessage();
        }
    }
    
} catch (Exception $e) {
    $response = [
        'status' => 'error',
        'message' => 'Database connection failed: ' . $e->getMessage()
    ];
    http_response_code(500);
}

echo json_encode($response, JSON_PRETTY_PRINT);
