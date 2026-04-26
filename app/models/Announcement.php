<?php
class Announcement {
    use Model;

    protected $table = 'Announcement';

    protected $allowedColumns = ['AnnouncementID', 'Title', 'Description', 'Created_At','start_time','end_time','isPublished'];


    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY Created_At DESC";
        return $this->query($query);
    }

    public function findById($id) {
        $query = "SELECT * FROM {$this->table} WHERE AnnouncementID = :id";
        $params = ['id' => $id];
        return $this->query($query, $params);
    }

    public function create($data) {
        $this->insert($data);
        $this->notifyAnnouncementForAll($data);
        return true;
    }

    public function editAnnouncement($announcementID, $data) {
        return $this->update($announcementID, $data, 'AnnouncementID');
    }

    public function deleteAnnouncement($id) {
        return $this->delete($id, 'AnnouncementID');
    }

    public function notifyAnnouncementForAll($announcement) {
        $notificationData = [
            'Title' => $announcement['Title'],
            'Body' => $announcement['Description'],
            'CreatedAt' => date('Y-m-d H:i:s'),
            'IsRead' => 0
        ];

        // Use the notification model directly
        $notification = new Notification();
        $notification->createNotificationForAll($notificationData);
    }
}