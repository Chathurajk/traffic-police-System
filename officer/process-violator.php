<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is an officer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Validate and sanitize input
$username = mysqli_real_escape_string($conn, $_POST['username']);
$email = mysqli_real_escape_string($conn, filter_var($_POST['email'], FILTER_SANITIZE_EMAIL));
$license_number = mysqli_real_escape_string($conn, $_POST['license_number']);
$password = $_POST['password'];

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit();
}

// Validate password
if (strlen($password) < 8 || !preg_match("/[A-Za-z]/", $password) || !preg_match("/\d/", $password)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters long and include both letters and numbers']);
    exit();
}

// Check if email already exists
$email_check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
if (mysqli_num_rows($email_check) > 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Email already registered']);
    exit();
}

// Check if license number already exists
$license_check = mysqli_query($conn, "SELECT id FROM users WHERE license_number = '$license_number'");
if (mysqli_num_rows($license_check) > 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'License number already registered']);
    exit();
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Insert the user
    $insert_query = "INSERT INTO users (username, email, password, license_number, role, status, created_at) 
                     VALUES (?, ?, ?, ?, 'user', 'active', NOW())";
    
    $stmt = mysqli_prepare($conn, $insert_query);
    mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $hashed_password, $license_number);
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Error registering violator");
    }

    $user_id = mysqli_insert_id($conn);

    // Commit transaction
    mysqli_commit($conn);

    header('Content-Type: application/json');
    echo json_encode([
        'success' => true, 
        'message' => 'Violator has been registered successfully',
        'user_id' => $user_id
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    mysqli_rollback($conn);
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Error registering violator: ' . $e->getMessage()
    ]);
}

// Close database connection
mysqli_close($conn); 