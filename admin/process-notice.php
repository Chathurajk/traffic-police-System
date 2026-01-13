<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    
    // Sanitize inputs
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $content = mysqli_real_escape_string($conn, trim($_POST['content']));
    $category = mysqli_real_escape_string($conn, trim($_POST['category']));
    
    // Validate inputs
    if (empty($title) || empty($content) || empty($category)) {
        $_SESSION['error'] = "All fields are required.";
        header('Location: manage-notice.php');
        exit();
    }
    
    // Check if category is valid
    $valid_categories = ['regulation', 'penalty', 'announcement'];
    if (!in_array($category, $valid_categories)) {
        $_SESSION['error'] = "Invalid category selected.";
        header('Location: manage-notice.php');
        exit();
    }
    
    // Add new notice
    if ($action === 'add') {
        $query = "INSERT INTO notices (title, content, category) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sss", $title, $content, $category);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Notice added successfully.";
        } else {
            $_SESSION['error'] = "Error adding notice: " . $stmt->error;
        }
        
        $stmt->close();
    }
    
    // Edit existing notice
    elseif ($action === 'edit') {
        $notice_id = isset($_POST['notice_id']) ? intval($_POST['notice_id']) : 0;
        
        if ($notice_id <= 0) {
            $_SESSION['error'] = "Invalid notice ID.";
            header('Location: manage-notice.php');
            exit();
        }
        
        $query = "UPDATE notices SET title = ?, content = ?, category = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssi", $title, $content, $category, $notice_id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Notice updated successfully.";
        } else {
            $_SESSION['error'] = "Error updating notice: " . $stmt->error;
        }
        
        $stmt->close();
    }
    
    // Delete notice
    elseif ($action === 'delete') {
        $notice_id = isset($_POST['notice_id']) ? intval($_POST['notice_id']) : 0;
        
        if ($notice_id <= 0) {
            $_SESSION['error'] = "Invalid notice ID.";
            header('Location: manage-notice.php');
            exit();
        }
        
        $query = "DELETE FROM notices WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $notice_id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Notice deleted successfully.";
        } else {
            $_SESSION['error'] = "Error deleting notice: " . $stmt->error;
        }
        
        $stmt->close();
    }
    
    // Invalid action
    else {
        $_SESSION['error'] = "Invalid action.";
    }
    
    header('Location: manage-notice.php');
    exit();
} else {
    // If not a POST request, redirect to the notices page
    header('Location: manage-notice.php');
    exit();
}
?>