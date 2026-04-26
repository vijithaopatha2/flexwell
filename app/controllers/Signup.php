<?php 

/**
 * signup class
 */
class Signup
{
	use Controller;

	public function index()
{
    $data = [];
    
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        error_log("POST data: " . print_r($_POST, true));
        $user = new User;

        // Check for duplicate username or email
        $existingUser = $user->first([
            'UserName' => $_POST['UserName']
        ]);
        $existingEmail = $user->first([
            'Email' => $_POST['Email']
        ]);

        if ($existingUser) {
            $data['errors']['UserName'] = "The username is already taken.";
        }

        if ($existingEmail) {
            $data['errors']['Email'] = "The email is already registered.";
        }

        if ($_POST['Password'] !== $_POST['confirm_password']) {
            $data['errors']['Password'] = "Passwords do not match.";
        }

        // If no duplicates, proceed with validation and insertion
        if (empty($data['errors']) && $user->validate($_POST)) {
            $user->insertUser($_POST);
            error_log("POST : " . print_r($_POST, true));
            $info = $user->first([
                'UserName' => $_POST['UserName']
            ]);
            error_log("INFO : " . print_r($info, true));
            $userId = $info->UserID;
            $data = [
                'UserID' => $userId
            ];
            $client = new Client();
            $client->create($data);
            redirect('login');
        } else {
            if (!empty($user->errors)) {
                $data['errors'] = array_merge($data['errors'], $user->errors);
            }
        }
    }

    $this->view('signup', $data);
}

}