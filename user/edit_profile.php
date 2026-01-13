<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['username']);
    $email = trim($_POST['email']);
    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format";
    } else {
        // Start transaction
        $conn->begin_transaction();
        try {
            // Update basic information
            $update_query = "UPDATE users SET 
                           email = ? 
                           WHERE id = ?";
            
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("si", $email, $user_id);
            $stmt->execute();

            // Handle password change if requested
            if (!empty($current_password) && !empty($new_password)) {
                // Verify current password
                $verify_query = "SELECT password FROM users WHERE id = ?";
                $stmt = $conn->prepare($verify_query);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();

                if (password_verify($current_password, $user['password'])) {
                    if ($new_password === $confirm_password) {
                        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                        $password_query = "UPDATE users SET password = ? WHERE id = ?";
                        $stmt = $conn->prepare($password_query);
                        $stmt->bind_param("si", $hashed_password, $user_id);
                        $stmt->execute();
                    } else {
                        throw new Exception("New passwords do not match");
                    }
                } else {
                    throw new Exception("Current password is incorrect");
                }
            }

            $conn->commit();
            $success_message = "Profile updated successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            $error_message = $e->getMessage();
        }
    }
}

// Get current user data
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

include_once '../header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Fines Lanka</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary-color: #0a1e3c;
            --secondary-color: #1a3b6d;
            --accent-color: #2d5ba9;
            --text-light: #ffffff;
            --success-color: #00c853;
            --warning-color: #ffd600;
            --danger-color: #d50000;
            --border-radius: 15px;
            --card-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            --gradient-light: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
        }

        .edit-profile-container {
            padding: 2rem;
            margin-top: 60px;
            min-height: 100vh;
            background: var(--primary-color);
            color: var(--text-light);
        }

        .page-header {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            animation: fadeIn 0.8s ease-out;
        }

        .page-header h2 {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.8rem;
        }

        .page-header h2 i {
            color: var(--accent-color);
        }

        .edit-form {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 2rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            animation: slideIn 0.5s ease-out;
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .form-section h3 {
            color: var(--accent-color);
            margin: 0 0 1rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-light);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 2px rgba(45, 91, 169, 0.2);
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: var(--accent-color);
            color: var(--text-light);
        }

        .btn-primary:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-light);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            animation: fadeIn 0.5s ease-out;
        }

        .alert-success {
            background: rgba(0, 200, 83, 0.1);
            border: 1px solid rgba(0, 200, 83, 0.2);
            color: var(--success-color);
        }

        .alert-error {
            background: rgba(213, 0, 0, 0.1);
            border: 1px solid rgba(213, 0, 0, 0.2);
            color: var(--danger-color);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .edit-profile-container {
                padding: 1rem;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="edit-profile-container">
        <div class="page-header">
            <h2><i class='bx bxs-edit'></i> Edit Profile</h2>
            <p>Update your personal information</p>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <i class='bx bxs-check-circle'></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error">
                <i class='bx bxs-error-circle'></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form class="edit-form" method="POST" action="">
            <div class="form-section">
                <h3><i class='bx bxs-user-detail'></i> Personal Information</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Username</label>
                        <input type="text" id="name" name="name" class="form-control" 
                               value="<?php echo htmlspecialchars($user['username']); ?>" readonly 
                               style="background: rgba(255, 255, 255, 0.03); cursor: not-allowed; opacity: 0.7;">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3><i class='bx bxs-lock-alt'></i> Change Password</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control">
                    </div>
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">
                    <i class='bx bxs-save'></i> Save Changes
                </button>
                <a href="profile.php" class="btn btn-secondary">
                    <i class='bx bx-arrow-back'></i> Back to Profile
                </a>
            </div>
        </form>
    </div>

    <?php include_once '../footer.php'; ?>
</body>
</html> 