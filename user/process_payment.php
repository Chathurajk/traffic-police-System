<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

// Set headers for JSON response
header('Content-Type: application/json');

// Get the POST data
$data = json_decode(file_get_contents('php://input'), true);
$fine_id = isset($data['fine_id']) ? (int)$data['fine_id'] : 0;
$user_id = $_SESSION['user_id'];

try {
    // Start transaction
    $conn->begin_transaction();

    // Verify fine exists and belongs to user
    $query = "SELECT * FROM fines WHERE id = ? AND user_id = ? AND status != 'paid' LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $fine_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $fine = $result->fetch_assoc();

    if (!$fine) {
        throw new Exception('Invalid fine or already paid');
    }

    // Update fine status to paid
    $update_query = "UPDATE fines SET 
                    status = 'paid',
                    paid_at = CURRENT_TIMESTAMP,
                    updated_at = CURRENT_TIMESTAMP
                    WHERE id = ? AND user_id = ?";
    
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ii", $fine_id, $user_id);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to update fine status');
    }

    // Create payment record
    $payment_query = "INSERT INTO payments (fine_id, user_id, amount, payment_date) 
                     VALUES (?, ?, ?, CURRENT_TIMESTAMP)";
    
    $stmt = $conn->prepare($payment_query);
    $stmt->bind_param("iid", $fine_id, $user_id, $fine['amount']);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to record payment');
    }

    // Commit transaction
    $conn->commit();

    // Send success response
    echo json_encode([
        'success' => true,
        'message' => 'Payment processed successfully'
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();

    // Send error response
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} 