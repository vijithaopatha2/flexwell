<?php
class Admin
{
    use Controller;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if user is logged in and has trainer role
        if (empty($_SESSION['USER']) || $_SESSION['USER']->RoleID != 1) {
            redirect('Logout');
            exit();
        }
    }
 
    public function index()
    {
        $data['UserID'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserID;
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        
        $client = new Client();
        $data['totalClients'] = $client->getTotalClients();
        $trainer = new Trainer();
        $data['totalTrainers'] = $trainer->getTotalTrainers();
        $mc = new MedicalConsultantModel();
        $data['totalMedicalConsultants'] = $mc->getTotalMedicalConsultants();

        $clientPlan = new ClientPlans();
        $data['totalActiveClients'] = $clientPlan->getDistinctClients();
        $data['totalActiveTrainers'] = $clientPlan->getDistinctTrainers();
        $data['totalDietPlans'] = $clientPlan->getDistinctDietPlans();
        $data['totalWorkoutPlans'] = $clientPlan->getDistinctWorkoutPlans();

        $order = new Order();
        $monthlyPayments = $order->getMonthlyPayments();

        // Prepare data for the chart
        $data['paymentMonths'] = array_map(function ($row) {
            return $row->Month;
        }, $monthlyPayments);

        $data['paymentTotals'] = array_map(function ($row) {
            return $row->TotalPayments;
        }, $monthlyPayments);

        $order = new Order();
        $revenue = $order->getMonthlyRevenue();
        $data['revenue'] = $revenue; 
        $data['recentOrders'] = $order->getRecentOrders();

        error_log("DAta" . print_r($data,true));

        $this->view('admin/admindash',$data);
    }

    public function users()
    {
        $user = new User();
        $users = $user->getAllUsers();

        $this->view('admin/useraccounts', [
            'users' => $users
        ]);
    }

    public function package()
    {
        $this->view('admin/package');
    }

    public function announcements()
    {
        $this->view('admin/announcements');
    }

    public function feedbacks()
    {
        $planFeedback = new PlanFeedbacks();
        $feedbacks = $planFeedback->getAllFeedback(); // Fetch from database

        $data['feedbacks'] = $feedbacks;
        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';

        // Pass the data to the view
        $this->view('admin/feedbacks', $data);
    }

    public function profile()
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $data['Email'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->Email;

        $this->view('admin/adminprofile', $data);
    }

    public function Reports()
    {
        // Load the admin reports view
        $this->view('admin/reports');
    }

    public function userReport()
    {
        $user = new User();
        $users = $user->getAllUsers();
        $userRoles = new UserRoles();
        foreach ($users as &$user) {
            $role = $userRoles->getRoleByID($user->RoleID); // Replace this
            $user->RoleName = $role[0]->Role ?? 'Unknown'; // Add RoleName
        }
        $data['users'] = $users;
        $data['title'] = 'Users Report';


        $userCount = count($users);
        $this->view('admin/usersreport',$data);
    }

    public function clientReport(){
        $user = new User();
        $users = $user->getUserswithRoleID(5); // Assuming 5 is the role ID for clients
        $userRoles = new UserRoles();
        foreach ($users as &$user) {
            $role = $userRoles->getRoleByID(5);
            $user->RoleName = $role[0]->Role ?? 'Unknown'; // Add RoleName
        }
        $data['users'] = $users;
        $data['title'] = 'Clients Report';

        $userCount = count($users);
        $this->view('admin/usersreport',$data);
    }

    public function trainerReport(){
        $user = new User();
        $users = $user->getUserswithRoleID(3);
        $userRoles = new UserRoles();
        foreach ($users as &$user) {
            $role = $userRoles->getRoleByID(3);
            $user->RoleName = $role[0]->Role ?? 'Unknown'; // Add RoleName
        }
        $data['users'] = $users;
        $data['title'] = 'Trainers Report';
        $userCount = count($users);
        $this->view('admin/usersreport',$data);
    }

    public function medicalReport(){
        $user = new User();
        $users = $user->getAllUsers();
        $userRoles = new UserRoles();
        foreach ($users as &$user) {
            $role = $userRoles->getRoleByID(4);
            $user->RoleName = $role[0]->Role ?? 'Unknown'; // Add RoleName
        }
        $data['users'] = $users;
        $data['title'] = 'Medical Report';
        $userCount = count($users);
        $this->view('admin/usersreport',$data);
}

// update admin profile
public function update_profile()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $data = [];
                error_log("POST data: " . print_r($_POST, true)); // Log the POST data
                error_log("Session data: " . print_r($_SESSION, true)); // Log the session data
                error_log("FILES data: " . print_r($_FILES, true)); // Log the files data
                if (session_status() == PHP_SESSION_NONE) session_start();
    
                $UserID = $_SESSION['USER']->UserID;
    
                $username = $_POST['username'];
                $email = $_POST['email'];
                $user = new User();
                if(!empty($_POST['current_password']) && !empty($_POST['new_password']) && !empty($_POST['confirm_password'])) {
                    $currentPassword = $_POST['current_password'];
                    $newPassword = $_POST['new_password'];
                    $confirmPassword = $_POST['confirm_password'];
    
                    $userdetails = $user->getUser($UserID);
                    $password = $userdetails[0]->Password;
    
                    if (password_verify($currentPassword, $password)) {
                        // Update password
                        $currentPassword = $_POST['current_password'];
                        $newPassword = $_POST['new_password'];
                        $confirmPassword = $_POST['confirm_password'];
    
                        $user = new User();
                        $userDetails = $user->getUser($UserID);
    
                        if ($userDetails && password_verify($currentPassword, $userDetails[0]->Password)) {
                            if ($newPassword === $confirmPassword) {
                                // Hash the new password
                                $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
                
                                // Update the password in the database
                                $user->updatePassword($UserID, $hashedPassword);
                
                                $_SESSION['success'] = "Password changed successfully.";
                                header('Location: ' . ROOT . '/Admin/adminprofile');
                                exit;
                            } else {
                                $_SESSION['error'] = "New password and confirm password do not match.";
                                header('Location: ' . ROOT . '/Admin/adminprofile');
                            }
                        } else {
                            $_SESSION['error'] = "Current password is incorrect.";
                            header('Location: ' . ROOT . '/Admin/adminprofile');
    
                        }
                    } else {
                        // Handle error
                        echo "Error updating password.";
                        $_SESSION['error'] = "Error updating password.";
                        header('Location: ' . ROOT . '/Admin/adminprofile');
    
                    }
                }
    
                $trainerModel = new Update_admin();
                $trainerModel->update($UserID, [
                    'UserName' => $username,
                    'Email' => $email
                ], 'UserID');
    
                // Update session values
                $_SESSION['USER']->UserName = $username;
                $_SESSION['USER']->Email = $email; 
    
                $trainer = new Trainer();
                $trainerID = $trainer->getTrainerIdByUserID($UserID);
                error_log("Trainer ID: " . $trainerID);
    
                $trainerInfo = $trainer->getTrainerInfo($trainerID);
                error_log("Trainer Info: " . print_r($trainerInfo, true));
    
                $imagePath = $trainerInfo[0]->Image;
                if(isset($_FILES['image']) && $_FILES['image']['error'] === 0 ){
                    $newImage = $trainer->uploadImage($_FILES['image']);
                    if($newImage){
                        if($imagePath){
                            $oldImagePath = $_SERVER['DOCUMENT_ROOT'] . 'Flexwell/public/' . $imagePath; 
                            if(file_exists($oldImagePath)){
                                unlink($oldImagePath);
                            }
                        }
                        $imagePath = $newImage;
                    }
                }
    
                $trainer->update($trainerID,[
                    'TrainerSpecialize' => $_POST['specializations'],
                    'Qualifications' => $_POST['qualifications'],
                    'Experience' => $_POST['experience'],
                    'Image' => $imagePath
                ],'TrainerID');
                
    
            redirect('Admin/admindash');
        }
    }
}