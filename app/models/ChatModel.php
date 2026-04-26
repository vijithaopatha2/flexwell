<?php

/**
 * ChatModel class
 */
class ChatModel
{
    use Model;

    protected $table = 'chats';
    protected $id_column = 'id';
    protected $allowedColumns = ['id', 'sender_id', 'receiver_id', 'message', 'created_at', 'is_read'];

    private function validateCommon($data, $requiredFields)
    {
        $this->errors = [];
        foreach ($requiredFields as $field => $errorMessage) {
            if (empty($data[$field])) $this->errors[$field] = $errorMessage;
        }
        return empty($this->errors);
    }

    public function validate($data)
    {
        return $this->validateCommon($data, [
            'sender_id' => "Sender ID is required",
            'receiver_id' => "Receiver ID is required",
            'message' => "Message cannot be empty"
        ]);
    }

    public function validateEdit($data)
    {
        return $this->validateCommon($data, [
            'message_id' => "Message ID is required",
            'message' => "Message cannot be empty",
            'user_id' => "User ID is required"
        ]);
    }

    public function validateDelete($data)
    {
        return $this->validateCommon($data, [
            'message_id' => "Message ID is required",
            'user_id' => "User ID is required"
        ]);
    }

    public function sendMessage($data)
    {
        $data['is_read'] = 0;
        unset($data['created_at']);
        return $this->insert($data);
    }

    public function getConversation($user1_id, $user2_id, $limit = 50)
    {
        $query = "SELECT c.*, u1.UserName as sender_name, u2.UserName as receiver_name 
                  FROM $this->table c
                  JOIN users u1 ON c.sender_id = u1.UserID
                  JOIN users u2 ON c.receiver_id = u2.UserID
                  WHERE (c.sender_id = :user1 AND c.receiver_id = :user2)
                  OR (c.sender_id = :user2 AND c.receiver_id = :user1)
                  ORDER BY c.created_at DESC LIMIT :limit";
        return $this->query($query, ['user1' => $user1_id, 'user2' => $user2_id, 'limit' => (int)$limit]);
    }

    public function getMessagesSince($user1_id, $user2_id, $since)
    {
        $query = "SELECT c.*, u1.UserName as sender_name, u2.UserName as receiver_name 
                  FROM $this->table c
                  JOIN users u1 ON c.sender_id = u1.UserID
                  JOIN users u2 ON c.receiver_id = u2.UserID
                  WHERE ((c.sender_id = :user1 AND c.receiver_id = :user2)
                  OR (c.sender_id = :user2 AND c.receiver_id = :user1))
                  AND c.created_at > :since
                  ORDER BY c.created_at ASC";
        return $this->query($query, ['user1' => $user1_id, 'user2' => $user2_id, 'since' => $since]);
    }

    public function markAsRead($sender_id, $receiver_id)
    {
        try {
            $query = "UPDATE $this->table SET is_read = 1 
                      WHERE sender_id = :sender_id AND receiver_id = :receiver_id AND is_read = 0";
            $this->query($query, ['sender_id' => $sender_id, 'receiver_id' => $receiver_id]);
            return true;
        } catch (Exception $e) {
            error_log("Error in markAsRead: " . $e->getMessage());
            return false;
        }
    }

    public function getUnreadCount($user_id)
    {
        return $this->where(['receiver_id' => $user_id, 'is_read' => 0])->count();
    }

    public function getRecentChats($user_id)
    {
        try {
            $query = "SELECT DISTINCT u.UserID as contact_id, u.UserName as contact_name, c.message as last_message,
                      c.created_at as last_message_time,
                      (SELECT COUNT(*) FROM $this->table WHERE receiver_id = :user_id AND sender_id = u.UserID AND is_read = 0) as unread_count
                      FROM users u JOIN $this->table c ON ((c.sender_id = u.UserID AND c.receiver_id = :user_id) OR (c.receiver_id = u.UserID AND c.sender_id = :user_id))
                      WHERE u.UserID != :user_id ORDER BY c.created_at DESC LIMIT 20";
            $result = $this->query($query, ['user_id' => $user_id]);
            if ($result) {
                $now = new DateTime();
                foreach ($result as &$chat) {
                    $chat->time_ago = $this->formatTimeInterval((new DateTime($chat->last_message_time))->diff($now));
                }
            }
            return $result ?: [];
        } catch (Exception $e) {
            error_log("Error in getRecentChats: " . $e->getMessage());
            return [];
        }
    }

    private function formatTimeInterval($interval)
    {
        if ($interval->y > 0) return $interval->y . ' year' . ($interval->y > 1 ? 's' : '') . ' ago';
        if ($interval->m > 0) return $interval->m . ' month' . ($interval->m > 1 ? 's' : '') . ' ago';
        if ($interval->d > 0) return ($interval->d >= 7 ? floor($interval->d / 7) . ' week' . (floor($interval->d / 7) > 1 ? 's' : '') : $interval->d . ' day' . ($interval->d > 1 ? 's' : '')) . ' ago';
        if ($interval->h > 0) return $interval->h . ' hour' . ($interval->h > 1 ? 's' : '') . ' ago';
        if ($interval->i > 0) return $interval->i . ' minute' . ($interval->i > 1 ? 's' : '') . ' ago';
        return 'just now';
    }

    public function editMessage($data)
    {
        try {
            if (!$this->first(['id' => $data['message_id'], 'sender_id' => $data['user_id']])) return false;
            return $this->update($data['message_id'], ['message' => $data['message']], $this->id_column);
        } catch (Exception $e) {
            error_log("Error in editMessage: " . $e->getMessage());
            return false;
        }
    }

    public function deleteMessage($data)
    {
        try {
            if (!$this->first(['id' => $data['message_id'], 'sender_id' => $data['user_id']])) return false;
            return $this->delete($data['message_id'], $this->id_column);
        } catch (Exception $e) {
            error_log("Error in deleteMessage: " . $e->getMessage());
            return false;
        }
    }

    public function newTrainerChat($trainerId, $cliientId)
    {
        
            $data = [
                'sender_id' => $trainerId,
                'receiver_id' => $cliientId,
                'message' => "Hi! I am your new trainer. How can I help you?",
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
}