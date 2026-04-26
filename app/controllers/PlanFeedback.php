<?php
 class PlanFeedback{
     use Controller;
 
     public function index()
     {
         $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';
         $planFeedback = new PlanFeedbacks(); 
         $data['feedbacks'] = $planFeedback->getAllFeedback();
         $this->view('admin/planfeedback', $data);
     }
     public function create($planID, $trainerID, $clientID)
     {
         $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';
         $data['planID'] = htmlspecialchars($planID);
         $data['trainerID'] = htmlspecialchars($trainerID);
         $data['clientID'] = htmlspecialchars($clientID);
 
         if ($_SERVER['REQUEST_METHOD'] == 'POST') {
             $planFeedback = new PlanFeedbacks(); 
 
             $data = [
                 'PlanID' => $data['planID'],
                 'TrainerID' => $data['trainerID'],
                 'ClientID' => $data['clientID'],
                 'FeedbackContent' => ($_POST['feedbackcontent']),
                 'FeedbackDate' => date('Y-m-d H:i:s'),
                 'Rating' => intval($_POST['rating'])
             ];
 
             if ($planFeedback->createFeedback($data)) {
                 $_SESSION['success'] = "Feedback created successfully!";
             } else {
                 $_SESSION['error'] = "Failed to create feedback!";
             }
             redirect('Myplans'); // Redirect to the feedback list page
         }
     }
     public function getFeedbacks() {
         $planFeedback = new PlanFeedbacks();
         $feedbacks = $planFeedback->getAllFeedback(); // Fetch from database
         header('Content-Type: application/json');
         echo json_encode($feedbacks);
         exit;
     }
     // Define any relationships or validation rules here if needed
 }