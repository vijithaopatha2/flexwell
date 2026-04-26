<?php
// Test script for PHP mail() function

// Set error reporting to show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>PHP Mail Test</h1>";

// Check mail configuration
echo "<h2>Mail Configuration</h2>";
echo "<p>SMTP Server: " . ini_get('SMTP') . "</p>";
echo "<p>SMTP Port: " . ini_get('smtp_port') . "</p>";
echo "<p>Sendmail Path: " . ini_get('sendmail_path') . "</p>";

// Test sending a simple email
$to = "test@example.com"; // Replace with your email
$subject = "Test Email from PHP";
$message = "This is a test email sent from PHP on " . date('Y-m-d H:i:s');
$headers = "From: webmaster@example.com" . "\r\n" .
           "Reply-To: webmaster@example.com" . "\r\n" .
           "X-Mailer: PHP/" . phpversion();

echo "<h2>Attempting to send test email to $to</h2>";

// Try to send the email
$result = mail($to, $subject, $message, $headers);

if ($result) {
    echo "<p style='color: green;'>Email sent successfully!</p>";
} else {
    echo "<p style='color: red;'>Failed to send email.</p>";
    
    // Check for errors
    $error = error_get_last();
    if ($error && strpos($error['message'], 'mail') !== false) {
        echo "<p>Error: " . $error['message'] . "</p>";
    }
}

// Alternative method using error_log
echo "<h2>Testing error_log email</h2>";
$error_log_result = error_log("Test message", 1, $to);

if ($error_log_result) {
    echo "<p style='color: green;'>error_log email sent successfully!</p>";
} else {
    echo "<p style='color: red;'>Failed to send error_log email.</p>";
}

// Check if mail function exists
echo "<h2>Mail Function Check</h2>";
if (function_exists('mail')) {
    echo "<p style='color: green;'>mail() function exists</p>";
} else {
    echo "<p style='color: red;'>mail() function does not exist!</p>";
}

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

// Check for common mail issues
echo "<h2>Common Issues Check</h2>";
$issues = [];

if (empty(ini_get('SMTP'))) {
    $issues[] = "SMTP server is not configured";
}

if (ini_get('smtp_port') == 0) {
    $issues[] = "SMTP port is not configured";
}

if (empty($sendmail_path)) {
    $issues[] = "Sendmail path is not configured";
}

if (count($issues) > 0) {
    echo "<ul style='color: red;'>";
    foreach ($issues as $issue) {
        echo "<li>$issue</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: green;'>No common configuration issues detected</p>";
}

// Provide recommendations
echo "<h2>Recommendations</h2>";
echo "<ol>";
echo "<li>Check your server's mail logs for more detailed error messages</li>";
echo "<li>Ensure your server is properly configured to send emails</li>";
echo "<li>Consider using a third-party email library like PHPMailer or SwiftMailer</li>";
echo "<li>Or use an email service like SendGrid, Mailgun, or Amazon SES</li>";
echo "</ol>";
?> 