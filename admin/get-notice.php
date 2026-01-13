<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in (can be admin, officer or regular user)
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if (!isset($_GET['id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Notice ID is required']);
    exit();
}

$notice_id = mysqli_real_escape_string($conn, $_GET['id']);

// Get notice details
$query = "SELECT * FROM notices WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $notice_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Notice not found']);
    exit();
}

$notice = $result->fetch_assoc();

// Format dates
$notice['created_at'] = date('M d, Y H:i', strtotime($notice['created_at']));
$notice['updated_at'] = date('M d, Y H:i', strtotime($notice['updated_at']));

header('Content-Type: application/json');
echo json_encode($notice);

$stmt->close(); 