<?php

/**
 * Chat controller class
 */
class Chat
{
    use Controller;

    private $chatModel;
    private $userModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['USER'])) redirect('login');
        $this->chatModel = new \ChatModel();
        $this->userModel = new \User();
    }

    private function json($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public function index()
    {
        $data = [
            'UserName' => $_SESSION['USER']->UserName,
            'UserID' => $_SESSION['USER']->UserID,
            'isLoggedIn' => true,
            'selected_user_id' => $_GET['user_id'] ?? null,
            'users' => []
        ];

        try {
            $query = ($_SESSION['USER']->RoleID == 5) 
                ? "SELECT DISTINCT u.UserID, u.UserName FROM users u 
                   INNER JOIN chats c ON (c.sender_id = u.UserID OR c.receiver_id = u.UserID)
                   WHERE u.UserID != :current_user 
                   AND (c.sender_id = :current_user OR c.receiver_id = :current_user)
                   ORDER BY u.UserName ASC"
                : "SELECT UserID, UserName FROM users 
                   WHERE UserID != :current_user ORDER BY UserName ASC LIMIT 50";
            $data['users'] = $this->userModel->query($query, ['current_user' => $_SESSION['USER']->UserID]) ?: [];
            
            if ($data['selected_user_id']) {
                foreach ($data['users'] as $user) {
                    if ($user->UserID == $data['selected_user_id']) {
                        $data['selected_user_name'] = $user->UserName;
                        break;
                    }
                }
            }
            $this->view('chat', $data);
        } catch (Exception $e) {
            error_log("Chat index error: " . $e->getMessage());
            $this->view('error', ['message' => 'Failed to load chat. Please try again later.']);
        }
    }

    public function send()
    {
        $data = [
            'sender_id' => $_SESSION['USER']->UserID,
            'receiver_id' => $_POST['receiver_id'] ?? null,
            'message' => $_POST['message'] ?? null
        ];

        if (empty($data['message']) || mb_strlen($data['message']) > 1000) {
            $this->json(['success' => false, 'message' => 'Message must be between 1 and 1000 characters']);
            return;
        }

        try {
            if ($this->chatModel->validate($data)) {
                $this->chatModel->sendMessage($data);
                $this->json(['success' => true, 'message' => 'Message sent successfully', 'data' => array_merge($data, ['created_at' => date('Y-m-d H:i:s')])]);
            } else {
                $this->json(['success' => false, 'message' => 'Validation failed', 'errors' => $this->chatModel->errors]);
            }
        } catch (Exception $e) {
            error_log("Chat send error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Failed to send message']);
        }
    }

    public function getMessages()
    {
        $other_user_id = $_GET['user_id'] ?? null;
        $since = $_GET['since'] ?? null;

        if (!$other_user_id) {
            $this->json(['success' => false, 'message' => 'User ID required']);
            return;
        }

        try {
            $messages = $since 
                ? $this->chatModel->getMessagesSince($_SESSION['USER']->UserID, $other_user_id, $since)
                : $this->chatModel->getConversation($_SESSION['USER']->UserID, $other_user_id, 50);
            $this->chatModel->markAsRead($other_user_id, $_SESSION['USER']->UserID);
            $this->json(['success' => true, 'data' => $messages ?: []]);
        } catch (Exception $e) {
            error_log("Chat get messages error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Failed to fetch messages']);
        }
    }

    public function getUnreadCount()
    {
        try {
            $query = "SELECT COUNT(*) as total_unread FROM chats WHERE receiver_id = :user_id AND is_read = 0";
            $result = $this->chatModel->query($query, ['user_id' => $_SESSION['USER']->UserID]);
            $this->json(['success' => true, 'count' => $result ? (int)$result[0]->total_unread : 0]);
        } catch (Exception $e) {
            error_log("Chat unread count error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Failed to get unread count']);
        }
    }

    public function getUnreadCounts()
    {
        try {
            $query = "SELECT sender_id, COUNT(*) as unread_count FROM chats 
                      WHERE receiver_id = :user_id AND is_read = 0 GROUP BY sender_id";
            $counts = $this->chatModel->query($query, ['user_id' => $_SESSION['USER']->UserID]);
            $result = [];
            if ($counts) foreach ($counts as $row) $result[$row->sender_id] = (int)$row->unread_count;
            $this->json(['success' => true, 'data' => $result]);
        } catch (Exception $e) {
            error_log("Chat unread counts error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Failed to get unread counts']);
        }
    }

    public function edit()
    {
        $data = [
            'message_id' => $_POST['message_id'] ?? null,
            'message' => $_POST['message'] ?? null,
            'user_id' => $_SESSION['USER']->UserID
        ];

        if (empty($data['message']) || mb_strlen($data['message']) > 1000) {
            $this->json(['success' => false, 'message' => 'Message must be between 1 and 1000 characters']);
            return;
        }

        try {
            if (!$this->chatModel->validateEdit($data)) {
                $this->json(['success' => false, 'message' => 'Validation failed', 'errors' => $this->chatModel->errors]);
                return;
            }
            $result = $this->chatModel->editMessage($data);
            $this->json(['success' => $result, 'message' => $result ? 'Message updated successfully' : 'Failed to update message or you do not have permission']);
        } catch (Exception $e) {
            error_log("Chat edit error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Failed to edit message']);
        }
    }

    public function delete()
    {
        $data = [
            'message_id' => $_POST['message_id'] ?? null,
            'user_id' => $_SESSION['USER']->UserID
        ];

        try {
            if (!$this->chatModel->validateDelete($data)) {
                $this->json(['success' => false, 'message' => 'Validation failed', 'errors' => $this->chatModel->errors]);
                return;
            }
            $result = $this->chatModel->deleteMessage($data);
            $this->json(['success' => $result, 'message' => $result ? 'Message deleted successfully' : 'Failed to delete message or you do not have permission']);
        } catch (Exception $e) {
            error_log("Chat delete error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Failed to delete message']);
        }
    }

    public function planChat()
    {
        if($_SESSION){
        $user = new User();
        $receiver_id = $user->first(['RoleID' => 2])->UserID;
        $data = [
            'sender_id' => $_SESSION['USER']->UserID,
            'receiver_id' => $receiver_id,
            'message' => "Hello, I would like to know more about your workout plans."
        ];

        if (empty($data['message']) || mb_strlen($data['message']) > 1000) {
            $this->json(['success' => false, 'message' => 'Message must be between 1 and 1000 characters']);
            return;
        }

        
        if ($this->chatModel->validate($data)) {
            $this->chatModel->sendMessage($data);
            redirect('Chat');
            $this->json(['success' => true, 'message' => 'Message sent successfully', 'data' => array_merge($data, ['created_at' => date('Y-m-d H:i:s')])]);
            redirect('Chat');
        } 
        else {
            $this->json(['success' => false, 'message' => 'Validation failed', 'errors' => $this->chatModel->errors]);
        }
        }
        else{
            redirect('login');
        }
    }

}