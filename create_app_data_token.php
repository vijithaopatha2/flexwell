<?php
// Simplified script to create token.json specifically in app/data directory
require_once 'vendor/autoload.php';

// Define the target token path
$tokenPath = 'app/data/token.json';

// Create app/data directory if it doesn't exist
if (!is_dir('app/data')) {
    echo "Creating app/data directory...\n";
    if (!mkdir('app/data', 0777, true)) {
        die("Error: Failed to create app/data directory. Check permissions.\n");
    }
}

// Check if the directory is writable
if (!is_writable('app/data')) {
    echo "Warning: app/data directory is not writable. Attempting to set permissions...\n";
    if (!chmod('app/data', 0777)) {
        echo "Warning: Unable to change permissions on app/data. You may need to do this manually.\n";
    }
}

// Create the client
$client = new Google_Client();
$client->setApplicationName('Flexwell');

// Set Calendar API scopes for meeting functionality
$client->setScopes([
    Google_Service_Calendar::CALENDAR,
    Google_Service_Calendar::CALENDAR_EVENTS
]);

// Set credentials
$credentialsPath = 'credentials.json';
if (!file_exists($credentialsPath)) {
    die("Error: credentials.json file not found. Please make sure it exists in the root directory.\n");
}

$client->setAuthConfig($credentialsPath);
$client->setAccessType('offline');
$client->setPrompt('select_account consent'); // Force approval prompt to get refresh token

// Set the redirect URI - this is required for OAuth2
$redirectUri = 'http://localhost/Flexwell/oauth2callback.php';
$client->setRedirectUri($redirectUri);
echo "Using redirect URI: " . $redirectUri . "\n";

// Generate the authorization URL
$authUrl = $client->createAuthUrl();
echo "Open the following link in your browser:\n\n";
echo $authUrl . "\n\n";
echo "After authorization, you will be redirected. Copy the 'code' parameter from the URL and paste it here:\n";

// Get the authorization code from user input
$authCode = trim(fgets(STDIN));

// Exchange authorization code for an access token
try {
    $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);
    $client->setAccessToken($accessToken);

    // Check if there was an error
    if (array_key_exists('error', $accessToken)) {
        throw new Exception(join(', ', $accessToken));
    }

    // Save token to app/data directory
    $tokenData = json_encode($client->getAccessToken(), JSON_PRETTY_PRINT);
    
    if (file_put_contents($tokenPath, $tokenData)) {
        echo "✅ Token has been successfully saved to {$tokenPath}\n";
        
        // Set permissions
        if (chmod($tokenPath, 0666)) {
            echo "✅ Token file permissions set to allow reading/writing\n";
        } else {
            echo "⚠️ Failed to set file permissions on token. You may need to do this manually.\n";
        }
    } else {
        echo "❌ Error: Failed to save token to {$tokenPath}\n";
        echo "Current user: " . exec('whoami') . "\n";
        echo "Please check directory permissions and try again.\n";
    }
    
    echo "\nToken information:\n";
    if (isset($accessToken['expires_in'])) {
        echo "Expires in: " . $accessToken['expires_in'] . " seconds\n";
    }
    if (isset($accessToken['refresh_token'])) {
        echo "✅ Refresh token is present. (This is good!)\n";
    } else {
        echo "⚠️ Warning: No refresh token present. Token will expire and require re-authentication.\n";
    }
    
    echo "\nAuthentication successful! You can now use the Google Calendar integration.\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
} 