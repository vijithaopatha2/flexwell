<?php
// OAuth 2.0 callback handler
require_once 'vendor/autoload.php';

// Define token path - save ONLY to app/data directory
$tokenPath = 'app/data/token.json';

// Create the client
$client = new Google_Client();
$client->setApplicationName('Flexwell');

// Change scopes from Drive to Calendar for meeting functionality
$client->setScopes([
    Google_Service_Calendar::CALENDAR,
    Google_Service_Calendar::CALENDAR_EVENTS,
    Google_Service_Drive::DRIVE
]);

// Set credentials
$credentialsPath = 'credentials.json';
if (!file_exists($credentialsPath)) {
    die("Error: credentials.json file not found");
}

// Set the redirect URI - must match what's in the Google Cloud Console
$redirectUri = 'http://localhost/flexwell/oauth2callback.php';
$client->setAuthConfig($credentialsPath);
$client->setRedirectUri($redirectUri);
$client->setAccessType('offline');
$client->setPrompt('select_account consent'); // Force approval prompt to get refresh token

// Handle the callback
if (isset($_GET['code'])) {
    try {
        // Exchange authorization code for an access token
        $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
        
        // Check for errors
        if (array_key_exists('error', $token)) {
            throw new Exception(join(', ', $token));
        }
        
        $client->setAccessToken($token);
        
        // Make sure app/data directory exists
        if (!file_exists(dirname($tokenPath))) {
            if (!mkdir(dirname($tokenPath), 0777, true)) {
                throw new Exception("Failed to create directory: " . dirname($tokenPath));
            }
        }

        // Save token ONLY to app/data directory
        $tokenData = json_encode($token, JSON_PRETTY_PRINT);
        $saveSuccess = false;
        
        if (file_put_contents($tokenPath, $tokenData)) {
            chmod($tokenPath, 0666); // Make readable by web server
            $saveSuccess = true;
        }
        
        // Success message
        echo "<h1>Authentication Successful!</h1>";
        
        if ($saveSuccess) {
            echo "<p>The token has been saved to {$tokenPath}. You can now close this window and return to the application.</p>";
        } else {
            echo "<p style='color:red;'>Warning: Failed to save token to {$tokenPath}. Please check directory permissions.</p>";
        }
        
        // Show token details for debugging
        echo "<h2>Token Information:</h2>";
        echo "<pre style='background:#f0f0f0;padding:10px;'>";
        echo "Token will expire in: " . ($token['expires_in'] ?? 'unknown') . " seconds\n";
        echo "Refresh token present: " . (isset($token['refresh_token']) ? 'Yes' : 'No') . "\n";
        echo "</pre>";
        
        echo "<p><a href='/Flexwell'>Return to Home</a></p>";
        
    } catch (Exception $e) {
        // Display error
        echo "<h1>Authentication Error</h1>";
        echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<p>Please try again or contact the administrator.</p>";
        echo "<p><strong>Debugging information:</strong></p>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    }
} else {
    // No code parameter
    echo "<h1>Invalid Request</h1>";
    echo "<p>No authorization code was provided.</p>";
    echo "<p><a href='/Flexwell'>Return to Home</a></p>";
}
