<?php
// Script to check Google API configuration
echo "<h1>Google API Configuration Check</h1>";

// Check if autoload.php exists
$autoloadPath = 'vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die("<p style='color:red'>❌ Error: vendor/autoload.php not found. Please run 'composer install'.</p>");
}

require_once $autoloadPath;
echo "<p style='color:green'>✅ Autoloader found and loaded.</p>";

// Check if Google_Client class exists
if (!class_exists('Google_Client') && !class_exists('Google\\Client')) {
    die("<p style='color:red'>❌ Error: Google API client not found. Please run 'composer require google/apiclient:^2.0'.</p>");
}
echo "<p style='color:green'>✅ Google API client found.</p>";

// Check if credentials.json exists
$credentialsPath = 'credentials.json';
if (!file_exists($credentialsPath)) {
    die("<p style='color:red'>❌ Error: credentials.json not found. Please download it from Google Cloud Console.</p>");
}
echo "<p style='color:green'>✅ Credentials file found.</p>";

// Check if credentials.json is valid
$credentials = json_decode(file_get_contents($credentialsPath), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    die("<p style='color:red'>❌ Error: credentials.json is not valid JSON. Error: " . json_last_error_msg() . "</p>");
}
echo "<p style='color:green'>✅ Credentials file is valid JSON.</p>";

// Check if token.json exists
$tokenPaths = [
    'token.json',
    'app/data/token.json'
];

$tokenFound = false;
$tokenPath = '';
foreach ($tokenPaths as $path) {
    if (file_exists($path)) {
        $tokenFound = true;
        $tokenPath = $path;
        break;
    }
}

if (!$tokenFound) {
    echo "<p style='color:orange'>⚠️ Warning: No token.json found. You need to authenticate with Google.</p>";
    echo "<p>Run <code>php generate_token.php</code> to generate a token.</p>";
} else {
    echo "<p style='color:green'>✅ Token file found at: $tokenPath</p>";
    
    // Check if token is valid
    $token = json_decode(file_get_contents($tokenPath), true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo "<p style='color:red'>❌ Error: token.json is not valid JSON. Error: " . json_last_error_msg() . "</p>";
    } else {
        echo "<p style='color:green'>✅ Token file is valid JSON.</p>";
        
        // Check if token is expired
        $client = new Google_Client();
        $client->setApplicationName('Flexwell');
        $client->setAuthConfig($credentialsPath);
        $client->setAccessToken($token);
        
        if ($client->isAccessTokenExpired()) {
            echo "<p style='color:orange'>⚠️ Warning: Token is expired.</p>";
            
            // Check if we have a refresh token
            if ($client->getRefreshToken()) {
                echo "<p style='color:blue'>ℹ️ Refresh token is available. The token will be automatically refreshed when used.</p>";
            } else {
                echo "<p style='color:red'>❌ No refresh token available. You need to re-authenticate.</p>";
                echo "<p>Run <code>php generate_token.php</code> to generate a new token.</p>";
            }
        } else {
            echo "<p style='color:green'>✅ Token is valid and not expired.</p>";
        }
    }
}

echo "<h2>Summary</h2>";
echo "<p>If all checks passed, your Google API configuration is correct.</p>";
echo "<p>If you see any warnings or errors, follow the instructions to fix them.</p>";
echo "<p>After fixing any issues, refresh this page to run the checks again.</p>";

echo "<p><a href='/Joinus'>Go to Join Us page</a></p>"; 