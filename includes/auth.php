<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkUserRole($allowed_roles) {
    // Check if user is logged in
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header("Location: /new_Finelanka/login.php");
        exit();
    }

    // If $allowed_roles is a string, convert it to an array
    if (!is_array($allowed_roles)) {
        $allowed_roles = array($allowed_roles);
    }

    // Check if user's role is allowed
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: /new_Finelanka/index.php");
        exit();
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getCurrentUserRole() {
    return $_SESSION['role'] ?? null;
}

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getCurrentUsername() {
    return $_SESSION['username'] ?? null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error_msg'] = "Please login to access this page.";
        header("Location: /fineslanka/login.php");
        exit();
    }
}

function requireRole($roles) {
    requireLogin();
    
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    
    if (!in_array($_SESSION['role'], $roles)) {
        $_SESSION['error_msg'] = "You don't have permission to access this page.";
        header("Location: /fineslanka/index.php");
        exit();
    }
}

function logout() {
    session_start();
    session_unset();
    session_destroy();
    header("Location: /fineslanka/login.php");
    exit();
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        header('Location: /login.php');
        exit();
    }
}
?> 