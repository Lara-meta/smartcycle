<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /smartcycle/login.php");
    exit();
}


function requireRole($requiredRole) {
    if ($_SESSION['role'] !== $requiredRole) {
        header("Location: /smartcycle/login.php");
        exit();
    }
}
?>