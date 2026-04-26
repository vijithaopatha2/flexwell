<?php

/**
 * login class
 */
class Login
{
    use Controller;

    public function index()
    {
        $data = [];

        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $user = new User;
            $arr['UserName'] = $_POST['UserName'];

            // Get the complete user record
            $row = $user->first($arr);
            if ($row) {
                if (password_verify($_POST['Password'], $row->Password)) {
                    $_SESSION['USER'] = (object)[
                        'UserID' => $row->UserID,
                        'UserName' => $row->UserName,
                        'Email' => $row->Email,
                        'RoleID' => $row->RoleID
                    ];

                    switch ($row->RoleID) {
                        case 1:
                            redirect('Admin');
                            break;
                        case 2:
                            redirect('Manager');
                            break;
                        case 3:
                            redirect('TrainerController');
                            break;
                        case 4:
                            redirect('MedicalConsultant');
                            break;
                        case 5:
                            redirect('home');
                            break;
                        default:
                            redirect('Login');
                            break;
                    }
                }
                else{
                    $data['error'] = "Incorrect password. Please try again.";
                }
            } else{
                $data['error'] = "User not found. Please check your username.";
            }

            if (isset($_SESSION['error'])) {
                $data['error'] = $_SESSION['error'];
                unset($_SESSION['error']); // Clear the error after displaying it
            }
            error_log("Login attempt: " . print_r($data, true));
        }

        $this->view('login', $data);
    }
}