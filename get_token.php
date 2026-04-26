<?php
require 'vendor/autoload.php';

$client = new Google_Client();
$client->setAuthConfig(__DIR__ . '/credentials.json');
$client->setRedirectUri('http://localhost/flexwell/oauth2callback.php'); // 🔹 ADD THIS LINE
$client->setScopes(Google_Service_Drive::DRIVE_FILE);
$client->setAccessType('offline'); 
$client->setPrompt('select_account consent');

$tokenPath = __DIR__ . '/token.json';

if (file_exists($tokenPath)) {
    $accessToken = json_decode(file_get_contents($tokenPath), true);
    $client->setAccessToken($accessToken);
}

if ($client->isAccessTokenExpired()) {
    if ($client->getRefreshToken()) {
        $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
    } else {
        $authUrl = $client->createAuthUrl();
        echo "Open this link in your browser and authenticate: <a href='$authUrl'>$authUrl</a>";

        echo "\nPaste the authorization code here: ";
        $authCode = trim(fgets(STDIN));

        $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);
        $client->setAccessToken($accessToken);

        file_put_contents($tokenPath, json_encode($client->getAccessToken()));
        echo "Token has been saved to token.json";
    }
}
?>
