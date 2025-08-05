<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header('Location: ../pages/index.php');
    exit;
}

// Restrict access to specific roles
function requireRole(array $allowedRoles) {
    if (!in_array($_SESSION['user_role'], $allowedRoles)) {
        header('Location: ../pages/index.php');
        exit;
    }
}
