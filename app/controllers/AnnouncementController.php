<?php
class AnnouncementController{
    use Controller;
    public function index()
    {
        // Load the admin announcements view
        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';
        $this->view('admin/announcements',$data);
    }
    public function getAnnouncements() {
        $announcement = new Announcement();
        $announcements = $announcement->getAll();
        foreach($announcements as &$announcement) {
            $announcement->isPublished = (bool) $announcement->isPublished;
        }
        header('Content-Type: application/json');
        echo json_encode($announcements);
        exit;   
    }
    public function getAnnouncementById($id){
        $announcement = new Announcement();
        $data = $announcement->findById($id);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $announcement = new Announcement();
            $data = [
                'Title' =>$_POST['title'],
                'Description' =>$_POST['description'],
                'Created_At' => date('Y-m-d H:i:s'), 
                'start_time' => isset($_POST['start_time']) ? $_POST['start_time'] : null,
                'end_time' => isset($_POST['end_time']) ? $_POST['end_time'] : null
            ];
            $announcement->create($data);
            redirect('AnnouncementController');

        }
    }

    // Edit an existing announcement
    public function editAnnouncement($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $announcement = new Announcement();
            $data = [
                'Title' => $_POST['title'],
                'Description' => $_POST['description'],
                'Created_At' => date('Y-m-d H:i:s'),
                'start_time' => isset($_POST['start_time']) ? $_POST['start_time'] : null,
                'end_time' => isset($_POST['end_time']) ? $_POST['end_time'] : null
            ];
            $announcement->editAnnouncement($id, $data);
            redirect('AnnouncementController');
        }
    }

    // Delete an announcement
    public function deleteAnnouncement($id)
    {
        $announcement = new Announcement();
        $announcement->deleteAnnouncement($id);
        echo json_encode(['status' => 'success', 'message' => 'Announcement deleted successfully']);
        exit;
    }
    public function publishAnnouncement($id) {
        $announcement = new Announcement();
        $result = $announcement->notifyAnnouncement($id);
    
        header('Content-Type: application/json');
        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Announcement not found or error occurred']);
        }
        exit;
    }

}