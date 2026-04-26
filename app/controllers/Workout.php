<?php 
class Workout
{
	use Controller; 

	public function index()
	{
        $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
		$data = [];
        $data['username'] = $_SESSION['USER']->UserName;
        $data['userID'] = $_SESSION['USER']->UserID;

        $client = new Client();
        $clientResult = $client->getClientByUserID($data['userID']);
        
        if(!empty($clientResult)) {
            $data['clientID'] = $clientResult[0]->ClientID;
            
            // Get meal plan data
            $clientPlan = new ClientPlans();
            $clientPlanResult = $clientPlan->getActiveClientWorkoutPlanByClientID($data['clientID']);
			error_log("Client Workout Plan Result: " . print_r($clientPlanResult, true));

            if(!empty($clientPlanResult)) {
                $clientPlanID = $clientPlanResult[0]->PlanID;
				$clientPlanName = $clientPlanResult[0]->PlanName;
				$startDate = $clientPlanResult[0]->StartDate;
				$endDate = $clientPlanResult[0]->EndDate;
				$clientPlanType = $clientPlanResult[0]->PlanType;
				$clientPlanLevel = $clientPlanResult[0]->Level;
				$clientPlanDescription = $clientPlanResult[0]->Description;
				$trainerID = $clientPlanResult[0]->TrainerID;
 				$data['trainerID'] = $trainerID;
				$data['planID'] = $clientPlanID;
				$data['planName'] = $clientPlanName;
				$data['planType'] = $clientPlanType;
				$data['planLevel'] = $clientPlanLevel;
				$data['planDescription'] = $clientPlanDescription;
				error_log("Client Plan ID: " . print_r($clientPlanID, true));

				if(!empty($clientPlanResult)) {
					$startDate = $clientPlanResult[0]->StartDate;
					$endDate = $clientPlanResult[0]->EndDate;
					
					// Only update dates if valid dates are found
					if (!empty($startDate) && !empty($endDate)) {
						try {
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
							
						} catch (Exception $e) {
							error_log("Error processing dates: " . $e->getMessage());
						}
					}
				}
                
                $clientWorkoutNotes = new ClientWorkoutNotes();
                $data['clientWorkoutNotes'] = $clientWorkoutNotes->getNotesByPlanID($clientPlanID);
				error_log("Client Workout Notes: " . print_r($data['clientWorkoutNotes'], true));

				$clientWorkoutCategories = new ClientWorkoutCategories();
				$data['clientWorkoutCategories'] = $clientWorkoutCategories->getCategoriesByPlanID($clientPlanID);
				error_log("Client Workout Categories: " . print_r($data['clientWorkoutCategories'], true));
				$categories = $clientWorkoutCategories->getCategoriesByPlanID($clientPlanID);
				$data['total_categories'] = count($categories);
				
				$clientWorkoutSections = new ClientWorkoutSections();
				$clientWorkoutExercises = new ClientWorkoutExercises();

                // Initialize structured data array
				$data['structured_workout'] = [];
				$data['total_exercises'] = 0;

				foreach ($categories as $category) {
					$categoryData = [
						'category_info' => $category,
						'sections' => []
					];
					
					// Get sections for this category
					$sections = array_filter($clientWorkoutSections->getSectionByPlanID($clientPlanID), 
						function($section) use ($category) {
							return $section->CategoryID === $category->CategoryID;
						}
					);
					
					foreach ($sections as $section) {
						$sectionData = [
							'section_info' => $section,
							'exercises' => []
						];
						
						// Get exercises for this section
						$exercises = array_filter($clientWorkoutExercises->getExercisesByPlanID($clientPlanID),
							function($exercise) use ($section) {
								return $exercise->SectionID === $section->SectionID;
							}
						);
						
						$sectionData['exercises'] = $exercises;
						$data['total_exercises'] += count($exercises);
						$categoryData['sections'][] = $sectionData;
					}
					
					$data['structured_workout'][] = $categoryData;
				}
				error_log("Total exercises in workout plan: " . $data['total_exercises']);
				error_log("Structured Workout Data: " . print_r($data['structured_workout'], true));


				$ClientWorkoutLog = new ClientWorkoutLogs();

				$todayLogs = $ClientWorkoutLog->getTodayLogs($data['clientID']);
				$data['loggedExercises'] = array();
				$data['loggedCount'] = count($todayLogs);

				$loggedPercent = 0;
				if ($data['total_exercises'] > 0) {
					$loggedPercent = ($data['loggedCount'] / $data['total_exercises']) * 100;
				}
				$data['loggedPercent'] = round($loggedPercent, 2);

				if(!empty($todayLogs)) {
					foreach($todayLogs as $log) {
						$data['loggedExercises'][] = $log->ExerciseID;
					}
				}
            }

			
        }

		$this->view('client/workout-plans',$data);
	}

	public function WorkoutLog($clientID,$exerciseID,$planID){
		$data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
		$data = [];
		$data['username'] = $_SESSION['USER']->UserName;
		$data['userID'] = $_SESSION['USER']->UserID;
		$data['clientID'] = $clientID;
		$data['planID'] = $planID;

		$Data = [
			'ClientID'=> $clientID,
			'PlanID'=> $planID,
			'ExerciseID'=> $exerciseID,
			'LogDate'=> date('Y-m-d H:i:s'),
			'IsCompleted'=> 1
		];

		$clientWorkoutLogs = new ClientWorkoutLogs();
		$clientWorkoutLogs->addWorkoutLog($Data);
		error_log("Workout Log Data: " . print_r($Data, true));

		redirect("MyPlans");

	}

}