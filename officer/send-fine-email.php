<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/Mailer.php';

// Ensure all output is JSON
header('Content-Type: application/json');

// Prevent PHP from outputting errors directly
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Setup custom error log
ini_set('log_errors', 1);
ini_set('error_log', '../logs/mail_errors.log');

// Function to return JSON response and exit
function json_response($success, $message, $data = null, $status_code = 200) {
    http_response_code($status_code);
    $response = ['success' => $success, 'message' => $message];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response);
    exit();
}

// Check if user is logged in and is an officer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') {
    json_response(false, 'Unauthorized access', null, 401);
}

// Get JSON data
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    json_response(false, 'Invalid data received', null, 400);
}

// Validate required fields
$required_fields = ['id', 'violator_email', 'violator_name', 'vehicle_no', 'violation', 'amount', 'due_date', 'officer_email'];
foreach ($required_fields as $field) {
    if (!isset($data[$field]) || empty($data[$field])) {
        json_response(false, "Missing required field: $field", null, 400);
    }
}

try {
    // Log the attempt
    error_log("Attempting to send email to: " . $data['violator_email']);
    
    // Verify PHPMailer existence
    global $phpmailerAvailable;
    if (!$phpmailerAvailable) {
        error_log("PHPMailer not available. Check if composer dependencies are installed.");
        json_response(false, 'Mail system not properly installed. Please run composer install.', null, 500);
    }
    
    // Check SMTP configuration
    if (!defined('SMTP_HOST') || !defined('SMTP_USERNAME') || !defined('SMTP_PASSWORD')) {
        error_log("SMTP configuration missing or incomplete in config/mail.php");
        json_response(false, 'Mail configuration incomplete. Please check config/mail.php.', null, 500);
    }
    
    // Get officer information
    $officer_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->bind_param("i", $officer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $officer = $result->fetch_assoc();
    
    if (!$officer) {
        json_response(false, "Officer information not found", null, 404);
    }
    
    $officer_name = $officer['username'];
    
    // Prepare fine data for the mailer
    $fine_data = [
        'id' => $data['id'],
        'vehicle_no' => $data['vehicle_no'],
        'violation' => $data['violation'],
        'amount' => $data['amount'],
        'due_date' => $data['due_date']
    ];
    
    // Log data before sending
    error_log("Sending fine email with data: " . json_encode($fine_data));
    
    // Send email using Mailer class
    $mail_sent = Mailer::sendFineNotification(
        $data['violator_email'],
        $data['violator_name'],
        $data['officer_email'],
        $officer_name,
        $fine_data
    );
    
    if ($mail_sent) {
        // Update the email_status in the database
        $stmt = $conn->prepare("UPDATE fines SET email_status = 'sent' WHERE id = ?");
        $stmt->bind_param("i", $data['id']);
        $stmt->execute();
        
        error_log("Email sent successfully to: " . $data['violator_email']);
        json_response(true, 'Email sent successfully');
    } else {
        // Update the email_status to failed
        $stmt = $conn->prepare("UPDATE fines SET email_status = 'failed' WHERE id = ?");
        $stmt->bind_param("i", $data['id']);
        $stmt->execute();
        
        error_log("Failed to send email to: " . $data['violator_email']);
        json_response(false, 'Failed to send email. Check PHP error logs for details.', null, 500);
    }
} catch (Exception $e) {
    // Log the detailed error
    error_log("Exception sending email: " . $e->getMessage());
    
    // Update the email_status to failed if we have the fine ID
    if (isset($data['id'])) {
        try {
            $stmt = $conn->prepare("UPDATE fines SET email_status = 'failed' WHERE id = ?");
            $stmt->bind_param("i", $data['id']);
            $stmt->execute();
        } catch (Exception $dbEx) {
            error_log("Failed to update email status: " . $dbEx->getMessage());
        }
    }
    
    json_response(false, 'Error: ' . $e->getMessage(), null, 500);
}
?> 