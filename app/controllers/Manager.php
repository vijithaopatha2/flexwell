<?php

/**
 * Manager class
 */
class Manager
{
    use Controller;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if user is logged in and has trainer role
        if (empty($_SESSION['USER']) || $_SESSION['USER']->RoleID != 2) {
            redirect('Logout');
            exit();
        }
    }


    public function index()
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $McMeeting = new McMeeting();
        $consultData = $McMeeting->getPendingMeetings();
        $data['meeting'] = $consultData;

        foreach($data['meeting'] as $meeting) {
            $meeting->Type = 'Consultation';
        }

        $Trainermeeting = new TrainerMeeting();
        $tMeetings = $Trainermeeting->getAllUpcomingMeetings();
        $data['tmeetings'] = $tMeetings;

        foreach($data['tmeetings'] as $tmeeting){
            $tmeeting->Type = 'Meeting';
        }
        $client = new Client();
        $data['totalClients'] = $client->getTotalClients();

        $subscription = new ClientSubscriptions();
        $data['activeSubscriptions'] = $subscription->getActiveSubscriptions();

        $trainer = new Trainer();
        $data['trainerUtilization'] = $trainer->getTrainerUtilization();


        $order = new Order();
        $revenue = $order->getMonthlyRevenue();
        $data['revenue'] = $revenue; 
        $data['recentOrders'] = $order->getRecentOrders();
        
        error_log("Data: " . print_r($data,true));

        $this->view('manager/dashboard', $data);
    }

    //manager profile
    public function managerprofile()
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $data['Email'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->Email;

        $this->view('manager/managerprofile', $data);
    }

    // update manager profile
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
                            header('Location: ' . ROOT . '/Manager/managerprofile');
                            exit;
                        } else {
                            $_SESSION['error'] = "New password and confirm password do not match.";
                            header('Location: ' . ROOT . '/Manager/managerprofile');
                        }
                    } else {
                        $_SESSION['error'] = "Current password is incorrect.";
                        header('Location: ' . ROOT . '/Manager/managerprofile');

                    }
                } else {
                    // Handle error
                    echo "Error updating password.";
                    $_SESSION['error'] = "Error updating password.";
                    header('Location: ' . ROOT . '/Manager/managerprofile');

                }
            }

            $trainerModel = new Update_manager();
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
            
            redirect('Manager/dashboard');
        }

    }


    public function join_request()
    {
        $joinus = new JoinusModel();
        $users = $joinus->getAll();

        $data['users'] = $users;
        $data['username'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;

        $this->view('manager/join_request', $data);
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

        header('Location: ' . ROOT . '/Manager/join_request');
        exit();
    }



    public function meeting_request()
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $meeting = new TrainerMeeting();
        $meetings = $meeting->getAllUpcomingMeetings();
        $data['meetings'] = $meetings;

        $this->view('manager/meetings', $data);
    }


    public function consultation_request()
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $meeting = new McMeeting();
        $consultations = $meeting->getPendingMeetings();
        $data['consultations'] = $consultations;

        $this->view('manager/consultations', $data);
    }

    public function consultation_availability()
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;

        $this->view('manager/consultation_availability', $data);
    }

    public function orders()
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;

        $orderModel = new Order();
        $package = new ClientPackages();
        $packages = $package->getAll();
        $data['packages'] = $packages;

        // Get filters from GET parameters
        $filters = [
            'start_date' => $_GET['start_date'] ?? null,
            'end_date' => $_GET['end_date'] ?? null,
            'package_type' => $_GET['package_type'] ?? null,
        ];

        // Pagination
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        // Fetch filtered and paginated orders
        $orders = $orderModel->getFilteredOrders($filters, $limit, $offset);
        
        $totalOrders = $orderModel->getTotalOrders($filters);
        $totalRevenue = $orderModel->getTotalRevenue($filters);
        $avgOrderValue = $orderModel->getAverageOrderValue($filters);
        $newSubscriptions = $orderModel->getNewSubscriptions($filters);
        $totalOrdersLastMonth = $orderModel->getTotalOrdersLastMonth();
        $totalRevenueLastMonth = $orderModel->getTotalRevenueLastMonth();
        $avgOrderValueLastMonth = $orderModel->getAverageOrderValueLastMonth();
        $newSubscriptionsLastMonth = $orderModel->getNewSubscriptionsLastMonth();

        // Pass data to the view
        $data['orders'] = $orders;
        $data['currentPage'] = $page;
        $data['totalOrders'] = $totalOrders;
        $data['totalOrdersChange'] = $this->calculatePercentageChange($totalOrdersLastMonth, $totalOrders);

        $data['totalRevenue'] = $totalRevenue;
        $data['totalRevenueChange'] = $this->calculatePercentageChange($totalRevenueLastMonth, $totalRevenue);

        $data['avgOrderValue'] = $avgOrderValue;
        $data['avgOrderValueChange'] = $this->calculatePercentageChange($avgOrderValueLastMonth, $avgOrderValue);

        $data['newSubscriptions'] = $newSubscriptions;
        $data['newSubscriptionsChange'] = $this->calculatePercentageChange($newSubscriptionsLastMonth, $newSubscriptions);


        $this->view('manager/orders', $data);
    }

    private function calculatePercentageChange($lastMonth, $currentMonth)
{
    if ($lastMonth == 0) {
        return $currentMonth > 0 ? 100 : 0; // Avoid division by zero
    }
    return (($currentMonth - $lastMonth) / $lastMonth) * 100;
}

    public function approveMeeting($meeting_id)
    {
        $meeting = new RequestMeeting();

        $meeting->approveMeeting($meeting_id);

        header("Location: " . ROOT . "/Manager/meeting_request");
        exit();
    }

    public function cancelMeeting($meeting_id)
    {
        $meeting = new RequestMeeting();

        $meeting->cancelMeeting($meeting_id);

        header("Location: " . ROOT . "/Manager/meeting_request");
        exit();
    }

    public function Reports()
    {
        // Load the admin reports view
        $this->view('manager/reports');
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
        $this->view('manager/usersreport',$data);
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
        $this->view('manager/usersreport',$data);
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
        $this->view('manager/usersreport',$data);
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
        $this->view('manager/usersreport',$data);
}
}
