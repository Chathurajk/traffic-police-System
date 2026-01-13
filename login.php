<?php
require_once 'config/database.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            // Redirect based on role
            switch($_SESSION['role']) {
                case 'admin':
                    header("Location: admin/dashboard.php");
                    break;
                case 'officer':
                    header("Location: officer/dashboard.php");
                    break;
                case 'user':
                    header("Location: user/dashboard.php");
                    break;
                default:
                    header("Location: index.php");
            }
            exit();
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "User not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FineSLanka</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <script src="script.js" defer></script>
</head>
<body>
    <!-- Header -->
    <header>
        <a href="index.php" class="logo">
            <img src="images/fine.png" alt="FineSLanka Logo">
        </a>

        <i class='bx bx-menu' id="menu-icon"></i>
        
        <ul class="navbar">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>

        <div class="header-icon">
            <div class="search-icon">
                <i class='bx bx-search' id="search-icon"></i>
            </div>
            <div class="user-icon">
                <i class='bx bxs-user-circle'></i>
            </div>
            <span>YOUR FINES</span>
        </div>

        <div class="search-box">
            <input type="search" placeholder="Search Here.....">
        </div>
    </header>

    <div class="auth-container">
        <div class="auth-form">
            <h2><i class='bx bx-lock-alt'></i> Login</h2>
            
            <?php if (isset($error)): ?>
                <div class="error-messages">
                    <div class="error">
                        <i class='bx bx-error-circle'></i>
                        <?php echo $error; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                    <i class='bx bx-user'></i>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    <i class='bx bx-key'></i>
                </div>

                <button type="submit" class="btn-primary">
                    <i class='bx bx-log-in'></i> Login
                </button>
            </form>

            <div class="auth-link">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html> 