<?php
session_start();
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check if email exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['full_name'];

        // Standardize role name (handle both super_admin and admin)
        $role = $user['role'] === 'super_admin' ? 'admin' : $user['role'];
        $_SESSION['user_role'] = $role; // Update session with standardized role

        // Redirect based on role
        switch ($role) {
            case 'admin':
                header('Location: ../dashboard/dashboard.php');
                break;
            case 'bishop':
                header('Location: ../dashboard/bishop.php');
                break;
            case 'sub_admin':
                header('Location: ../dashboard/sub_admin.php');
                break;
            case 'instructor':
                header('Location: ../dashboard/teacher.php');
                break;
            case 'user':
            default:
                header('Location: ../index.php');
                break;
        }
        exit;
    } else {
        header("Location: login.php?error=Invalid email or password");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
