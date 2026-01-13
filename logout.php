<?php
// session_start();

// // Store the current directory level
// $current_dir = dirname($_SERVER['PHP_SELF']);
// $login_path = $current_dir === '/' ? 'login.php' : '../login.php';

// // Unset all session variables
// $_SESSION = array();

// // Destroy the session cookie
// if (isset($_COOKIE[session_name()])) {
//     setcookie(session_name(), '', time() - 3600, '/');
// }

// // Destroy the session
// session_destroy();

// // Clear any other cookies if needed
// setcookie('remember_me', '', time() - 3600, '/');

// // Redirect to login page with a fresh state
// header("Location: $login_path");
// exit();
?> 
<?php
session_start();

// Define the correct login path
$login_path = '/new_Finelanka/login.php';

// Unset all session variables
$_SESSION = array();

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Clear any other cookies if needed
setcookie('remember_me', '', time() - 3600, '/');

// Redirect to login page with a fresh state
header("Location: $login_path");
exit();
?> 