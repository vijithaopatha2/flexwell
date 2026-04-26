<?php
// Save as test_google_token.php in your project root

// Load required files
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/helpers/GoogleApiHelper.php';

// Create a test function
function testGoogleToken() {
    try {
        // Initialize the Google API Helper
        $googleApiHelper = new GoogleApiHelper();
        
        // Check for initialization errors
        if ($googleApiHelper->getLastError()) {
            echo "Error initializing Google API: " . $googleApiHelper->getLastError() . "\n";
            return false;
        }
        
        // Try to list calendars (a simple API call)
        echo "Attempting to list primary calendar events...\n";
        $events = $googleApiHelper->listEvents('primary', 5);
        
        if ($googleApiHelper->getLastError()) {
            echo "API Error: " . $googleApiHelper->getLastError() . "\n";
            return false;
        }
        
        // If we got here, the token is working
        echo "Success! Token is working correctly.\n";
        echo "Found " . count($events) . " upcoming events.\n";
        
        // Display the first few events
        if (!empty($events)) {
            echo "Sample events:\n";
            foreach (array_slice($events, 0, 3) as $event) {
                echo " - " . ($event->getSummary() ?? 'Untitled') . " on " . 
                     $event->getStart()->getDateTime() . "\n";
            }
        }
        
        return true;
    } catch (Exception $e) {
        echo "Exception: " . $e->getMessage() . "\n";
        return false;
    }
}

// Run the test
echo "Testing Google API token...\n";
$result = testGoogleToken();
echo "\nTest result: " . ($result ? "PASSED" : "FAILED") . "\n";