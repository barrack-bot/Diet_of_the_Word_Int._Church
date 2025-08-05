<?php
// Start session and set headers
session_start();
header('Content-Type: application/json');

// Include database configuration
require_once __DIR__ . '/../../config/database.php';

// Initialize response
$response = ['status' => 'error', 'message' => 'Invalid request'];

// Auth check temporarily disabled for debugging
// if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'super_admin') {
//     http_response_code(403);
//     echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
//     exit();
// }

// Get request method and action
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Route requests
switch ($action) {
    case 'get_users':
        getUsers();
        break;
    case 'get_user':
        getSingleUser();
        break;
    case 'create_user':
        if ($method === 'POST') {
            createUser();
        } else {
            http_response_code(405);
            $response['message'] = 'Method not allowed';
            echo json_encode($response);
        }
        break;
    case 'update_user':
        if ($method === 'POST') {
            updateUser();
        } else {
            http_response_code(405);
            $response['message'] = 'Method not allowed';
            echo json_encode($response);
        }
        break;
    case 'delete_user':
        if ($method === 'POST') {
            deleteUser();
        } else {
            http_response_code(405);
            $response['message'] = 'Method not allowed';
            echo json_encode($response);
        }
        break;
    default:
        http_response_code(400);
        echo json_encode($response);
}

// Create user
function createUser() {
    global $response;
    $required = ['full_name', 'email', 'role', 'status', 'password'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            http_response_code(400);
            $response['message'] = 'Missing required field: ' . $field;
            echo json_encode($response);
            return;
        }
    }

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $role = trim($_POST['role']);
    $status = trim($_POST['status']);
    $password = $_POST['password'];

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $database = new Database();
        $db = $database->getConnection();
        $stmt = $db->prepare("INSERT INTO users (full_name, email, role, status, password, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$full_name, $email, $role, $status, $password_hash]);
        $response = [
            'status' => 'success',
            'message' => 'User created successfully'
        ];
    } catch (PDOException $e) {
        http_response_code(500);
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
            $response['message'] = 'A user with this email already exists.';
        } else {
            $response['message'] = 'Database error: ' . $e->getMessage();
        }
    }
    echo json_encode($response);
}

// Get all users
function getUsers() {
    global $response;
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // Debug: Log database connection status
        error_log('Database connection established: ' . ($db ? 'Yes' : 'No'));
        
        $query = "SELECT id, username, first_name, last_name, full_name, email, role, status, created_at FROM users ORDER BY created_at DESC";
        $stmt = $db->query($query);
        
        if ($stmt === false) {
            $error = $db->errorInfo();
            error_log('Query error: ' . print_r($error, true));
            throw new PDOException('Query failed: ' . ($error[2] ?? 'Unknown error'));
        }
        
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        error_log('Fetched users: ' . count($users));
        
        $response = [
            'status' => 'success',
            'data' => $users,
            'debug' => [
                'count' => count($users),
                'server' => $_SERVER
            ]
        ];
    } catch (PDOException $e) {
        http_response_code(500);
        $response['message'] = 'Database error: ' . $e->getMessage();
        error_log('Error in getUsers: ' . $e->getMessage());
        error_log('Stack trace: ' . $e->getTraceAsString());
    }
    
    // Add debug info
    $response['debug'] = $response['debug'] ?? [];
    $response['debug']['timestamp'] = date('Y-m-d H:i:s');
    
    header('Content-Type: application/json');
    echo json_encode($response);
}

// Get single user
function getSingleUser() {
    global $response;
    
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        http_response_code(400);
        $response['message'] = 'Invalid user ID';
        echo json_encode($response);
        return;
    }
    
    $userId = (int)$_GET['id'];
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $stmt = $db->prepare("SELECT id, full_name, email, role, status, created_at FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $response = [
                'status' => 'success',
                'data' => $user
            ];
        } else {
            http_response_code(404);
            $response['message'] = 'User not found';
        }
    } catch (PDOException $e) {
        http_response_code(500);
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
    
    echo json_encode($response);
}

// Update user
function updateUser() {
    global $response;
    
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        http_response_code(400);
        $response['message'] = 'Invalid user ID';
        echo json_encode($response);
        return;
    }
    
    $userId = (int)$_GET['id'];
    $required = ['full_name', 'email', 'role', 'status'];
    
    // Check required fields
    foreach ($required as $field) {
        if (!isset($_POST[$field])) {
            http_response_code(400);
            $response['message'] = 'Missing required field: ' . $field;
            echo json_encode($response);
            return;
        }
    }
    
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $role = trim($_POST['role']);
    $status = trim($_POST['status']);
    
    // Standardize role name (handle both super_admin and admin)
    $role = ($role === 'super_admin') ? 'admin' : $role;
    
    // Validate role
    $validRoles = ['member', 'instructor', 'bishop', 'admin'];
    if (!in_array($role, $validRoles)) {
        http_response_code(400);
        $response['message'] = 'Invalid role specified';
        echo json_encode($response);
        return;
    }
    
    // Validate status
    $validStatuses = ['active', 'pending', 'inactive'];
    if (!in_array($status, $validStatuses)) {
        http_response_code(400);
        $response['message'] = 'Invalid status specified';
        echo json_encode($response);
        return;
    }
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // Check if email already exists for another user
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $userId]);
        if ($stmt->fetch()) {
            http_response_code(400);
            $response['message'] = 'Email already in use by another account';
            echo json_encode($response);
            return;
        }
        
        // Update user data
        $params = [
            'full_name' => $full_name,
            'email' => $email,
            'role' => $role,
            'status' => $status,
            'id' => $userId
        ];
        
        $sql = "UPDATE users SET full_name = :full_name, email = :email, role = :role, status = :status";
        
        // Update password if provided
        if (!empty($_POST['password'])) {
            if (strlen($_POST['password']) < 8) {
                http_response_code(400);
                $response['message'] = 'Password must be at least 8 characters';
                echo json_encode($response);
                return;
            }
            $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql .= ", password = :password";
            $params['password'] = $password_hash;
        }
        
        $sql .= " WHERE id = :id";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        
        if ($stmt->rowCount() > 0) {
            $response = [
                'status' => 'success',
                'message' => 'User updated successfully'
            ];
        } else {
            http_response_code(404);
            $response['message'] = 'User not found or no changes made';
        }
    } catch (PDOException $e) {
        http_response_code(500);
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
    
    echo json_encode($response);
}

// Delete user
function deleteUser() {
    global $response;
    
    if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
        http_response_code(400);
        $response['message'] = 'Invalid user ID';
        echo json_encode($response);
        return;
    }
    
    $userId = (int)$_POST['id'];
    
    // Prevent deleting own account
    if (isset($_SESSION['user_id']) && $userId === (int)$_SESSION['user_id']) {
        http_response_code(400);
        $response['message'] = 'You cannot delete your own account';
        echo json_encode($response);
        return;
    }
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        
        if ($stmt->rowCount() > 0) {
            $response = [
                'status' => 'success',
                'message' => 'User deleted successfully'
            ];
        } else {
            http_response_code(404);
            $response['message'] = 'User not found';
        }
    } catch (PDOException $e) {
        http_response_code(500);
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
    
    echo json_encode($response);
}
?>
