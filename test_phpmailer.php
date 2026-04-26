<?php
// Test script for PHPMailer

// Set error reporting to show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>PHPMailer Test</h1>";

// Check if Composer's autoloader exists
if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    die("<p style='color: red;'>Composer autoloader not found. Please run 'composer require phpmailer/phpmailer'</p>");
}

// Include Composer's autoloader
require __DIR__ . '/vendor/autoload.php';

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Create a new PHPMailer instance
$mail = new PHPMailer(true);

// Set debug level (0 = no output, 1 = errors and messages, 2 = messages only)
$mail->SMTPDebug = SMTP::DEBUG_SERVER;

// Capture debug output
ob_start();

try {
    // Server settings
    $mail->isSMTP();                                      // Send using SMTP
    $mail->Host       = 'localhost';                      // Set the SMTP server to send through
    $mail->SMTPAuth   = false;                            // Disable SMTP authentication for localhost
    $mail->Port       = 25;                               // TCP port to connect to

    // Recipients
    $mail->setFrom('from@example.com', 'Test Sender');
    $mail->addAddress('test@example.com');                // Add a recipient
    $mail->addReplyTo('reply@example.com', 'Test Reply');

    // Content
    $mail->isHTML(true);                                  // Set email format to HTML
    $mail->Subject = 'PHPMailer Test Email';
    $mail->Body    = 'This is a test email sent using <b>PHPMailer</b> on ' . date('Y-m-d H:i:s');
    $mail->AltBody = 'This is a test email sent using PHPMailer on ' . date('Y-m-d H:i:s');

    // Send the email
    $mail->send();
    $debug = ob_get_clean();
    echo "<p style='color: green;'>Email sent successfully!</p>";
    echo "<pre>$debug</pre>";
} catch (Exception $e) {
    $debug = ob_get_clean();
    echo "<p style='color: red;'>Failed to send email: " . $mail->ErrorInfo . "</p>";
    echo "<pre>$debug</pre>";
    
    // Try alternative configurations
    echo "<h2>Trying alternative configurations...</h2>";
    
    // Try with sendmail
    try {
        $mail = new PHPMailer(true);
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        ob_start();
        
        $mail->isSendmail();
        
        $mail->setFrom('from@example.com', 'Test Sender');
        $mail->addAddress('test@example.com');
        $mail->Subject = 'PHPMailer Test Email (Sendmail)';
        $mail->Body    = 'This is a test email sent using <b>PHPMailer with Sendmail</b> on ' . date('Y-m-d H:i:s');
        
        $mail->send();
        $debug = ob_get_clean();
        echo "<p style='color: green;'>Email sent successfully using Sendmail!</p>";
        echo "<pre>$debug</pre>";
    } catch (Exception $e) {
        $debug = ob_get_clean();
        echo "<p style='color: red;'>Failed to send email using Sendmail: " . $mail->ErrorInfo . "</p>";
        echo "<pre>$debug</pre>";
        
        // Try with mail()
        try {
            $mail = new PHPMailer(true);
            $mail->SMTPDebug = SMTP::DEBUG_SERVER;
            ob_start();
            
            $mail->isMail();
            
            $mail->setFrom('from@example.com', 'Test Sender');
            $mail->addAddress('test@example.com');
            $mail->Subject = 'PHPMailer Test Email (mail())';
            $mail->Body    = 'This is a test email sent using <b>PHPMailer with mail()</b> on ' . date('Y-m-d H:i:s');
            
            $mail->send();
            $debug = ob_get_clean();
            echo "<p style='color: green;'>Email sent successfully using mail()!</p>";
            echo "<pre>$debug</pre>";
        } catch (Exception $e) {
            $debug = ob_get_clean();
            echo "<p style='color: red;'>Failed to send email using mail(): " . $mail->ErrorInfo . "</p>";
            echo "<pre>$debug</pre>";
            
            echo "<h2>All methods failed. Recommendations:</h2>";
            echo "<ol>";
            echo "<li>Check your server's mail configuration</li>";
            echo "<li>Consider using an external SMTP server like Gmail, SendGrid, or Mailgun</li>";
            echo "<li>Check your server's mail logs for more detailed error messages</li>";
            echo "</ol>";
        }
    }
}

// Display PHP mail configuration
echo "<h2>PHP Mail Configuration</h2>";
echo "<p>SMTP Server: " . ini_get('SMTP') . "</p>";
echo "<p>SMTP Port: " . ini_get('smtp_port') . "</p>";
echo "<p>Sendmail Path: " . ini_get('sendmail_path') . "</p>";

// Check if sendmail is installed (Linux/Mac)
echo "<h2>Sendmail Check</h2>";
$sendmail_path = ini_get('sendmail_path');
if (!empty($sendmail_path)) {
    echo "<p>Sendmail path: $sendmail_path</p>";
    if (file_exists($sendmail_path)) {
        echo "<p style='color: green;'>Sendmail exists at the specified path</p>";
    } else {
        echo "<p style='color: red;'>Sendmail does not exist at the specified path!</p>";
    }
} else {
    echo "<p style='color: red;'>Sendmail path is not configured!</p>";
}
?> 