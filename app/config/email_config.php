<?php
/**
 * Email Configuration
 * 
 * This file contains the configuration for sending emails.
 * For security, do not commit this file with real credentials to version control.
 */

return [
    // SMTP configuration
    'smtp' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'secure' => 'tls',
        'auth' => true,
        'username' => 'flexwell720@gmail.com', // Your Gmail address
        'password' => 'gxgr ywjd cmdh pscy', // Your Gmail App Password
        'timeout' => 30, // Seconds
    ],
    
    // Email defaults
    'from_email' => 'flexwell720@gmail.com',
    'from_name' => 'Flexwell',
    
    // Fallback options
    'save_to_file' => true,
    'email_dir' => __DIR__ . '/../../app/data/emails',
    'credentials_dir' => __DIR__ . '/../../app/data/credentials',
];
?> 