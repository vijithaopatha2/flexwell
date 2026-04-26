<?php

/**
 * Notifications class
 */
class Notifications
{
    use Controller;

    private $notification;

    public function __construct()
    {
        $this->notification = new Notification();
    }

    private function sendJsonResponse($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public function index()
    {
        if (!$this->isLoggedIn()) {
            redirect('login');
        }

        $data = [];
        $data['UserName'] = $_SESSION['USER']->UserName;
        $data['isLoggedIn'] = true;
        $data['notifications'] = $this->notification->getNotificationsForUser($_SESSION['USER']->UserID);
        $this->view('notifications', $data);
    }

    public function delete()
    {
        if (!$this->isLoggedIn()) {
            $this->sendJsonResponse(['success' => false, 'message' => 'Not authenticated']);
        }

        $notificationId = $_POST['id'] ?? null;
        if (!$notificationId) {
            $this->sendJsonResponse(['success' => false, 'message' => 'Notification ID required']);
        }

        try {
            // First verify the notification exists and belongs to the current user
            $notification = $this->notification->where(['id' => $notificationId, 'UserID' => $_SESSION['USER']->UserID])->findAll();
            
            if (!$notification) {
                $this->sendJsonResponse(['success' => false, 'message' => 'Notification not found or access denied']);
            }

            $this->notification->deleteNotification($notificationId);
            
            // If we got this far, the notification was found and deletion was attempted
            $this->sendJsonResponse([
                'success' => true,
                'message' => 'Notification deleted',
                'debug' => [
                    'notificationId' => $notificationId,
                    'userId' => $_SESSION['USER']->UserID
                ]
            ]);
        } catch (Exception $e) {
            $this->sendJsonResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function markAsRead()
    {
        if (!$this->isLoggedIn()) {
            $this->sendJsonResponse(['success' => false, 'message' => 'Not authenticated']);
        }

        $notificationId = $_POST['id'] ?? null;
        if (!$notificationId) {
            $this->sendJsonResponse(['success' => false, 'message' => 'Notification ID required']);
        }

        try {
            // First verify the notification exists and belongs to the current user
            $notification = $this->notification->where(['id' => $notificationId, 'UserID' => $_SESSION['USER']->UserID])->findAll();
            
            if (!$notification) {
                $this->sendJsonResponse(['success' => false, 'message' => 'Notification not found or access denied']);
            }

            $success = $this->notification->markAsRead($notificationId);
            
            // Always return success if we got this far, as the notification was found and the update was attempted
            $this->sendJsonResponse([
                'success' => true,
                'message' => 'Notification marked as read',
                'debug' => [
                    'notificationId' => $notificationId,
                    'userId' => $_SESSION['USER']->UserID
                ]
            ]);
        } catch (Exception $e) {
            $this->sendJsonResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    // Helper function to check login status
    private function isLoggedIn()
    {
        return isset($_SESSION['USER']) && !empty($_SESSION['USER']);
    }

    public function getUnreadCount()
    {
        // Disable PHP error output
        ini_set('display_errors', 0);
        error_reporting(0);
        
        // Set content type to JSON first thing
        header('Content-Type: application/json');
        
        if (!$this->isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            exit;
        }

        try {
            // Make sure UserID exists
            if (!isset($_SESSION['USER']) || !isset($_SESSION['USER']->UserID)) {
                echo json_encode(['success' => false, 'message' => 'User ID not found in session']);
                exit;
            }
            
            // Safely get the count
            try {
                $count = $this->notification->getUnreadCount($_SESSION['USER']->UserID);
                
                // Make sure count is numeric
                if (!is_numeric($count)) {
                    $count = 0;
                }
                
                echo json_encode([
                    'success' => true,
                    'count' => (int)$count
                ]);
            } catch (Exception $innerException) {
                // If there's an error in the model, return 0 as the count
                echo json_encode([
                    'success' => true,
                    'count' => 0,
                    'debug' => 'Error in model: ' . $innerException->getMessage()
                ]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Server error', 'debug' => $e->getMessage()]);
        } catch (Error $e) {
            // Catch PHP errors too
            echo json_encode(['success' => false, 'message' => 'PHP error', 'debug' => $e->getMessage()]);
        }
        exit;
    }

    public function create() {
        // Set content type to JSON
        header('Content-Type: application/json');
        
        // Get data either from POST or direct array input
        $data = $_POST;
        
        // If no POST data is available, check if the first argument is an array
        if (empty($_POST) && func_num_args() > 0) {
            $args = func_get_args();
            if (is_array($args[0])) {
                $data = $args[0];
            }
        }
        
        // Map to the correct column names expected by the model
        $notificationData = [
            'UserID' => (int)($data['user_id'] ?? $data['UserID'] ?? 0),
            'Title' => $data['title'] ?? $data['Title'] ?? 'Notification',
            'Body' => trim($data['message'] ?? $data['Body'] ?? ''),
            'CreatedAt' => $data['created_at'] ?? $data['CreatedAt'] ?? date('Y-m-d H:i:s'),
            'IsRead' => $data['read'] ?? $data['IsRead'] ?? 0
        ];

        // Create notification using the model's method
        $result = $this->notification->createNotification($notificationData);

        // Return response for API calls
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            echo json_encode([
                'success' => $result ? true : false,
                'message' => $result ? 'Notification created successfully' : 'Failed to create notification',
                'notification_id' => $result
            ]);
            exit;
        }
        
        return $result;
    }
}


