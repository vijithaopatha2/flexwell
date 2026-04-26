<?php
// SMTP mail test script with configuration

// Set error reporting to show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>SMTP Mail Test with Configuration</h1>";

// Check if PHPMailer is installed
if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    die("<p style='color: red;'>PHPMailer not installed. Please run 'composer require phpmailer/phpmailer'</p>");
}

require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load configuration
$config_file = __DIR__ . '/app/config/email_config.php';
if (file_exists($config_file)) {
    $config = require $config_file;
    echo "<p style='color: green;'>Configuration loaded from: $config_file</p>";
    
    // Display configuration (without password)
    echo "<h2>Current Configuration</h2>";
    echo "<pre>";
    $display_config = $config;
    if (isset($display_config['smtp']['password'])) {
        $display_config['smtp']['password'] = '********';
    }
    print_r($display_config);
    echo "</pre>";
} else {
    echo "<p style='color: red;'>Configuration file not found at: $config_file</p>";
    $config = [
        'smtp' => [
            'host' => 'smtp.gmail.com',
            'port' => 587,
            'secure' => 'tls',
            'auth' => true,
            'username' => 'flexwell720@gmail.com',
            'password' => 'gxgr ywjd cmdh pscy',
            'timeout' => 30,
        ],
        'from_email' => 'flexwell720@gmail.com',
        'from_name' => 'Flexwell',
        'save_to_file' => true,
        'email_dir' => __DIR__ . '/app/data/emails',
    ];
}

// Get recipient email from form or use default
$to = isset($_POST['email']) ? $_POST['email'] : '';

// Show form if no email provided
if (empty($to) && empty($_POST)) {
    echo "<form method='post'>
        <p>Enter your email address to test:</p>
        <input type='email' name='email' required>
        <button type='submit'>Send Test Email</button>
    </form>";
    
    echo "<h2>Gmail SMTP Setup Instructions</h2>";
    echo "<ol>
        <li>Make sure you have a Gmail account</li>
        <li>Enable 2-Step Verification on your Google account (required for App Passwords)</li>
        <li>Generate an App Password:
            <ul>
                <li>Go to your <a href='https://myaccount.google.com/security' target='_blank'>Google Account Security settings</a></li>
                <li>Scroll down to 'App passwords' (requires 2-Step Verification to be enabled)</li>
                <li>Select 'Mail' and 'Other (Custom name)' - name it 'Flexwell'</li>
                <li>Copy the 16-character password (with spaces)</li>
                <li>Update the password in app/config/email_config.php</li>
            </ul>
        </li>
    </ol>";
    
    exit;
}

// If form submitted, try to send email
if (!empty($to)) {
    echo "<h2>Attempting to send test email to $to</h2>";
    
    // Try PHPMailer with SMTP
    try {
        $mail = new PHPMailer(true);
        
        // Enable debug output
        $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Detailed debug output
        
        // Use SMTP
        $mail->isSMTP();
        $mail->Host = $config['smtp']['host'];
        $mail->SMTPAuth = $config['smtp']['auth'];
        $mail->Username = $config['smtp']['username'];
        $mail->Password = $config['smtp']['password'];
        $mail->SMTPSecure = $config['smtp']['secure'];
        $mail->Port = $config['smtp']['port'];
        $mail->Timeout = $config['smtp']['timeout'];
        
        // Recipients
        $mail->setFrom($config['from_email'], $config['from_name']);
        $mail->addAddress($to);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Flexwell SMTP Test Email';
        $mail->Body = '<h1>SMTP Test Email</h1><p>This is a test email from Flexwell sent via SMTP at ' . date('Y-m-d H:i:s') . '</p>';
        $mail->AltBody = 'This is a test email from Flexwell sent via SMTP at ' . date('Y-m-d H:i:s');
        
        // Send the email
        $mail->send();
        echo "<p style='color: green;'>Email sent successfully using SMTP!</p>";
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>Failed to send email using SMTP: " . $mail->ErrorInfo . "</p>";
        
        // Save to file as last resort
        if ($config['save_to_file'] ?? true) {
            $dir = $config['email_dir'] ?? (__DIR__ . '/app/data/emails');
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
            
            $content = "To: $to\nSubject: SMTP Test Email\nDate: " . date('Y-m-d H:i:s') . "\n\nThis is a test email from Flexwell sent via SMTP at " . date('Y-m-d H:i:s');
            $filename = $dir . '/' . md5($to . time()) . '.html';
            
            if (file_put_contents($filename, $content)) {
                echo "<p style='color: blue;'>Email saved to file: $filename</p>";
            } else {
                echo "<p style='color: red;'>Failed to save email to file.</p>";
            }
        }
    }
    
    echo "<p><a href='mail_test.php'>Back to form</a></p>";
}

// Provide recommendations
echo "<h2>Troubleshooting Tips</h2>";
echo "<ol>";
echo "<li>Make sure you've enabled 2-Step Verification on your Google account</li>";
echo "<li>Use an App Password, not your regular Gmail password</li>";
echo "<li>Check if your ISP or network blocks outgoing connections to port 587</li>";
echo "<li>Try using a different email service if Gmail doesn't work</li>";
echo "</ol>";

// Show where credentials are saved
echo "<h2>Credentials Backup</h2>";
echo "<p>User credentials are saved to: " . ($config['credentials_dir'] ?? __DIR__ . "/app/data/credentials") . "</p>";
echo "<p>Emails are saved to: " . ($config['email_dir'] ?? __DIR__ . "/app/data/emails") . "</p>";
?> 