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

// Get the officer ID from session
$officer_id = $_SESSION['user_id'];

// Validate and sanitize input
$user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
$vehicle_no = mysqli_real_escape_string($conn, $_POST['vehicle_no']);
$violation = mysqli_real_escape_string($conn, $_POST['violation']);
$amount = floatval($_POST['amount']);
$due_date = mysqli_real_escape_string($conn, $_POST['due_date']);
$location = mysqli_real_escape_string($conn, $_POST['location']);

// Validate amount
if ($amount <= 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid fine amount']);
    exit();
}

// Check if user exists
$user_query = "SELECT id FROM users WHERE license_number = ? AND role = 'user'";
$stmt = mysqli_prepare($conn, $user_query);
mysqli_stmt_bind_param($stmt, "s", $user_id);
mysqli_stmt_execute($stmt);
$user_result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($user_result) === 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'User not found. Please register the user first.']);
    exit();
}

$user = mysqli_fetch_assoc($user_result);
$user_id = $user['id'];

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Insert the fine
    $insert_query = "INSERT INTO fines (officer_id, user_id, vehicle_no, violation, amount, due_date, location, status, email_status, created_at) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', 'not_sent', NOW())";
    
    $stmt = mysqli_prepare($conn, $insert_query);
    mysqli_stmt_bind_param($stmt, "iissdss", $officer_id, $user_id, $vehicle_no, $violation, $amount, $due_date, $location);
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Error inserting fine");
    }

    $fine_id = mysqli_insert_id($conn);

    // Commit transaction
    mysqli_commit($conn);

    header('Content-Type: application/json');
    echo json_encode([
        'success' => true, 
        'message' => 'Fine has been issued successfully',
        'fine_id' => $fine_id
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    mysqli_rollback($conn);
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Error issuing fine: ' . $e->getMessage()
    ]);
}

// Close database connection
mysqli_close($conn); 