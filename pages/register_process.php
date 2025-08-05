<?php
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password_plain = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = 'user'; // default role

    if (empty($full_name) || empty($email) || empty($password_plain) || empty($confirm_password)) {
        header("Location: login.php?error=Please fill all fields");
        exit;
    }

    if ($password_plain !== $confirm_password) {
        header("Location: login.php?error=Passwords do not match");
        exit;
    }

    // Check if email exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        header("Location: login.php?error=Email already registered");
        exit;
    }

    try {
        $hashed = password_hash($password_plain, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$full_name, $email, $hashed, $role]);

        header("Location: login.php?success=Registration successful. Please log in.");
        exit;
    } catch (PDOException $e) {
        header("Location: login.php?error=Registration failed.");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
