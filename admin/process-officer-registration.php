<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $response = ['success' => false, 'message' => ''];
    
    try {
        // Validate required fields
        $required_fields = ['username', 'email', 'password'];
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("Username, email and password are required");
            }
        }

        // Validate email format
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        // Check if username already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $_POST['username']);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception("Username already exists");
        }

        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $_POST['email']);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception("Email already exists");
        }

        // Hash password
        $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Prepare license number (NULL if empty)
        $license_number = !empty($_POST['license_number']) ? $_POST['license_number'] : null;

        // Insert new officer
        if ($license_number) {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, license_number) VALUES (?, ?, ?, 'officer', ?)");
            $stmt->bind_param("ssss", 
                $_POST['username'],
                $_POST['email'],
                $hashed_password,
                $license_number
            );
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, license_number) VALUES (?, ?, ?, 'officer', NULL)");
            $stmt->bind_param("sss", 
                $_POST['username'],
                $_POST['email'],
                $hashed_password
            );
        }

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = "Traffic officer registered successfully";
        } else {
            throw new Exception("Error registering traffic officer");
        }

    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }

    // Send JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// If not POST request, redirect to registration page
header('Location: register-officer.php');
exit(); 