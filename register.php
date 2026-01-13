<?php
require_once 'config/database.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $license_number = trim($_POST['license_number']);
    $role = 'user'; // Default role is user

    // Validation
    $errors = [];
    if (empty($username)) $errors[] = "Username is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($password)) $errors[] = "Password is required";
    if (empty($license_number)) $errors[] = "License number is required";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match";

    // Validate license number format (assuming format like B1234567)
    if (!preg_match("/^[A-Z][0-9]{7}$/", $license_number)) {
        $errors[] = "Invalid license number format. Should be like B1234567";
    }

    if (empty($errors)) {
        // Check if username, email or license number already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ? OR license_number = ?");
        $stmt->bind_param("sss", $username, $email, $license_number);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $errors[] = "Username, email or license number already exists";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, license_number) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $username, $email, $hashed_password, $role, $license_number);
            
            if ($stmt->execute()) {
                $_SESSION['success_msg'] = "Registration successful! Please login.";
                header("Location: login.php");
                exit();
            } else {
                $errors[] = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<?php include_once 'header.php'; ?>

<div class="auth-container">
    <div class="auth-form">
        <h2>Register</h2>
        
        <?php if (!empty($errors)): ?>
            <div class="error-messages">
                <?php foreach ($errors as $error): ?>
                    <p class="error"><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="license_number">License Number</label>
                <input type="text" id="license_number" name="license_number" 
                       value="<?php echo isset($_POST['license_number']) ? htmlspecialchars($_POST['license_number']) : ''; ?>" 
                       pattern="[A-Z][0-9]{7}" 
                       title="License number should start with a capital letter followed by 7 digits (e.g., B1234567)"
                       placeholder="e.g., B1234567"
                       required>
                <small class="form-text">Format: One capital letter followed by 7 digits (e.g., B1234567)</small>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn-primary">Register</button>
        </form>

        <p class="auth-link">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>

<style>
.form-text {
    font-size: 0.85rem;
    color: #666;
    margin-top: 0.25rem;
    display: block;
}

.form-group input[type="text"]:invalid,
.form-group input[type="email"]:invalid {
    border-color: #dc3545;
}

.form-group input[type="text"]:valid,
.form-group input[type="email"]:valid {
    border-color: #28a745;
}

.error-messages {
    background: rgba(220, 53, 69, 0.1);
    border-left: 4px solid #dc3545;
    padding: 1rem;
    margin-bottom: 1.5rem;
    border-radius: 4px;
}

.error {
    color: #dc3545;
    margin: 0;
    font-size: 0.9rem;
}

.error + .error {
    margin-top: 0.5rem;
}
</style>

<?php include_once 'footer.php'; ?> 