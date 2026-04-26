<?php 
class Diet
{
	use Controller;

	public function index()
	{

        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';
		$data = [];
        $data['username'] = $_SESSION['USER']->UserName;
        $data['userID'] = $_SESSION['USER']->UserID;

        $client = new Client();
        $clientResult = $client->getClientByUserID($data['userID']);
        
        if(!empty($clientResult)) {
            $data['clientID'] = $clientResult[0]->ClientID;
            
            // Get meal plan data
            $clientPlan = new ClientPlans();
            $clientPlanResult = $clientPlan->getActiveClientMealPlanByClientID($data['clientID']);
			error_log("Client Meal Plan Result: " . print_r($clientPlanResult, true));

            if(!empty($clientPlanResult)) {
                $clientPlanID = $clientPlanResult[0]->PlanID;
                $planName = $clientPlanResult[0]->PlanName;
                $status = $clientPlanResult[0]->Status;
                $startDate = $clientPlanResult[0]->StartDate;
                $endDate = $clientPlanResult[0]->EndDate;
                $planDescription = $clientPlanResult[0]->Description;
                $trainerID = $clientPlanResult[0]->TrainerID;
                $data['trainerID'] = $trainerID;
				$data['planID'] = $clientPlanID;
                $data['planName'] = $planName;
                $data['status'] = $status;
                $data['planDescription'] = $planDescription;
				error_log("Client Plan ID: " . print_r($clientPlanID, true));

                if (!empty($startDate) && !empty($endDate)) {
                    
                        $start = new DateTime($startDate);
                        $end = new DateTime($endDate);
                        $now = new DateTime();
                        
                        $data['StartDate'] = $start->format('Y-m-d');
                        $data['EndDate'] = $end->format('Y-m-d');
                        $interval = $start->diff($now);
                        $duration = $start->diff($end);
                        $data['duration'] = $duration->days;
                        $data['days_since_start'] = $interval->days;
                        
                        error_log("Days since start: " . $data['days_since_start']);
                        error_log("Duration: " . $data['duration']);
                        error_log("Start Date: " . $data['StartDate']);
                        error_log("End Date: " . $data['EndDate']);
                        error_log("Current Date: " . $now->format('Y-m-d'));
                }

                $packages = new ClientPackages();
                $clientPackageID = $clientPlanResult[0]->PackageID;
                $data['clientpackageName'] = $packages->getPackageByID($clientPackageID);
                error_log("Client Package Name: " . print_r($data['clientpackageName'], true));
                error_log("Client Package ID: " . print_r($clientPackageID, true));
                
                // Get meal plan instructions
                $clientPlanInstrucs = new ClientPlanInstrucs();
                $data['clientPlanInstrucs'] = $clientPlanInstrucs->getClientPlanInstrucsByClientPlanID($clientPlanID);
                $data['normalInstructs'] = $clientPlanInstrucs->getInstructsOnStatus($clientPlanID, 'Normal');
                $data['importantInstructs'] = $clientPlanInstrucs->getInstructsOnStatus($clientPlanID, 'Important');
                error_log("Client Plan Instructions: " . print_r($data['clientPlanInstrucs'], true));
                error_log("Client Plan Normal Instructions: " . print_r($data['normalInstructs'], true));
                error_log("Client Plan Important Instructions: " . print_r($data['importantInstructs'], true));
                
                // Get client meals
                $clientMeals = new ClientMeals();
                $clientMealsList = $clientMeals->getClientMealsByClientPlanID($clientPlanID);
				error_log("Client Meals List: " . print_r($clientMealsList, true));

                // Get desserts
                $clientDesserts = new ClientDesserts();
                $clientDessertsList = $clientDesserts->getClientDessertsByClientPlanID($clientPlanID);
                error_log("Client Desserts list". print_r($clientDessertsList,true));

                $clientDietGoal = new ClientDietGoals();
                $clientDietGoalList = $clientDietGoal->getDietGoalsByClientPlanID($clientPlanID);
                error_log("Client Diet Goal List: " . print_r($clientDietGoalList, true));
                $data['clientDietGoals'] = $clientDietGoalList[0];

                // Get full meal details
                if(!empty($clientMealsList) || !empty($clientDessertsList)) {
                    $meal = new Meal();
                    $mealtimes = new MealTimes();
                    $dessert = new Desserts();
                    $data['mealsByTime'] = [];
                
                    foreach($clientMealsList as $clientMeal) {
                        $mealDetails = $meal->getMealByID($clientMeal->MealID);
                        $mealTime = $mealtimes->getMealTimeByID($clientMeal->MealtimeID);

                
                        if(!empty($mealDetails) && !empty($mealTime)) {
                            $mealWithTime = $mealDetails[0];
                            $timeID = $mealTime[0]->MealTimeID;
                            
                            // Initialize array for this mealtime if it doesn't exist
                            if(!isset($data['mealsByTime'][$timeID])) {
                                $data['mealsByTime'][$timeID] = [
                                    'timeInfo' => [
                                        'name' => $mealTime[0]->MealTime,
                                        'description' => $mealTime[0]->MealTimeDescription
                                    ],
                                    'meals' => []
                                ];
                            }
                            
                            // Add meal to appropriate mealtime group
                            $data['mealsByTime'][$timeID]['meals'][] = $mealWithTime;
                        }
                    }

                    foreach($clientDessertsList as $clientDessert){
                        $dessertDetails = $dessert->getDessertByID($clientDessert->DessertID);
                        $mealTime = $mealtimes->getMealTimeByID($clientDessert->MealtimeID);

                        if(!empty($dessertDetails) && !empty($mealTime)){
                            $dessertWithTime = $dessertDetails[0];
                            $timeID = $mealTime[0]-> MealTimeID;

                            if(!isset($data['mealsByTime'][$timeID])) {
                                $data['mealsByTime'][$timeID] = [
                                    'timeInfo' => [
                                        'name' => $mealTime[0]->MealTime,
                                        'description' => $mealTime[0]->MealTimeDescription
                                    ],
                                    'meals' => []
                                ];
                            }
                
                            // Add type identifier to distinguish desserts from regular meals
                            $dessertWithTime->isDessert = true;
                            // Add dessert to appropriate mealtime group
                            $data['mealsByTime'][$timeID]['meals'][] = $dessertWithTime;

                        }
                    }
                    
                    // Sort by mealtime ID
                    ksort($data['mealsByTime']);

                    error_log("Meals by Time: " . print_r($data, true));
                }

                // Replace the logging section in the index method:
                $clientDietLog = new ClientDietLogs();
                $todayLogs = $clientDietLog->getTodayLogs($data['clientID']);
                $data['loggedMeals'] = array();
                $data['loggedDesserts'] = array();

                if(!empty($todayLogs)) {
                    foreach($todayLogs as $log) {
                        if($log->IsDessert) {
                            $data['loggedDesserts'][] = $log->DessertID;
                        } else {
                            $data['loggedMeals'][] = $log->MealID;
                        }
                    }
                }
            }
        }

		$this->view('Client/diet-plans',$data);
	}

