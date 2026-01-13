<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Get the POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['notice_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Notice ID is required']);
    exit();
}

$notice_id = mysqli_real_escape_string($conn, $data['notice_id']);

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Delete the notice
    $query = "DELETE FROM notices WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $notice_id);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to delete notice');
    }

    mysqli_commit($conn);
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Notice deleted successfully'
    ]);

} catch (Exception $e) {
    mysqli_rollback($conn);
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$stmt->close(); 