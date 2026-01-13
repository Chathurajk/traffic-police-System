<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Get JSON data from request body
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

// Check if violation_id is provided
if (!isset($data['violation_id']) || empty($data['violation_id'])) {
    echo json_encode(['success' => false, 'message' => 'Violation ID is required']);
    exit();
}

$violation_id = intval($data['violation_id']);

// Delete violation
$query = "DELETE FROM violations WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $violation_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Violation deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Violation not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Error deleting violation: ' . $conn->error]);
}

$stmt->close();
exit();
?>