<?php
require_once 'includes/auth.php';
include_once 'header.php';
?>

<section class="home" id="home">
    <div class="home-text">
        <h1>Pay your fine</h1>
        <?php if (!isLoggedIn()): ?>
        <div class="auth-buttons">
            <a href="login.php" class="btn-login">Login to Your Account</a>
            <p class="register-text">Don't have an account? <a href="register.php">Register here</a></p>
        </div>
        <?php else: ?>
        <div class="auth-buttons">
            <a href="<?php echo $_SESSION['role']; ?>/dashboard.php" class="btn-login">Go to Dashboard</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php
include_once 'footer.php';
?>
