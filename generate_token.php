<?php
// Script to generate Google API token
require_once 'vendor/autoload.php';

// Define token paths
$rootTokenPath = 'token.json';
$appDataTokenPath = 'app/data/token.json';
$tokensTokenPath = 'tokens/token.json';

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
    die("Error: credentials.json file not found. Please make sure it exists in the root directory.\n");
}

$client->setAuthConfig($credentialsPath);
$client->setAccessType('offline');
$client->setPrompt('select_account consent');

// Set the redirect URI - this is required for OAuth2
$redirectUri = 'http://localhost/flexwell/oauth2callback.php';
$client->setRedirectUri($redirectUri);
echo "Using redirect URI: " . $redirectUri . "\n";

// Generate the authorization URL
$authUrl = $client->createAuthUrl();
echo "Open the following link in your browser:\n\n";
echo $authUrl . "\n\n";
echo "After authorization, you will be redirected to a page. Copy the 'code' parameter from the URL and paste it here:\n";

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

    // Create array of token directories to ensure they exist and are writable
    $tokenDirs = [
        dirname($rootTokenPath),
        dirname($appDataTokenPath),
        dirname($tokensTokenPath)
    ];

    // Create directories if they don't exist
    foreach ($tokenDirs as $dir) {
        if (!empty($dir) && !file_exists($dir)) {
            echo "Creating directory: $dir\n";
            if (!mkdir($dir, 0755, true)) {
                echo "Warning: Failed to create directory: $dir\n";
            }
        }
    }

    // Save tokens to multiple locations for redundancy
    $tokenData = json_encode($client->getAccessToken());
    
    // Root directory token
    if (file_put_contents($rootTokenPath, $tokenData)) {
        echo "Token has been saved to $rootTokenPath\n";
        chmod($rootTokenPath, 0664); // Make the file readable by web server
    } else {
        echo "Error: Failed to save token to $rootTokenPath\n";
    }
    
    // App data directory token
    if (file_put_contents($appDataTokenPath, $tokenData)) {
        echo "Token has been saved to $appDataTokenPath\n";
        chmod($appDataTokenPath, 0664); // Make the file readable by web server
    } else {
        echo "Error: Failed to save token to $appDataTokenPath\n";
    }
    
    // Tokens directory token (used by most API helpers)
    if (file_put_contents($tokensTokenPath, $tokenData)) {
        echo "Token has been saved to $tokensTokenPath\n";
        chmod($tokensTokenPath, 0664); // Make the file readable by web server
    } else {
        echo "Error: Failed to save token to $tokensTokenPath\n";
    }
    
    echo "\nAuthentication successful! You can now use the Google Calendar integration.\n";
    echo "Token expiry information:\n";
    if (isset($accessToken['expires_in'])) {
        echo "Expires in: " . $accessToken['expires_in'] . " seconds\n";
    }
    if (isset($accessToken['refresh_token'])) {
        echo "Refresh token is present. (This is good!)\n";
    } else {
        echo "Warning: No refresh token present. Token will expire and require re-authentication.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
} 