    public function DietLog($clientID, $mealID,$planID, $type=null){
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $data = [];
        $data['username'] = $_SESSION['USER']->UserName;
        $data['userID'] = $_SESSION['USER']->UserID;
        if($type === null) {
            error_log("Item type not specified for logging");
            redirect("Myplans");
            return;
        }
         
        $isDessert = ($type === 'dessert');
    
        // Verify the item exists in the correct table
        if($isDessert) {
            $dessert = new Desserts();
            $item = $dessert->getDessertByID($mealID);
            if(empty($item)) {
                error_log("Dessert not found: " . $mealID);
                redirect("Myplans");
                return;
            }else{
                $Data=[
                    'ClientID'=>$clientID,
                    'PlanID' => $planID,
                    'DessertID' => $mealID,
                    'LogDate'=> date('Y-m-d H:i:s'),
                    'IsCompleted'=> 1,
                    'IsDessert' => $isDessert ? 1 : 0
                ];
                $clientDietLog = new ClientDietLogs();
                $clientDietLog->addDietLog($Data);
                redirect("Myplans");
            }
        } else {
            $meal = new Meal();
            $item = $meal->getMealByID($mealID);
            if(empty($item)) {
                error_log("Meal not found: " . $mealID);
                redirect("Myplans");
                return;
            }else{
                $Data=[
                    'ClientID'=>$clientID,
                    'PlanID' => $planID,
                    'MealID' => $mealID,
                    'LogDate'=> date('Y-m-d H:i:s'),
                    'IsCompleted'=> 1,
                    'IsDessert' => $isDessert ? 1 : 0
                ];
                $clientDietLog = new ClientDietLogs();
                $clientDietLog->addDietLog($Data);
                redirect("Myplans");
            }
        }
    }

}