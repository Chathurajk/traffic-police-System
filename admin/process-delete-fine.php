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

if (!isset($data['fine_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$fine_id = $data['fine_id'];

// Start transaction
$conn->begin_transaction();

try {
    // Delete the fine
    $query = "DELETE FROM fines WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $fine_id);
    
    if ($stmt->execute()) {
        $conn->commit();
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Fine has been deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete fine');
    }
} catch (Exception $e) {
    $conn->rollback();
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$stmt->close(); 