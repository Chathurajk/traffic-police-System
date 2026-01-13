<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $vehicle_no = mysqli_real_escape_string($conn, $_POST['vehicle_no']);
    $violation = mysqli_real_escape_string($conn, $_POST['violation']);
    $amount = floatval($_POST['amount']);
    $due_date = mysqli_real_escape_string($conn, $_POST['due_date']);
    
    // Validate inputs
    if (empty($user_id) || empty($vehicle_no) || empty($violation) || $amount <= 0 || empty($due_date)) {
        $_SESSION['error'] = "All fields are required and amount must be greater than 0";
        header('Location: manage-fines.php');
        exit();
    }

    // Insert new fine
    $query = "INSERT INTO fines (user_id, vehicle_no, violation, amount, due_date, status, created_at, officer_id) 
              VALUES (?, ?, ?, ?, ?, 'pending', NOW(), 2)";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issds", $user_id, $vehicle_no, $violation, $amount, $due_date);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Fine has been added successfully";
    } else {
        $_SESSION['error'] = "Failed to add fine: " . $conn->error;
    }
    
    $stmt->close();
} else {
    $_SESSION['error'] = "Invalid request method";
}

header('Location: manage-fines.php');
exit(); 