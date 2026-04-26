<?php

class GoogleApiHelper
{
    private $client;
    private $calendarService;
    private $tokenPath;
    private $credentialsPath;
    private $error = null;
    
    public function __construct()
    {
        // Initialize paths
        $this->tokenPath = __DIR__ . '/../../app/data/token.json';
        $this->credentialsPath = __DIR__ . '/../../credentials.json';
        
        // Check if credentials file exists
        if (!file_exists($this->credentialsPath)) {
            $this->error = "Google API credentials file not found at: " . $this->credentialsPath;
            error_log($this->error);
            return;
        }
        
        try {
            // Initialize the Google API Client
            $this->client = new Google_Client();
            $this->client->setApplicationName('Flexwell Meeting Scheduler');
            $this->client->setScopes(Google_Service_Calendar::CALENDAR);
            $this->client->setAuthConfig($this->credentialsPath);
            $this->client->setAccessType('offline');
            
            // Important: Make sure consent is prompted to get refresh tokens
            $this->client->setPrompt('consent');
            
            // Load token if exists
            $this->loadToken();
            
            // Initialize the Calendar service if client is authenticated
            if ($this->client->isAccessTokenExpired()) {
                if (!$this->refreshToken()) {
                    return; // Exit if token refresh failed
                }
            }
            
            $this->calendarService = new Google_Service_Calendar($this->client);
        } catch (Exception $e) {
            $this->error = "Error initializing Google API client: " . $e->getMessage();
            error_log($this->error);
        }
    }
    
    /**
     * Load token from file or session
     * @return bool True if token was loaded successfully
     */
    private function loadToken()
    {
        // Try to load token from the main token path
        if (file_exists($this->tokenPath)) {
            try {
                $accessToken = json_decode(file_get_contents($this->tokenPath), true);
                $this->client->setAccessToken($accessToken);
                return true;
            } catch (Exception $e) {
                error_log("Error loading token from file: " . $e->getMessage());
            }
        }
        
        // Fallback to session
        if (isset($_SESSION['google_token'])) {
            $this->client->setAccessToken($_SESSION['google_token']);
            return true;
        }
        
        return false;
    }
    
    /**
     * Refresh the access token using the refresh token
     * @return bool True if token was refreshed successfully
     */
    private function refreshToken()
    {
        if (!$this->client->getRefreshToken()) {
            $this->error = "No refresh token available. User needs to reauthorize the application.";
            error_log($this->error);
            return false;
        }
        
        try {
            // Attempt to refresh the token
            $this->client->fetchAccessTokenWithRefreshToken($this->client->getRefreshToken());
            
            // Check if we got a valid token
            if (isset($this->client->getAccessToken()['access_token'])) {
                // Save the refreshed token
                $this->saveToken();
                return true;
            } else {
                $this->error = "Token refresh failed: No access token in response";
                error_log($this->error);
                return false;
            }
        } catch (Exception $e) {
            $this->error = "Error refreshing token: " . $e->getMessage();
            error_log($this->error);
            return false;
        }
    }
    
    /**
     * Save token to file and session
     */
    private function saveToken()
    {
        // Create directory if it doesn't exist
        $tokenDir = dirname($this->tokenPath);
        if (!is_dir($tokenDir)) {
            mkdir($tokenDir, 0777, true);
        }
        
        // Try to save to file
        if (!@file_put_contents($this->tokenPath, json_encode($this->client->getAccessToken()))) {
            error_log("Failed to save token to file. Saving to session only.");
        }
        
        // Always save to session as backup
        $_SESSION['google_token'] = $this->client->getAccessToken();
    }
    
    /**
     * Get the last error message
     * @return string|null The last error message or null if no error
     */
    public function getLastError()
    {
        return $this->error;
    }
    
    /**
     * Create a Google Meet event and return the meeting link
     * 
     * @param string $summary Event title
     * @param string $description Event description
     * @param string $date Date in Y-m-d format
     * @param string $time Time in H:i format
     * @param int $durationMinutes Duration in minutes
     * @return string|null The Google Meet link or null on failure
     */
    public function createMeetEvent($summary, $description, $date, $time, $durationMinutes = 60)
    {
        // Check if client is initialized and authenticated
        if (!$this->calendarService) {
            $this->error = "Google Calendar service not initialized. Check if authentication succeeded.";
            error_log($this->error);
            return null;
        }
        
        try {
            // Parse date and time
            $startDateTime = new DateTime($date . ' ' . $time);
            $endDateTime = clone $startDateTime;
            $endDateTime->add(new DateInterval('PT' . $durationMinutes . 'M'));
            
            // Format for Google Calendar API
            $startDateTimeFormatted = $startDateTime->format('Y-m-d\TH:i:s');
            $endDateTimeFormatted = $endDateTime->format('Y-m-d\TH:i:s');
            
            // Get timezone from PHP
            $timezone = date_default_timezone_get();
            
            // Create the event
            $event = new Google_Service_Calendar_Event([
                'summary' => $summary,
                'description' => $description,
                'start' => [
                    'dateTime' => $startDateTimeFormatted,
                    'timeZone' => $timezone,
                ],
                'end' => [
                    'dateTime' => $endDateTimeFormatted,
                    'timeZone' => $timezone,
                ],
                'conferenceData' => [
                    'createRequest' => [
                        'requestId' => uniqid(),
                        'conferenceSolutionKey' => [
                            'type' => 'hangoutsMeet'
                        ]
                    ]
                ]
            ]);
            
            // Insert the event with conference data
            $event = $this->calendarService->events->insert('primary', $event, [
                'conferenceDataVersion' => 1
            ]);
            
            // Extract the Google Meet link
            if (isset($event->conferenceData->entryPoints)) {
                foreach ($event->conferenceData->entryPoints as $entryPoint) {
                    if ($entryPoint->entryPointType === 'video') {
                        return $entryPoint->uri;
                    }
                }
            }
            
            // Return hangoutLink if the specific entryPoint is not found
            if (isset($event->hangoutLink)) {
                return $event->hangoutLink;
            }
            
            $this->error = "Event created but no Google Meet link found in the response";
            error_log($this->error);
            return null;
            
        } catch (Exception $e) {
            $this->error = "Error creating Google Meet event: " . $e->getMessage();
            error_log($this->error);
            
            // Check if token expired during the request and try to refresh
            if (strpos($e->getMessage(), 'invalid_grant') !== false) {
                error_log("Token appears to be invalid or expired. Clearing token data.");
                // Clear the token to force reauthorization
                if (file_exists($this->tokenPath)) {
                    @unlink($this->tokenPath);
                }
                unset($_SESSION['google_token']);
            }
            
            return null;
        }
    }
} 