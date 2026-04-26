<?php

/**
 * Notification class
 */
class Notification
{
    use Model;

    protected $table = 'notifications';
    protected $id_column = 'id';

    protected $allowedColumns = [
        'id',
        'UserID',
        'Title',
        'Body',
        'CreatedAt',
        'IsRead'
    ];

    public function validate($data)
    {
        $this->errors = [];

        if(empty($data['UserID']))
        {
            $this->errors['UserID'] = "User ID is required";
        }

        if(empty($data['Title']))
        {
            $this->errors['Title'] = "Title is required";
        }

        if(empty($data['Body']))
        {
            $this->errors['Body'] = "Body is required";
        }

        if(empty($this->errors))
        {
            return true;
        }

        return false;
    }

    public function createNotification($data)
    {
        unset($data['CreatedAt']);
        return $this->insert($data);
    }

    public function getNotificationsForUser($userID)
    {
        return $this->where(['UserID' => $userID])
                    ->orderBy('CreatedAt', 'desc')
                    ->findAll();
    }

    public function markAsRead($notificationId)
    {
        return $this->update($notificationId, ['IsRead' => 1], $this->id_column);
    }

    public function deleteNotification($notificationId)
    {
        return $this->delete($notificationId, $this->id_column);
    }

    public function getUnreadCount($userID)
    {
        try {
            if (empty($userID)) {
                return 0;
            }
            
            $count = $this->where(['UserID' => $userID, 'IsRead' => 0])->count();
            
            // Ensure we return a valid number
            return is_numeric($count) ? (int)$count : 0;
        } catch (Exception $e) {
            // Log the error if you have a logging system
            // Return 0 on any error
            return 0;
        }
    }

    public function createNotificationForAll($data)
    {
        unset($data['CreatedAt']);
        $user = new User();
        $clients = $user->where(['RoleID' => 5]);
        foreach ($clients as $client) {
            $data['UserID'] = $client['UserID'];
            $this->insert($data);
        }
        return true;
    }
}