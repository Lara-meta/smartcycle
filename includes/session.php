<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Role-based access control
// Each folder checks its own allowed role
// Usage: put this at top of any protected page AFTER session.php
// Example inside admin/manage_users.php:
//   require_once '../includes/session.php';
//   requireRole('admin');

function requireRole($requiredRole) {
    if ($_SESSION['role'] !== $requiredRole) {
        header("Location: ../login.php");
        exit();
    }
}
?>