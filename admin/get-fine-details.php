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

if (!isset($_GET['id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Fine ID is required']);
    exit();
}

$fine_id = mysqli_real_escape_string($conn, $_GET['id']);

// Get fine details with user information
$query = "SELECT f.*, u.username, u.email,
          CASE 
            WHEN f.status = 'pending' THEN 'Pending'
            WHEN f.status = 'paid' THEN 'Paid'
            WHEN f.status = 'extension_requested' THEN 'Extension Requested'
            WHEN f.status = 'disputed' THEN 'Disputed'
            WHEN f.status = 'overdue' THEN 'Overdue'
          END as status_text
          FROM fines f
          LEFT JOIN users u ON f.user_id = u.id
          WHERE f.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $fine_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Fine not found']);
    exit();
}

$fine = $result->fetch_assoc();

// Format dates
$fine['created_at'] = date('M d, Y H:i', strtotime($fine['created_at']));
$fine['due_date'] = date('M d, Y', strtotime($fine['due_date']));

header('Content-Type: application/json');
echo json_encode($fine);

$stmt->close(); 