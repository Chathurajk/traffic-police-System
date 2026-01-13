<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/Mailer.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Get the POST data
$data = json_decode(file_get_contents('php://input'), true);
$fine_id = isset($data['fine_id']) ? intval($data['fine_id']) : 0;

if (!$fine_id) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid fine ID']);
    exit();
}

// Get fine details with user and officer information
$query = "SELECT f.*, u.email as user_email, u.username as user_name, 
          o.email as officer_email, o.username as officer_name
          FROM fines f
          LEFT JOIN users u ON f.user_id = u.id
          LEFT JOIN users o ON f.officer_id = o.id
          WHERE f.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $fine_id);
$stmt->execute();
$result = $stmt->get_result();
$fine = $result->fetch_assoc();

if (!$fine) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Fine not found']);
    exit();
}

// Send email using Mailer class
$email_sent = Mailer::sendFineNotification(
    $fine['user_email'],
    $fine['user_name'],
    $fine['officer_email'],
    $fine['officer_name'],
    $fine
);

// Update the email status in the database
$update_query = "UPDATE fines SET email_status = ? WHERE id = ?";
$stmt = $conn->prepare($update_query);
$status = $email_sent ? 'sent' : 'failed';
$stmt->bind_param("si", $status, $fine_id);
$stmt->execute();

// Return the result
header('Content-Type: application/json');
echo json_encode([
    'success' => $email_sent,
    'message' => $email_sent ? 'Email sent successfully' : 'Failed to send email'
]); 