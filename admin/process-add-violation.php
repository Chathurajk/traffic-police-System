<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input
    $violation_name = trim(mysqli_real_escape_string($conn, $_POST['violation_name']));
    $fine_amount = floatval($_POST['fine_amount']);
    $description = trim(mysqli_real_escape_string($conn, $_POST['description'] ?? ''));

    // Validate input
    if (empty($violation_name)) {
        $_SESSION['error'] = "Violation name is required.";
        header('Location: manage-violations.php');
        exit();
    }

    if ($fine_amount <= 0) {
        $_SESSION['error'] = "Fine amount must be greater than zero.";
        header('Location: manage-violations.php');
        exit();
    }

    // Insert new violation
    $query = "INSERT INTO violations (violation_name, fine_amount, description) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sds", $violation_name, $fine_amount, $description);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Violation added successfully.";
    } else {
        $_SESSION['error'] = "Error adding violation: " . $conn->error;
    }

    $stmt->close();
    
    // Redirect back to violations management page
    header('Location: manage-violations.php');
    exit();
} else {
    // If not POST request, redirect to violations management page
    header('Location: manage-violations.php');
    exit();
}
?>