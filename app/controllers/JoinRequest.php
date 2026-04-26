<?php


// JoinRequest Class
class JoinRequest
{
    use Controller; // Assumes this trait exists in your codebase

    public function index()
    {
        $joinus = new JoinusModel();
        $users = $joinus->getAll();

        $data['users'] = $users;
        $data['username'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $this->view('admin/joinrequest', $data);
    }

    public function fetch_users()
    {
        header('Content-Type: application/json');
    
        $joinus = new JoinusModel();
        $users = $joinus->getAll(); 
        echo json_encode($users); 
        exit;
    }

    public function approve($id)
    {
        $joinus = new JoinusModel();
        $joinus->approve($id);

        header('Location: ' . ROOT . '/JoinRequest');
        exit();
    }

    public function send_credentials($id)
    {
        // Use the JoinusModel to send credentials
        // This already handles creating the user account and sending the email
        $joinus = new JoinusModel();
        $result = $joinus->send_credentials($id);
        
        if ($result) {
            $_SESSION['success'] = "Credentials sent successfully to $id";
        } else {
            $_SESSION['error'] = "Failed to send credentials to $id";
        }

        header('Location: ' . ROOT . '/JoinRequest');
        exit();
    }
}

