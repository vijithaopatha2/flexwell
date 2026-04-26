<?php
/*
 * This script helps you set up OAuth authentication for Google API
 * Run this script in your browser to get an authorization URL
 * After authorization, it will save the token to the specified file
 */

// Load the Google API PHP Client Library
require_once '../../vendor/autoload.php';

// Create the client object
$client = new Google_Client();
$client->setApplicationName('Flexwell Meeting Scheduler');
$client->setScopes(Google_Service_Calendar::CALENDAR);

// Set the path to credentials file
$credentialsPath = '../config/google/credentials.json';

// Check if credentials file exists
if (!file_exists($credentialsPath)) {
    echo "<h1>Error: Credentials file not found</h1>";
    echo "<p>Please download your OAuth credentials from Google Cloud Console and save them to: $credentialsPath</p>";
    echo "<p>Follow these steps:</p>";
    echo "<ol>";
    echo "<li>Go to <a href='https://console.cloud.google.com/apis/credentials' target='_blank'>Google Cloud Console</a></li>";
    echo "<li>Create OAuth 2.0 Client ID credentials</li>";
    echo "<li>Download the JSON file</li>";
    echo "<li>Save it to: $credentialsPath</li>";
    echo "<li>Then refresh this page</li>";
    echo "</ol>";
    exit;
}

$client->setAuthConfig($credentialsPath);
$client->setAccessType('offline');
$client->setPrompt('select_account consent');

// Set the redirect URI to match the one in Google Console
$client->setRedirectUri('http://localhost/flexwell/oauth2callback.php');

// Define the token path
$tokenPath = '../config/google/token.json';

// Check if we have a code from the OAuth flow
if (isset($_GET['code'])) {
    // Exchange the authorization code for an access token
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token);

    // Check for errors
    if (array_key_exists('error', $token)) {
        throw new Exception(join(', ', $token));
    }
    
    // Save the token to a file
    if (!file_exists(dirname($tokenPath))) {
        mkdir(dirname($tokenPath), 0700, true);
    }
    file_put_contents($tokenPath, json_encode($client->getAccessToken()));
    
    echo "<h1>Success!</h1>";
    echo "<p>Authentication successful. Token has been saved to: $tokenPath</p>";
    echo "<p>You can now close this window and use the Google API in your application.</p>";
    
} else {
    // If we don't have a code, generate an authorization URL
    $authUrl = $client->createAuthUrl();
    echo "<h1>Google API Authorization</h1>";
    echo "<p>Click the link below to authorize this application to access your Google Calendar:</p>";
    echo "<a href='$authUrl'>Authorize Application</a>";
} 