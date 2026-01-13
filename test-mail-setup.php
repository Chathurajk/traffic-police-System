<?php
// Display PHP version and loaded extensions
echo "<h2>PHP Environment</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";

// Check for autoloader
echo "<h2>Composer Status</h2>";
$autoloadPath = __DIR__ . '/vendor/autoload.php';
if (file_exists($autoloadPath)) {
    echo "<p style='color: green;'>✓ Composer autoload file found at: " . $autoloadPath . "</p>";
    require_once $autoloadPath;
    
    // Check if PHPMailer classes exist
    if (class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
        echo "<p style='color: green;'>✓ PHPMailer class found</p>";
    } else {
        echo "<p style='color: red;'>✗ PHPMailer class not found. Please check composer installation</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Composer autoload file not found. Please run:</p>";
    echo "<pre>composer install</pre>";
}

// Check mail configuration
echo "<h2>Mail Configuration</h2>";
$mailConfigPath = __DIR__ . '/config/mail.php';
if (file_exists($mailConfigPath)) {
    echo "<p style='color: green;'>✓ Mail configuration file found</p>";
    require_once $mailConfigPath;
    
    // Check SMTP settings
    if (defined('SMTP_HOST') && defined('SMTP_USERNAME') && defined('SMTP_PASSWORD')) {
        echo "<p style='color: green;'>✓ SMTP settings defined</p>";
        echo "<p>SMTP Host: " . SMTP_HOST . "</p>";
        echo "<p>SMTP Username: " . SMTP_USERNAME . "</p>";
        echo "<p>SMTP Password: " . str_repeat('*', strlen(SMTP_PASSWORD)) . "</p>";
    } else {
        echo "<p style='color: red;'>✗ SMTP settings incomplete</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Mail configuration file not found</p>";
}

// Check for the logs directory and create it if needed
echo "<h2>Log Directory</h2>";
$logsDir = __DIR__ . '/logs';
if (!is_dir($logsDir)) {
    if (mkdir($logsDir, 0755, true)) {
        echo "<p style='color: green;'>✓ Logs directory created at: " . $logsDir . "</p>";
    } else {
        echo "<p style='color: red;'>✗ Failed to create logs directory</p>";
    }
} else {
    echo "<p style='color: green;'>✓ Logs directory exists</p>";
    
    // Check if the directory is writable
    if (is_writable($logsDir)) {
        echo "<p style='color: green;'>✓ Logs directory is writable</p>";
    } else {
        echo "<p style='color: red;'>✗ Logs directory is not writable</p>";
    }
}

echo "<h2>Next Steps</h2>";
echo "<p>If any checks failed above, please address them first.</p>";
echo "<p>If all checks passed, try sending an email again from the application.</p>";
echo "<p>If errors persist, check the error logs at: " . $logsDir . "/mail_errors.log</p>";
?> 