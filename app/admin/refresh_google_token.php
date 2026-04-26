<?php
/**
 * Google API Token Refresh Utility
 * 
 * This script helps to generate a new OAuth token for Google API.
 * Run this script in the browser when the Google API authentication fails.
 */

// Set error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Required files
require_once __DIR__ . '/../../vendor/autoload.php';

// Paths
$credentialsPath = __DIR__ . '/../../credentials.json';
$tokenPath = __DIR__ . '/../../app/data/token.json';

// Create data directory if it doesn't exist
$tokenDir = dirname($tokenPath);
if (!is_dir($tokenDir)) {
    mkdir($tokenDir, 0777, true);
}

// Check if credentials file exists
if (!file_exists($credentialsPath)) {
    die("Google API credentials file not found at: $credentialsPath");
}

// Function to get authorization URL
function getAuthUrl($client) {
    // Set access type and approval prompt
    $client->setAccessType('offline');
    $client->setApprovalPrompt('force'); // Force to get refresh token
    
    // Generate auth URL
    $authUrl = $client->createAuthUrl();
    return $authUrl;
}

// Function to save token
function saveToken($tokenPath, $accessToken) {
    if (!file_put_contents($tokenPath, json_encode($accessToken))) {
        echo "Failed to save token to file. Check file permissions.";
        return false;
    }
    return true;
}

// Initialize the client
$client = new Google_Client();
$client->setApplicationName('Flexwell Meeting Scheduler');
$client->setScopes(Google_Service_Calendar::CALENDAR);
$client->setAuthConfig($credentialsPath);
$client->setRedirectUri('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['PHP_SELF']);

// Process authorization code if available
if (isset($_GET['code'])) {
    try {
        // Exchange authorization code for an access token
        $accessToken = $client->fetchAccessTokenWithAuthCode($_GET['code']);
        $client->setAccessToken($accessToken);
        
        // Check for errors
        if (array_key_exists('error', $accessToken)) {
            echo "<div style='color:red'>Error: " . $accessToken['error'] . "</div>";
            echo "<p>Please <a href='" . $_SERVER['PHP_SELF'] . "'>try again</a>.</p>";
        } else {
            // Save the token
            if (saveToken($tokenPath, $accessToken)) {
                // Also save in session for immediate use
                $_SESSION['google_token'] = $accessToken;
                
                echo "<div style='color:green'>Success! Token has been generated and saved.</div>";
                echo "<p>You can now close this window and try your application again.</p>";
                echo "<p>Token saved to: " . $tokenPath . "</p>";
                
                // Check if refresh token is included
                if (!isset($accessToken['refresh_token'])) {
                    echo "<div style='color:orange'>Warning: No refresh token was obtained. Your token will expire after one hour.</div>";
                    echo "<p>To get a refresh token, you may need to revoke access and try again:</p>";
                    echo "<p><a href='https://myaccount.google.com/permissions' target='_blank'>Go to Google Account Permissions</a></p>";
                }
            }
        }
    } catch (Exception $e) {
        echo "<div style='color:red'>Error: " . $e->getMessage() . "</div>";
        echo "<p>Please <a href='" . $_SERVER['PHP_SELF'] . "'>try again</a>.</p>";
    }
} else {
    // Display authorization URL
    $authUrl = getAuthUrl($client);
    echo "<h1>Google API Authorization</h1>";
    echo "<p>To use Google Meet integration, you need to authorize this application to access your Google Calendar.</p>";
    echo "<p>Click the link below to start the authorization process:</p>";
    echo "<p><a href='" . $authUrl . "'>Authorize Google API Access</a></p>";
    
    // Check and display token status
    if (file_exists($tokenPath)) {
        $tokenData = json_decode(file_get_contents($tokenPath), true);
        $expiresAt = isset($tokenData['expires_in']) ? date('Y-m-d H:i:s', time() + $tokenData['expires_in']) : 'Unknown';
        $hasRefreshToken = isset($tokenData['refresh_token']) ? 'Yes' : 'No';
        
        echo "<h2>Current Token Status</h2>";
        echo "<p>Token file exists at: " . $tokenPath . "</p>";
        echo "<p>Has refresh token: " . $hasRefreshToken . "</p>";
        echo "<p>Expires at: " . $expiresAt . "</p>";
        echo "<p><a href='" . $_SERVER['PHP_SELF'] . "?reset=1'>Reset Token</a></p>";
    } else {
        echo "<p>No token file exists. Authorization is required.</p>";
    }
    
    // Reset token if requested
    if (isset($_GET['reset'])) {
        if (file_exists($tokenPath)) {
            unlink($tokenPath);
        }
        unset($_SESSION['google_token']);
        echo "<div style='color:blue'>Token has been reset. Please <a href='" . $_SERVER['PHP_SELF'] . "'>refresh this page</a> to continue.</div>";
    }
}
?> 