<?php 
class TrainerController
{
    use Controller;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if user is logged in and has trainer role
        if(empty($_SESSION['USER']) || $_SESSION['USER']->RoleID != 3) {
            redirect('Login');
            exit();
        }
    }

    public function index()
    {
        $this->checkUserRole(3); 
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $data['UserID'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserID;

        $clientPlan = new ClientPlans();
        $trainer = new Trainer;
        $trainerID = $trainer->getTrainerIdByUserID($data['UserID']);
        $trainerInfo = $trainer->getTrainerInfo($trainerID);
        $data['Image'] = $trainerInfo[0]->Image;
        error_log("Image: " . $data['Image']);

        $trainerMeeting = new TrainerMeeting();
        $upcomingMeetings = $trainerMeeting->getUpcomingMeetingsForTrainer($trainerID);

        $data['upcomingMeetings'] = $upcomingMeetings;


        $currentMonth = date('m');
        $currentYear = date('Y');
        $previousMonth = $currentMonth - 1;
        $previousYear = $currentYear;

        // Handle year transition (e.g., January to December)
        if ($previousMonth == 0) {
            $previousMonth = 12;
            $previousYear -= 1;
        }

        if ($previousMonth == 0) {
            $previousMonth = 12;
            $previousYear -= 1;
        }

        // Active Clients
        $currentActiveClients = $clientPlan->getActiveClientsCountByMonth($trainerID, $currentMonth, $currentYear);
        $previousActiveClients = $clientPlan->getActiveClientsCountByMonth($trainerID, $previousMonth, $previousYear);
        $data['countActiveClients'] = $currentActiveClients;
        $data['percentageChangeClients'] = $this->calculatePercentageChange($currentActiveClients, $previousActiveClients);

        // Active Workout Plans
        $currentWorkoutPlans = $clientPlan->getActiveWorkoutPlansCountByMonth($trainerID, $currentMonth, $currentYear);
        $previousWorkoutPlans = $clientPlan->getActiveWorkoutPlansCountByMonth($trainerID, $previousMonth, $previousYear);
        $data['countWorkoutPlans'] = $currentWorkoutPlans;
        $data['percentageChangeWorkoutPlans'] = $this->calculatePercentageChange($currentWorkoutPlans, $previousWorkoutPlans);

        // Active Diet Plans
        $currentDietPlans = $clientPlan->getActiveDietPlansCountByMonth($trainerID, $currentMonth, $currentYear);
        $previousDietPlans = $clientPlan->getActiveDietPlansCountByMonth($trainerID, $previousMonth, $previousYear);
        $data['countDietPlans'] = $currentDietPlans;
        $data['percentageChangeDietPlans'] = $this->calculatePercentageChange($currentDietPlans, $previousDietPlans);

        $this->view('trainer/dashboard', $data);
    }

    private function calculatePercentageChange($current, $previous)
    {
        if ($previous > 0) {
            return round((($current - $previous) / $previous) * 100, 2);
        } else {
            return $current > 0 ? 100 : 0; // Handle division by zero
        }
    }

    public function clients()
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $data['UserID'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserID;
        
        $trainer = new Trainer;
        $trainerID = $trainer->getTrainerIdByUserID($data['UserID']);
        $trainerInfo = $trainer->getTrainerInfo($trainerID);
        $data['Image'] = $trainerInfo[0]->Image;
        error_log("Image: " . $data['Image']);
        $clientPlan = new ClientPlans;
        $client  = new Client;
        $user = new User;

        // Get trainer ID
        $trainerID = $trainer->getTrainerIdByUserID($data['UserID']);
        error_log("trainer ID : " . $trainerID);
        if (!$trainerID) {
            error_log("No trainer ID found for user ID: " . $data['UserID']);
            $this->view('trainer/clients', ['error' => 'Trainer not found']);
            return;
        }

        $data['trainerID'] = $trainerID;
        $data['myClients'] = [];
        $assignment = new Assignments();

        $clientsList = $assignment->getClientsByTrainer($trainerID);
        error_log("Clients List: " . print_r($clientsList, true));


        if (!empty($clientsList)) {
            foreach ($clientsList as $clientInfo) {
                error_log("Processing client ID: " . $clientInfo->ClientID);
                $clientUserID = $client->getUserIDByClientID((int)$clientInfo->ClientID);
                error_log("Client user ID: " . print_r($clientUserID, true));
                // Get client email for each client
                $userInfo = $client->getInfoByUserID((int)$clientUserID[0]->UserID);
                error_log("Client user data: " . print_r($userInfo[0], true));
                $clientInfos = $client->getClientInfo((int)$clientInfo->ClientID);
                error_log("Client info data: " . print_r($clientInfos, true));

                $email = (!empty($clientEmail) && !empty($clientEmail[0]->Email)) 
                        ? $clientEmail[0]->Email 
                        : 'No email';

                // Add client info to myClients array
                $data['myClients'][] = [
                    'clientID' => $clientInfo->ClientID,
                    'email' => $userInfo[0]->Email,
                    'name' => $userInfo[0]->UserName,
                    'start_date' => $userInfo[0]->StartDate,
                    'dob' => $userInfo[0]->DOB,
                    'phone' => $clientInfos[0]->CliContactNo,
                    'gender' => $clientInfos[0]->Gender
                ];
            }
        }
        error_log("Clients data: " . print_r($data['myClients'], true));

        $this->view('trainer/clients', $data);
    } 

    public function new_workout_plan()
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $data['UserID'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserID;
        
        error_log("User ID: " . $data['UserID']);
        error_log("Request Method: " . $_SERVER['REQUEST_METHOD']);
        error_log("POST Data: " . print_r($_POST, true));
        $trainerIm = new Trainer;
        $trainerID = $trainerIm->getTrainerIdByUserID($data['UserID']);
        $trainerInfo = $trainerIm->getTrainerInfo($trainerID);
        $data['Image'] = $trainerInfo[0]->Image;
        error_log("Image: " . $data['Image']);


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            error_log("POST data received: " . print_r($_POST, true)); 

            $workoutData = json_decode($_POST['workoutData'], true);
            error_log("Decoded workout data: " . print_r($workoutData, true));

            $packageDetails = new ClientSubscriptions();
            $activePackage = $packageDetails->getActivePackageByClient($_POST['clientID']);
            $packageID = $activePackage[0]->PackageID;
            error_log("Package ID: " . $packageID);
            error_log("Active Package: " . print_r($activePackage, true));

            $trainer = new Trainer;
            $trainerID = $trainer->getTrainerIdByUserID($data['UserID']);
            error_log("trainer ID : " . $trainerID);

            $planData = [
                'PlanName' => $_POST['planTitle'] ?? null,
                'StartDate' => $_POST['startDate'],
                'EndDate' => $_POST['endDate'],
                'Level' => $_POST['planLevel'] ?? 'Beginner',
                'PlanType' => 'Workout',
                'PackageID' => (int)$packageID,
                'TrainerID' => $trainerID,
                'ClientID' => $_POST['clientID'],
                'CreatedDate' => date('Y-m-d H:i:s'),
                'UpdatedDate' => date('Y-m-d H:i:s'),
                'Description' => $_POST['planNotes'] ?? null,
                'Status' => 'Active',
                'RoutineExample' => $_POST['routineExample'] ?? null
            ];
            error_log("Plan Data: " . print_r($planData, true));
            $clientPlan = new ClientPlans();
            $clientPlan->create($planData);
            error_log("Plan created successfully");

            $newPlan = $clientPlan->first([
                'PlanName' => $_POST['planTitle'],
                'StartDate' => $_POST['startDate'],
                'EndDate' => $_POST['endDate'],
                'Level' => $_POST['planLevel'],
                'TrainerID' => $trainerID,
                'PackageID' => $activePackage[0]->PackageID,
                'ClientID' => $_POST['clientID'],
                'Status' => 'Active'
            ]);
            error_log("New Plan: " . print_r($newPlan, true));
            $planID = $newPlan->PlanID;
            error_log("New Plan ID: " . $planID);

            // 2. Create categories
            $categoryModel = new ClientWorkoutCategories();
            foreach ($workoutData['categories'] as $category) {
                $categoryData = [
                    'ClientPlanID' => $planID,
                    'Name' => $category['name'] ?? null,
                    'Frequency' => $category['frequency'] ?? null
                ];
                $categoryModel->create($categoryData);
                $query = "SELECT CategoryID FROM ClientWorkoutCategories WHERE ClientPlanID = :planID AND Name = :name ORDER BY CategoryID DESC LIMIT 1";
                $result = $categoryModel->query($query, [
                    'planID' => $planID,
                    'name' => $category['name']
                ]);
                $categoryID = $result[0]->CategoryID;

                // 3. Create sections for each category
                $sectionModel = new ClientWorkoutSections();
                foreach ($category['sections'] as $section) {
                    $sectionData = [
                        'ClientPlanID' => $planID,
                        'CategoryID' => $categoryID,
                        'Name' => $section['name'] ?? null,
                        'Description' => $section['description'] ?? null
                    ];
                    $sectionModel->create($sectionData);
                    $newSection = $sectionModel->first([
                        'ClientPlanID' => $planID,
                        'CategoryID' => $categoryID,
                        'Name' => $section['name']
                    ]); 
                    error_log("New Section: " . print_r($newSection, true));
                    $sectionID = $newSection->SectionID;

                    // 4. Create exercises for each section
                    $exerciseModel = new ClientWorkoutExercises();
                    foreach ($section['exercises'] as $exercise) {
                        $exerciseData = [
                            'ClientExerciseID' =>$exercise['exerciseId'] ?? null,
                            'ClientPlanID' => $planID,
                            'SectionID' => $sectionID,
                            'Name' => $exercise['name'] ?? null,
                            'Sets' => !empty($exercise['sets']) ? (int)$exercise['sets'] : 0,
                            'Reps' => !empty($exercise['reps']) ? (int)$exercise['reps'] : 0,
                            'Duration' => $exercise['duration'] ?? null,
                            'RestTime' => $exercise['restTime'] ?? null,
                            'Notes' => $exercise['notes'] ?? null
                        ];
                        error_log("Exercise Data: " . print_r($exerciseData, true));
                        $exerciseModel->create($exerciseData);
                    }
                }
            }

            // 5. Create notes
            $noteModel = new ClientWorkoutNotes();
            foreach ($workoutData['notes'] as $note) {
                $noteData = [
                    'ClientPlanID' => $planID,
                    'Content' => $note['content'] ?? null
                ];
                $noteModel->create($noteData);
            }
            redirect('TrainerController/clientprofile/' . $_POST['clientID']);
            return;

        } else {
            $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
            
            // Get exercises for dropdown
            $exerciseModel = new ClientWorkoutExercises();
            $data['exercises'] = $exerciseModel->getExercisesForDropdown();
            
            $this->view('trainer/create_workout_plan', $data);
        }
    }

    public function new_diet_plan()
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $data['UserID'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserID;
        $trainerIm = new Trainer;
        $trainerID = $trainerIm->getTrainerIdByUserID($data['UserID']);
        $trainerInfo = $trainerIm->getTrainerInfo($trainerID);
        $data['Image'] = $trainerInfo[0]->Image;
        error_log("Image: " . $data['Image']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Set JSON header
            header('Content-Type: application/json');
            
            try {
                // Log the incoming data for debugging
                error_log("POST data: " . print_r($_POST, true));
                
                $packageDetails = new ClientSubscriptions();
                $activePackage = $packageDetails->getActivePackageByClient($_POST['clientID']);
                $packageID = $activePackage[0]->PackageID;
                error_log("Package ID: " . $packageID);
                error_log("Active Package: " . print_r($activePackage, true));
                $trainer = new Trainer;
                $trainerID = $trainer->getTrainerIdByUserID($data['UserID']);
                error_log("trainer ID : " . $trainerID);

                // Parse the JSON strings from FormData
                $mealTimeData = json_decode($_POST['mealTimeData'], true);
                $notes = json_decode($_POST['notes'], true);

                $planData = [
                    'PlanName' => $_POST['planName'] ?? null,
                    'StartDate' => $_POST['startDate'],
                    'EndDate' => $_POST['endDate'],
                    'Level' => 'Beginner',
                    'PlanType' => 'Diet',
                    'PackageID' => (int)$packageID,
                    'TrainerID' => $trainerID,
                    'ClientID' => $_POST['clientID'],
                    'CreatedDate' => date('Y-m-d H:i:s'),
                    'UpdatedDate' => date('Y-m-d H:i:s'),
                    'Description' => $_POST['planNotes'] ?? null,
                    'Status' => 'Active',
                    'RoutineExample' => $_POST['routineExample'] ?? null
                ];
                $clientPlan = new ClientPlans();
                $clientPlan->create($planData);
                error_log("Plan created successfully");

                $newPlan = $clientPlan->first([
                    'PlanName' => $_POST['planName'],
                    'StartDate' => $_POST['startDate'],
                    'EndDate' => $_POST['endDate'],
                    'Level' => 'Beginner',
                    'TrainerID' => $trainerID,
                    'PackageID' => (int)$packageID,
                    'ClientID' => $_POST['clientID'],
                    'Status' => 'Active'
                ]);
                error_log("New Plan: " . print_r($newPlan, true));
                $planID = $newPlan->PlanID;
                error_log("New Plan ID: " . $planID);

                $goalData = [
                    'ClientPlanID'=> $planID,
                    'MealPDay' => $_POST['mpd'],
                    'Calories' => $_POST['cals'],
                    'Protein' => $_POST['protein'],
                    'Carbs' => $_POST['carbs'],
                    'Fat' => $_POST['fat']
                ];

                $planGoals = new ClientDietGoals();
                $planGoals->create($goalData);

                $mealTimeData = json_decode($_POST['mealTimeData'], true);
                error_log("Meal Time Data: " . print_r($mealTimeData, true));

                if($mealTimeData){
                    $clientMeals = new ClientMeals();
                    $clientDesserts = new ClientDesserts();

                    foreach($mealTimeData as $mealTime){
                        $mealTimeID = $mealTime['mealtime_id'];

                        if(!empty($mealTime['meal_ids'])){
                            foreach($mealTime['meal_ids'] as $meal){
                                $mealData = [
                                    'ClientPlanID' => $planID,
                                    'MealID' => $meal['id'],
                                    'MealTimeID' => $mealTimeID
                                ];
                                error_log("Inserting meal data: " . print_r($mealData, true));
                                $clientMeals->create($mealData);
                            }
                        }

                        if(!empty($mealTime['dessert_ids'])){
                            foreach($mealTime['dessert_ids'] as $dessert){
                                $dessertData = [
                                    'ClientPlanID' => $planID,
                                    'DessertID' => $dessert['id'],
                                    'MealTimeID' => $mealTimeID
                                ];
                                error_log("Inserting dessert data: " . print_r($dessertData, true));
                                $clientDesserts->create($dessertData);
                            }
                        }
                    }
                }

                // Handle notes
                $notes = json_decode($_POST['notes'], true);
                error_log("Notes Data: " . print_r($notes, true));
                if($notes){
                    $clientNotes = new ClientPlanInstrucs();
                    $instrucNo = 1;
                    foreach($notes as $note){
                        $noteData = [
                            'ClientPlanID' => $planID,
                            'InstrucStatus' =>'Normal',
                            'InstrucNo' => $instrucNo++,
                            'InstrucText' => $note['content']
                        ];
                        error_log("Inserting note data: " . print_r($noteData, true));
                        $clientNotes->create($noteData);
                    }
                }
                
                // Your data processing logic here
                // ...
                
                // Send success response
                echo json_encode([
                    'success' => true,
                    'message' => 'Diet plan saved successfully'
                ]);
                return;
                
            } catch (Exception $e) {
                error_log("Error in new_diet_plan: " . $e->getMessage());
                echo json_encode([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
                return;
            }
        }
        else{
            $meal = new Meal();
            $dessert = new Desserts();
            $mealtimes = new MealTimes();

            $data['meals'] = array_map(function($meal) {
                return [
                    'id' => $meal->MealID,
                    'name' => $meal->MealName
                ];
            }, $meal->findAll());

            $data['desserts'] = array_map(function($dessert) {
                return [
                    'id' => $dessert->DessertID,
                    'name' => $dessert->DessertName
                ];
            }, $dessert->getAll());

            $data['mealtimes'] = array_map(function($mealtime) {
                return [
                    'id' => $mealtime->MealTimeID,
                    'name' => $mealtime->MealTime
                ];
            }, $mealtimes->getAllMealTimes());

            error_log("Meals: " . print_r($data['meals'], true));
            error_log("Desserts: " . print_r($data['desserts'], true));
            error_log("Meal Times: " . print_r($data['mealtimes'], true));

        }

        $this->view('trainer/create_diet_plan', $data);
    }

    public function current_workout_plan($planID,$clientID)
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;

        $data['ClientID'] = $clientID;
        $data['PlanID'] = $planID;
        $clientPlan = new ClientPlans();
        $planDetails = $clientPlan->getPlanByPlanID($planID);
        $clientWorkoutNotes = new ClientWorkoutNotes();
        $clientWorkoutNotes = $clientWorkoutNotes->getNotesByPlanID($planID);
        $clientWorkoutCategories = new ClientWorkoutCategories();
        $clientWorkoutCategories = $clientWorkoutCategories->getCategoriesByPlanID($planID);
        $trainer = new Trainer;
        $trainerID = $trainer->getTrainerIdByUserID($data['UserID']);
        $trainerInfo = $trainer->getTrainerInfo($trainerID);
        $data['Image'] = $trainerInfo[0]->Image;
        error_log("Image: " . $data['Image']);

        if(!empty($planDetails[0]->StartDate) && !empty($planDetails[0]->EndDate)){
            $start = new DateTime($planDetails[0]->StartDate);
            $end = new DateTime($planDetails[0]->EndDate);
            $now = new DateTime();

            $daysSinceStart = ($start->diff($now))->days;
            $duration = ($start->diff($end))->days;
            $durationWeeks = ceil($duration/7);

        }
        $data['PlanName'] = $planDetails[0]->PlanName;
        $data['Status'] = $planDetails[0]->Status;
        $data['StartDate'] = $planDetails[0]->StartDate;
        $data['EndDate'] = $planDetails[0]->EndDate;
        $data['Duration'] = $durationWeeks;
        $data['DaysSinceStart'] = $daysSinceStart;
        $data['Level'] = $planDetails[0]->Level; 
        $data['Description'] = $planDetails[0]->Description;
        $data['RoutineExample'] = $planDetails[0]->RoutineExample;
        $data['WorkoutNotes'] = $clientWorkoutNotes;
        $data['WorkoutCategories'] = $clientWorkoutCategories;

        if(!empty($clientWorkoutCategories)){
            $clientWorkoutSection = new ClientWorkoutSections();
            foreach($clientWorkoutCategories as $category){
                $category->WorkoutSections = $clientWorkoutSection->getSectionByCategoryID($category->CategoryID, $planID);
                foreach($category->WorkoutSections as $section){
                    $clientWorkoutExercise = new ClientWorkoutExercises();
                    $section->WorkoutExercises = $clientWorkoutExercise->getPlanExerciseBySectionID($section->SectionID,$planID);
                }
            }
        }
        error_log("Data Details: " . print_r($data,true));

        $this->view('trainer/current_workout_plan', $data);
    }

    public function previous_workout_plan($planID,$clientID)
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $trainer = new Trainer;
        $trainerID = $trainer->getTrainerIdByUserID($data['UserID']);
        $trainerInfo = $trainer->getTrainerInfo($trainerID);
        $data['Image'] = $trainerInfo[0]->Image;
        error_log("Image: " . $data['Image']);

        $data['ClientID'] = $clientID;
        $data['PlanID'] = $planID;
        $clientPlan = new ClientPlans();
        $planDetails = $clientPlan->getPlanByPlanID($planID);
        $clientWorkoutNotes = new ClientWorkoutNotes();
        $clientWorkoutNotes = $clientWorkoutNotes->getNotesByPlanID($planID);
        $clientWorkoutCategories = new ClientWorkoutCategories();
        $clientWorkoutCategories = $clientWorkoutCategories->getCategoriesByPlanID($planID);

        if(!empty($planDetails[0]->StartDate) && !empty($planDetails[0]->EndDate)){
            $start = new DateTime($planDetails[0]->StartDate);
            $end = new DateTime($planDetails[0]->EndDate);
            $now = new DateTime();

            $daysSinceStart = ($start->diff($now))->days;
            $duration = ($start->diff($end))->days;
            $durationWeeks = ceil($duration/7);

        }
        $data['PlanName'] = $planDetails[0]->PlanName;
        $data['Status'] = $planDetails[0]->Status;
        $data['StartDate'] = $planDetails[0]->StartDate;
        $data['EndDate'] = $planDetails[0]->EndDate;
        $data['Duration'] = $durationWeeks;
        $data['DaysSinceStart'] = $daysSinceStart;
        $data['Level'] = $planDetails[0]->Level; 
        $data['Description'] = $planDetails[0]->Description;
        $data['RoutineExample'] = $planDetails[0]->RoutineExample;
        $data['FinalNote'] = $planDetails[0]->FinalNote;
        $data['WorkoutNotes'] = $clientWorkoutNotes;
        $data['WorkoutCategories'] = $clientWorkoutCategories;

        if(!empty($clientWorkoutCategories)){
            $clientWorkoutSection = new ClientWorkoutSections();
            foreach($clientWorkoutCategories as $category){
                $category->WorkoutSections = $clientWorkoutSection->getSectionByCategoryID($category->CategoryID, $planID);
                foreach($category->WorkoutSections as $section){
                    $clientWorkoutExercise = new ClientWorkoutExercises();
                    $section->WorkoutExercises = $clientWorkoutExercise->getPlanExerciseBySectionID($section->SectionID,$planID);
                }
            }
        }
        error_log("Data Details: " . print_r($data,true));
 
        $this->view('trainer/previous_workout_plan', $data);
    }

    public function current_diet_plan($planID,$clientID)
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $trainer = new Trainer;
        $trainerID = $trainer->getTrainerIdByUserID($data['UserID']);
        $trainerInfo = $trainer->getTrainerInfo($trainerID);
        $data['Image'] = $trainerInfo[0]->Image;
        error_log("Image: " . $data['Image']);
        $clientPlan = new ClientPlans();
        $planDetails = $clientPlan->getPlanByPlanID($planID);

        $dietGoal = new ClientDietGoals();
        $dietGoals = $dietGoal->getDietGoalsByClientPlanID($planID);

        $clientMeal = new ClientMeals();
        $clientMeals = $clientMeal->getClientMealsByClientPlanID($planID);

        $clientDessert = new ClientDesserts();
        $clientDesserts = $clientDessert->getClientDessertsByClientPlanID($planID);

        error_log("Client Meals: " . print_r($clientMeals,true));
        error_log("Client Desserts: " . print_r($clientDesserts,true));

        if(!empty($planDetails[0]->StartDate) && !empty($planDetails[0]->EndDate)){
            $start = new DateTime($planDetails[0]->StartDate);
            $end = new DateTime($planDetails[0]->EndDate);
            $now = new DateTime();

            $daysSinceStart = ($start->diff($now))->days;
            $duration = ($start->diff($end))->days;
            $durationWeeks = ceil($duration/7);

        }

        // Get full meal details
        if(!empty($clientMeals) || !empty($clientDesserts)) {
            $meal = new Meal();
            $mealtimes = new MealTimes();
            $dessert = new Desserts();
            $data['MealsByTime'] = [];
        
            foreach($clientMeals as $clientMeal) {
                $mealDetails = $meal->getMealByID($clientMeal->MealID);
                $mealTime = $mealtimes->getMealTimeByID($clientMeal->MealtimeID);   

        
                if(!empty($mealDetails) && !empty($mealTime)) {
                    $mealWithTime = $mealDetails[0];
                    $timeID = $mealTime[0]->MealTimeID;
                    
                    // Initialize array for this mealtime if it doesn't exist
                    if(!isset($data['MealsByTime'][$timeID])) {
                        $data['MealsByTime'][$timeID] = [
                            'timeInfo' => [
                                'name' => $mealTime[0]->MealTime,
                                'description' => $mealTime[0]->MealTimeDescription
                            ],
                            'meals' => []
                        ];
                    }
                    
                    // Add meal to appropriate mealtime group
                    $data['MealsByTime'][$timeID]['meals'][] = $mealWithTime;
                }
            }

            foreach($clientDesserts as $clientDessert){
                $dessertDetails = $dessert->getDessertByID($clientDessert->DessertID);
                $mealTime = $mealtimes->getMealTimeByID($clientMeal->MealtimeID);

                if(!empty($dessertDetails) && !empty($mealTime)){
                    $dessertWithTime = $dessertDetails[0];
                    $timeID = $mealTime[0]-> MealTimeID;

                    if(!isset($data['MealsByTime'][$timeID])) {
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
                    $data['MealsByTime'][$timeID]['meals'][] = $dessertWithTime;

                }
            }
            
            // Sort by mealtime ID
            ksort($data['MealsByTime']);

            error_log("Meals by Time: " . print_r($data['MealsByTime'], true));
        }

        $data['ClientID'] = $clientID;
        $data['PlanID'] = $planID;  
        $data['PlanName'] = $planDetails[0]->PlanName;
        $data['Status'] = $planDetails[0]->Status;
        $data['StartDate'] = $planDetails[0]->StartDate;
        $data['EndDate'] = $planDetails[0]->EndDate;
        $data['Duration'] = $durationWeeks;
        $data['DaysSinceStart'] = $daysSinceStart;
        $data['Level'] = $planDetails[0]->Level; 
        $data['Description'] = $planDetails[0]->Description;
        $data['RoutineExample'] = $planDetails[0]->RoutineExample;
        $data['MealPDay'] = $dietGoals[0]->MealPDay;
        $data['Calories'] = $dietGoals[0]->Calories;
        $data['Carbs'] = $dietGoals[0]->Carbs;
        $data['Fat'] = $dietGoals[0]->Fat;
        $data['Protein'] = $dietGoals[0]->Protein;
        error_log("Data Details: " . print_r($data,true));


        $this->view('trainer/current_diet_plan', $data);
    }

    public function previous_diet_plan($planID,$clientID)
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        error_log("Plan ID: " . $planID);

        $clientPlan = new ClientPlans();
        $planDetails = $clientPlan->getPlanByPlanID($planID);

        $dietGoal = new ClientDietGoals();
        $dietGoals = $dietGoal->getDietGoalsByClientPlanID($planID);

        if(!empty($planDetails[0]->StartDate) && !empty($planDetails[0]->EndDate)){
            $start = new DateTime($planDetails[0]->StartDate);
            $end = new DateTime($planDetails[0]->EndDate);

            $duration = ($start->diff($end))->days;
            $durationWeeks = ceil($duration/7);
        }

        $data['PlanName'] = $planDetails[0]->PlanName;
        $data['Status'] = $planDetails[0]->Status;
        $data['StartDate'] = $planDetails[0]->StartDate;
        $data['EndDate'] = $planDetails[0]->EndDate;
        $data['Duration'] = $durationWeeks;
        $data['Level'] = $planDetails[0]->Level;
        $data['Description'] = $planDetails[0]->Description;
        $data['RoutineExample'] = $planDetails[0]->RoutineExample;
        $data['FinalNote'] = $planDetails[0]->FinalNote;
        $data['MealPDay'] = $dietGoals[0]->MealPDay;
        $data['Calories'] = $dietGoals[0]->Calories;
        $data['Carbs'] = $dietGoals[0]->Carbs;
        $data['Fat'] = $dietGoals[0]->Fat;
        $data['Protein'] = $dietGoals[0]->Protein;
        error_log("Plan Name: " . print_r($dietGoals,true));
        error_log("Data Details: " . print_r($data,true));

        $this->view('trainer/previous_diet_plan', $data);
    }
    

    public function myarticles() 
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;

        $this->view('trainer/myarticles', $data);
    }


    public function clientprofile($clientID)
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $data['UserID'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserID;
        
        $trainer = new Trainer;
        $trainerID = $trainer->getTrainerIdByUserID($data['UserID']);
        $trainerInfo = $trainer->getTrainerInfo($trainerID);
        $data['Image'] = $trainerInfo[0]->Image;
        error_log("Image: " . $data['Image']);
        $clientPlan = new ClientPlans;
        $client  = new Client;
        $user = new User;
        $clientHeight = new ClientHeight;
        $clientWeight = new ClientWeight;

        // Get trainer ID
        $trainerID = $trainer->getTrainerIdByUserID($data['UserID']);
        error_log("trainer ID : " . $trainerID);
        if (!$trainerID) {
            error_log("No trainer ID found for user ID: " . $data['UserID']);
            $this->view('trainer/clients', ['error' => 'Trainer not found']);
            return;
        }

        $data['trainerID'] = $trainerID;
        $data['clientInfo'] = [];

        if (!empty($clientID)) {
            $clientUserID = $client->getUserIDByClientID($clientID);

            // Get user information
            $userInfo = $client->getInfoByUserID($clientUserID[0]->UserID);
            error_log("Client user data: " . print_r($userInfo, true));
            
            // Get client information
            $clientInfos = $client->getClientInfo($clientID);
            error_log("Client info data: " . print_r($clientInfos, true));

            $activeDietPlan = $clientPlan->getActiveClientMealPlanByClientID($clientID);
            $data['activeDietPlan'] = $activeDietPlan;
            error_log("Active Diet Plan: " . print_r($activeDietPlan, true));
            $activeWorkoutPlan = $clientPlan->getActiveClientWorkoutPlanByClientID($clientID);
            $data['activeWorkoutPlan'] = $activeWorkoutPlan;
            error_log("Active workout plan " . print_r($activeWorkoutPlan,true));

            $completedDietPlans = $clientPlan->getCompletedDietPlansByClientID($clientID);
            $data['completedDietPlans'] = $completedDietPlans;
            $completedWorkoutPlans = $clientPlan->getCompletedWorkoutPlansByClientID($clientID);
            $data['completedWorkoutPlans'] = $completedWorkoutPlans;

            error_log("Completed Diet plans: " . print_r($completedDietPlans,true));
            error_log("Completed Workout plans: " . print_r($completedWorkoutPlans,true));

            $data['currentWeight'] = $clientWeight->getLatestWeightByClientID($clientID);
            $data['currentHeight'] = $clientHeight->getLatestHeightByClientID($clientID);
            error_log("weight: " . print_r($data['currentWeight'],true));
            error_log("height: " . print_r($data['currentHeight'],true));

            $data['clientWeights'] = $clientWeight->getWeightByClientID($clientID);
            $data['clientHeights'] = $clientHeight->getHeightByClientID($clientID);
            error_log("Client Heights: " . print_r($data['clientHeights'],true));
            error_log("Client Weights: " . print_r($data['clientWeights'],true));
    
            // Check if both queries returned valid results
            if ($userInfo && !empty($userInfo[0]) && $clientInfos && !empty($clientInfos[0])) {
                $data['clientInfo'][] = [
                    'clientID' => $clientID,
                    'email' => $userInfo[0]->Email ?? 'No email',
                    'name' => $userInfo[0]->UserName ?? 'No name',
                    'start_date' => $userInfo[0]->StartDate ?? 'No start date',
                    'dob' => $userInfo[0]->DOB ?? 'No DOB',
                    'phone' => $clientInfos[0]->CliContactNo ?? 'No phone',
                    'gender' => $clientInfos[0]->CliGender ?? 'Not specified'
                ];
            } else {
                error_log("Failed to retrieve complete client information for ID: " . $clientID);
                $data['error'] = 'Client information not found';
            }
        } else {
            error_log("No client ID provided");
            $data['error'] = 'Invalid client ID';
        }
        
        error_log("Clients data: " . print_r($data['clientInfo'], true));
        $this->view('trainer/clientprofile', $data);
    }

    public function trainerprofile() 
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        $data['Email'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->Email;

        $trainer = new Trainer();
        $trainerID = $trainer->getTrainerIdByUserID($_SESSION['USER']->UserID);
        error_log("Trainer ID: " . $trainerID);
        $trainerInfo = $trainer->getTrainerInfo($trainerID);
        error_log("Trainer Info: " . print_r($trainerInfo, true));
        $data['TrainerSpecialize'] = $trainerInfo[0]->TrainerSpecialize ?? 'No specialization';
        $data['Qualifications'] = $trainerInfo[0]->Qualifications ?? 'No qualifications';
        $data['Experience'] = $trainerInfo[0]->Experience ?? 'No experience';
        $data['Image'] = $trainerInfo[0]->Image ?? 'No image';


        $this->view('trainer/trainerprofile', $data);
    }

    // update trainer profile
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
							header('Location: ' . ROOT . '/TrainerController/trainerprofile');
							exit;
						} else {
							$_SESSION['error'] = "New password and confirm password do not match.";
							header('Location: ' . ROOT . '/TrainerController/trainerprofile');
						}
					} else {
						$_SESSION['error'] = "Current password is incorrect.";
						header('Location: ' . ROOT . '/TrainerController/trainerprofile');

					}
				} else {
					// Handle error
					echo "Error updating password.";
					$_SESSION['error'] = "Error updating password.";
					header('Location: ' . ROOT . '/TrainerController/trainerprofile');

				}
			}

            $trainerModel = new Update_trainer();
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
            

            redirect('TrainerController/dashboard');
        }

    }

    public function notifications()
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;

        $this->view('trainer/notifications', $data);
    }

    public function mark_as_complete($planID,$clientID,)
    {
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
        error_log("GET " . print_r($_GET,true));
        $note = $_GET['note'];

        $plan = new ClientPlans();

        $clientPlan = $plan->MarkAsComplete($planID,$note);
        redirect("TrainerController/clientprofile/$clientID");
    }
}