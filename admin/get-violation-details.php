<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Violation ID is required']);
    exit();
}

$violation_id = intval($_GET['id']);

// Fetch violation details
$query = "SELECT * FROM violations WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $violation_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('HTTP/1.1 404 Not Found');
    echo json_encode(['error' => 'Violation not found']);
    exit();
}

$violation = $result->fetch_assoc();
$stmt->close();

// Convert to JSON and return
header('Content-Type: application/json');
echo json_encode($violation);
exit();
?>