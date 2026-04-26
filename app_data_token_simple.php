<?php
// Ultra simplified script to create token.json in app/data
require_once 'vendor/autoload.php';

// Make sure app/data exists and is writable
if (!file_exists('app/data')) {
    mkdir('app/data', 0777, true);
    echo "Created app/data directory\n";
}

if (!is_writable('app/data')) {
    die("Error: app/data directory is not writable. Fix permissions and try again.\n");
}

// Set up Google client with Calendar scopes
$client = new Google_Client();
$client->setApplicationName('Flexwell');
$client->setScopes([Google_Service_Calendar::CALENDAR, Google_Service_Calendar::CALENDAR_EVENTS]);
$client->setAuthConfig('credentials.json');
$client->setAccessType('offline');
$client->setPrompt('select_account consent');
$client->setRedirectUri('http://localhost/Flexwell/oauth2callback.php');

// Generate and display auth URL
$authUrl = $client->createAuthUrl();
echo "Go to this URL: {$authUrl}\n\n";
echo "Enter the code from the callback URL: ";
$authCode = trim(fgets(STDIN));

try {
    // Exchange code for token
    $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);
    
    if (isset($accessToken['error'])) {
        die("Error: " . $accessToken['error'] . " - " . ($accessToken['error_description'] ?? 'Unknown error') . "\n");
    }
    
    // Save token to app/data/token.json
    if (file_put_contents('app/data/token.json', json_encode($accessToken, JSON_PRETTY_PRINT))) {
        chmod('app/data/token.json', 0666);
        echo "SUCCESS: Token saved to app/data/token.json\n";
        echo "Refresh token present: " . (isset($accessToken['refresh_token']) ? "YES" : "NO") . "\n";
    } else {
        echo "ERROR: Could not write to app/data/token.json\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
} 