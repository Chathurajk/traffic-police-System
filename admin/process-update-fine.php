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

// Check if required data is present
if (!isset($_POST['fine_id']) || !isset($_POST['action'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit();
}

$fine_id = mysqli_real_escape_string($conn, $_POST['fine_id']);
$action = mysqli_real_escape_string($conn, $_POST['action']);

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Check if fine exists
    $check_query = "SELECT status FROM fines WHERE id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param('i', $fine_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('Fine not found');
    }

    $current_status = $result->fetch_assoc()['status'];
    $new_status = '';
    $message = '';

    // Determine new status based on action
    switch ($action) {
        case 'approve_extension':
            if ($current_status !== 'extension_requested') {
                throw new Exception('Invalid action for current status');
            }
            $new_status = 'pending';
            $message = 'Extension approved successfully';
            break;

        case 'reject_extension':
            if ($current_status !== 'extension_requested') {
                throw new Exception('Invalid action for current status');
            }
            $new_status = 'overdue';
            $message = 'Extension rejected';
            break;

        case 'approve_dispute':
            if ($current_status !== 'disputed') {
                throw new Exception('Invalid action for current status');
            }
            $new_status = 'resolved';
            $message = 'Dispute approved successfully';
            break;

        case 'reject_dispute':
            if ($current_status !== 'disputed') {
                throw new Exception('Invalid action for current status');
            }
            $new_status = 'pending';
            $message = 'Dispute rejected';
            break;

        default:
            throw new Exception('Invalid action');
    }

    // Update fine status
    $update_query = "UPDATE fines SET status = ?, updated_at = NOW() WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param('si', $new_status, $fine_id);
    
    if (!$update_stmt->execute()) {
        throw new Exception('Failed to update fine status');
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