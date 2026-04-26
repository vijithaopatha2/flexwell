<?php

class Myplans
{
    use Controller;
    public function __construct()
    {
        $this->checkUserRole(5);
    }

    public function index()
    {
        if(empty($_SESSION['USER'])) {
            redirect('login');
        }

		$data = [];
        $data['username'] = $_SESSION['USER']->UserName;
        $data['userID'] = $_SESSION['USER']->UserID;

        $client = new Client();
        $clientResult = $client->getClientByUserID($data['userID']);
        
        if(!empty($clientResult)) {
            $data['clientID'] = $clientResult[0]->ClientID;
            
            // Get meal plan data
            $clientPlan = new ClientPlans();
            $clientPlanResult = $clientPlan->getClientPlanByClientID($data['clientID']);
			error_log("Client Plan Result: " . print_r($clientPlanResult, true));

        }
        error_log("Final data being passed to view: " . print_r($data, true));
        $this->view('client/myplans', $data);
    }
}