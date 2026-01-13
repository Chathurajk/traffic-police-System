<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Get the POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['officer_id']) || !isset($data['action'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$officer_id = $data['officer_id'];
$action = $data['action'];

// Validate officer exists and is not the current user
$check_query = "SELECT id FROM users WHERE id = ? AND role = 'officer' AND id != ?";
$stmt = $conn->prepare($check_query);
$stmt->bind_param('ii', $officer_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid officer']);
    exit();
}

$response = ['success' => false, 'message' => ''];

switch ($action) {
    case 'activate':
        $update_query = "UPDATE users SET status = 'active' WHERE id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param('i', $officer_id);
        
        if ($stmt->execute()) {
            $response = [
                'success' => true,
                'message' => 'Officer account has been activated successfully'
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Failed to activate officer account'
            ];
        }
        break;

    case 'deactivate':
        $update_query = "UPDATE users SET status = 'inactive' WHERE id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param('i', $officer_id);
        
        if ($stmt->execute()) {
            $response = [
                'success' => true,
                'message' => 'Officer account has been deactivated successfully'
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Failed to deactivate officer account'
            ];
        }
        break;

    case 'delete':
        // Start transaction
        $conn->begin_transaction();

        try {
            // Delete related records first (if any)
            // Add any necessary cleanup queries here
            
            // Delete the officer
            $delete_query = "DELETE FROM users WHERE id = ?";
            $stmt = $conn->prepare($delete_query);
            $stmt->bind_param('i', $officer_id);
            
            if ($stmt->execute()) {
                $conn->commit();
                $response = [
                    'success' => true,
                    'message' => 'Officer has been deleted successfully'
                ];
            } else {
                throw new Exception('Failed to delete officer');
            }
        } catch (Exception $e) {
            $conn->rollback();
            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
        break;

    default:
        $response = [
            'success' => false,
            'message' => 'Invalid action'
        ];
        break;
}

header('Content-Type: application/json');
echo json_encode($response); 