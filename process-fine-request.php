<?php
session_start();
require_once 'config/database.php';
require_once 'includes/auth.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Please log in to continue']);
    exit();
}

// Check if required data is present
if (!isset($_POST['fine_id']) || !isset($_POST['request_type']) || !isset($_POST['reason'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit();
}

$fine_id = mysqli_real_escape_string($conn, $_POST['fine_id']);
$request_type = mysqli_real_escape_string($conn, $_POST['request_type']);
$reason = mysqli_real_escape_string($conn, $_POST['reason']);
$user_id = $_SESSION['user_id'];

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Check if fine exists and belongs to the user
    $check_query = "SELECT status FROM fines WHERE id = ? AND user_id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param('ii', $fine_id, $user_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('Fine not found or does not belong to you');
    }

    $current_status = $result->fetch_assoc()['status'];
    $new_status = '';
    $message = '';

    // Validate request type and current status
    switch ($request_type) {
        case 'extension':
            if ($current_status !== 'pending' && $current_status !== 'overdue') {
                throw new Exception('Extension can only be requested for pending or overdue fines');
            }
            $new_status = 'extension_requested';
            $message = 'Extension request submitted successfully';
            break;

        case 'dispute':
            if ($current_status !== 'pending') {
                throw new Exception('Dispute can only be filed for pending fines');
            }
            $new_status = 'disputed';
            $message = 'Dispute submitted successfully';
            break;

        default:
            throw new Exception('Invalid request type');
    }

    // Update fine status and add request details
    $update_query = "UPDATE fines SET 
                    status = ?, 
                    request_reason = ?,
                    request_date = NOW(),
                    updated_at = NOW() 
                    WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param('ssi', $new_status, $reason, $fine_id);
    
    if (!$update_stmt->execute()) {
        throw new Exception('Failed to submit request');
    }

    mysqli_commit($conn);
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => $message]);

} catch (Exception $e) {
    mysqli_rollback($conn);
    
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$check_stmt->close();
$update_stmt->close(); 