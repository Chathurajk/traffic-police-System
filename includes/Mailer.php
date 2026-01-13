<?php
// Import PHPMailer classes at the top level
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check if vendor/autoload.php exists before requiring it
$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
    $phpmailerAvailable = true;
} else {
    $phpmailerAvailable = false;
    error_log("PHPMailer autoload file not found at: $autoloadPath");
}

// Make sure config/mail.php exists
$mailConfigPath = __DIR__ . '/../config/mail.php';
if (file_exists($mailConfigPath)) {
    require_once $mailConfigPath;
} else {
    error_log("Mail configuration file not found at: $mailConfigPath");
}

class Mailer {
    private static function getMailer() {
        global $phpmailerAvailable;
        
        // If PHPMailer is not available, return null
        if (!$phpmailerAvailable) {
            error_log("PHPMailer not available. Please run 'composer install'");
            return null;
        }
        
        // Check if SMTP configuration constants are defined
        if (!defined('SMTP_HOST') || !defined('SMTP_USERNAME') || !defined('SMTP_PASSWORD')) {
            error_log("SMTP configuration missing. Check config/mail.php file.");
            return null;
        }
        
        try {
            $mail = new PHPMailer(true);
            
            // Server settings
            $mail->SMTPDebug = 0;                      // Enable verbose debug output (0 = off, 2 = client/server messages)
            $mail->isSMTP();                                     
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USERNAME;
            $mail->Password   = SMTP_PASSWORD;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = SMTP_PORT;
            
            // Default sender
            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            
            return $mail;
        } catch (Exception $e) {
            error_log("Error initializing mailer: " . $e->getMessage());
            return null;
        }
    }
    
    public static function sendFineNotification($to, $toName, $from, $fromName, $fine) {
        global $phpmailerAvailable;
        
        if (empty($to) || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            error_log("Invalid recipient email: $to");
            return false;
        }

        if (empty($from) || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
            error_log("Invalid sender email: $from");
            return false;
        }
        
        // If PHPMailer is not available, use the fallback mail function
        if (!$phpmailerAvailable) {
            error_log("PHPMailer not available, using fallback method");
            return self::sendFineNotificationFallback($to, $toName, $from, $fromName, $fine);
        }
        
        try {
            $mail = self::getMailer();
            if (!$mail) {
                error_log("Failed to initialize PHPMailer");
                return false;
            }
            
            // Set sender if different from default
            if ($from !== SMTP_FROM_EMAIL) {
                $mail->setFrom($from, $fromName);
            }
            
            $mail->addAddress($to, $toName);
            $mail->addReplyTo($from, $fromName);
            
            // Email content
            $mail->isHTML(true);
            $mail->Subject = "Traffic Fine Notice - " . $fine['vehicle_no'];
            
            // HTML body
            $body = "
            <html>
            <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
                <h2>Traffic Fine Notice</h2>
                <p>Dear {$toName},</p>
                <p>This email is to notify you about a traffic fine issued for your vehicle.</p>
                
                <div style='background: #f5f5f5; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                    <h3 style='margin-top: 0;'>Fine Details:</h3>
                    <p><strong>Vehicle Number:</strong> {$fine['vehicle_no']}</p>
                    <p><strong>Violation:</strong> {$fine['violation']}</p>
                    <p><strong>Amount:</strong> Rs. " . number_format($fine['amount'], 2) . "</p>
                    <p><strong>Due Date:</strong> " . date('F j, Y', strtotime($fine['due_date'])) . "</p>
                    <p><strong>Issuing Officer:</strong> {$fromName}</p>
                </div>
                
                <p><strong>Please ensure to pay the fine before the due date to avoid additional penalties.</strong></p>
                
                <p>Best regards,<br>Traffic Police Department</p>
            </body>
            </html>";
            
            // Plain text body (as fallback)
            $textBody = strip_tags(str_replace(['<br>', '</p>'], "\n", $body));
            
            $mail->Body = $body;
            $mail->AltBody = $textBody;
            
            // Send email
            if ($mail->send()) {
                error_log("Email successfully sent to $to");
                return true;
            } else {
                error_log("PHPMailer send() returned false");
                return false;
            }
            
        } catch (Exception $e) {
            error_log("Error sending fine notification: " . $e->getMessage());
            return false;
        }
    }
    
    // Fallback method using PHP's mail() function when PHPMailer is not available
    private static function sendFineNotificationFallback($to, $toName, $from, $fromName, $fine) {
        try {
            // Create HTML message
            $message = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                <div style='background: #0a1e3c; color: white; padding: 20px; text-align: center;'>
                    <h2 style='margin: 0;'>Traffic Violation Notice</h2>
                </div>
                
                <div style='padding: 20px; background: #f8f9fa;'>
                    <p style='font-size: 16px; color: #333;'>Dear {$toName},</p>
                    
                    <p style='font-size: 16px; color: #333;'>This email is to notify you about a traffic violation fine that has been issued:</p>
                    
                    <div style='background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border: 1px solid #dee2e6;'>
                        <p style='font-size: 16px; color: #333; margin: 10px 0;'><strong>Vehicle Number:</strong> {$fine['vehicle_no']}</p>
                        <p style='font-size: 16px; color: #333; margin: 10px 0;'><strong>Violation:</strong> {$fine['violation']}</p>
                        <p style='font-size: 16px; color: #333; margin: 10px 0;'><strong>Fine Amount:</strong> Rs. " . number_format($fine['amount'], 2) . "</p>
                        <p style='font-size: 16px; color: #333; margin: 10px 0;'><strong>Due Date:</strong> " . date('F j, Y', strtotime($fine['due_date'])) . "</p>
                        <p style='font-size: 16px; color: #333; margin: 10px 0;'><strong>Issuing Officer:</strong> {$fromName}</p>
                    </div>
                    
                    <div style='background: #fff5f5; padding: 15px; border-radius: 8px; border-left: 4px solid #dc3545; margin: 20px 0;'>
                        <p style='color: #dc3545; font-size: 16px; font-weight: 600; margin: 0;'>
                            <strong>Important:</strong> Please ensure to pay the fine before the due date to avoid additional penalties.
                        </p>
                    </div>
                    
                    <p style='font-size: 16px; color: #333;'>You can pay the fine through our online portal or visit the nearest traffic police station.</p>
                    
                    <div style='margin-top: 30px; font-size: 16px; color: #333;'>
                        <p>Best regards,<br>
                        Traffic Police Department</p>
                    </div>
                </div>
                
                <div style='background: #f1f3f5; padding: 15px; font-size: 12px; color: #666; text-align: center;'>
                    <p style='margin: 0;'>This is an automated message. Please do not reply to this email.</p>
                </div>
            </div>";

            // Prepare email headers
            $headers = array(
                'MIME-Version: 1.0',
                'Content-type: text/html; charset=UTF-8',
                'From: ' . $fromName . ' <' . $from . '>',
                'Reply-To: ' . $from,
                'X-Mailer: PHP/' . phpversion()
            );

            // Try to send the email
            $mail_sent = @mail(
                $to,
                "Traffic Violation Fine Notice - " . $fine['vehicle_no'],
                $message,
                implode("\r\n", $headers)
            );

            if (!$mail_sent) {
                error_log("PHP mail() function failed. Error: " . error_get_last()['message']);
            }

            return $mail_sent;
        } catch (Exception $e) {
            error_log("Error in fallback mail: " . $e->getMessage());
            return false;
        }
    }
} 