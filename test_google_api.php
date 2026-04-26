<?php
require 'vendor/autoload.php';
require 'app/helpers/GoogleApiHelper.php';

// Start session to check for session tokens
session_start();

// Test the Google API integration
try {
    echo "<h1>Testing Google API Integration</h1>";
    
    // Check if credentials file exists
    $credentialsPath = __DIR__ . '/credentials.json';
    if (!file_exists($credentialsPath)) {
        echo "<p style='color: red;'>❌ Credentials file not found at: $credentialsPath</p>";
        echo "<p>Please download your OAuth credentials from Google Cloud Console and save them to this location.</p>";
    } else {
        echo "<p style='color: green;'>✅ Credentials file found</p>";
    }
    
    // Check all possible token locations
    $tokenFound = false;
    
    // Check new token location
    $tokenPath1 = __DIR__ . '/app/data/token.json';
    if (file_exists($tokenPath1)) {
        echo "<p style='color: green;'>✅ Token file found at: $tokenPath1</p>";
        $tokenFound = true;
    }
    
    // Check old token location
    $tokenPath2 = __DIR__ . '/token.json';
    if (file_exists($tokenPath2)) {
        echo "<p style='color: green;'>✅ Token file found at: $tokenPath2</p>";
        $tokenFound = true;
    }
    
    // Check session
    if (isset($_SESSION['google_token'])) {
        echo "<p style='color: green;'>✅ Token found in session</p>";
        $tokenFound = true;
    }
    
    if (!$tokenFound) {
        echo "<p style='color: red;'>❌ Token not found in any location</p>";
        echo "<p>Please complete the OAuth flow first by visiting: <a href='http://localhost/flexwell/oauth2callback.php'>OAuth Setup</a></p>";
    } else {
        // Try to create a Google API Helper instance
        try {
            $googleApi = new GoogleApiHelper();
            echo "<p style='color: green;'>✅ Successfully created GoogleApiHelper instance</p>";
            
            // Try to create a test event
            try {
                $meetLink = $googleApi->createMeetEvent(
                    "Test Meeting",
                    "This is a test meeting created by the Flexwell application",
                    date('Y-m-d'), // Today
                    date('H:i', strtotime('+1 hour')), // 1 hour from now
                    30 // 30 minutes duration
                );
                
                echo "<p style='color: green;'>✅ Successfully created a test meeting</p>";
                echo "<p>Meeting link: <a href='$meetLink' target='_blank'>$meetLink</a></p>";
            } catch (Exception $e) {
                echo "<p style='color: red;'>❌ Failed to create test meeting: " . $e->getMessage() . "</p>";
                echo "<p>Error details: <pre>" . print_r($e, true) . "</pre></p>";
            }
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Failed to create GoogleApiHelper instance: " . $e->getMessage() . "</p>";
            echo "<p>Error details: <pre>" . print_r($e, true) . "</pre></p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Error details: <pre>" . print_r($e, true) . "</pre></p>";
}
?> 