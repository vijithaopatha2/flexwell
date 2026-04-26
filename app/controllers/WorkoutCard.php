<?php 

/**
 * workoutCard class
 */
class WorkoutCard
{
	use Controller;

	public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if user is logged in and has trainer role
        if(empty($_SESSION['USER']) || $_SESSION['USER']->RoleID != 5) {
            redirect('Login');
            exit();
        }
    }

	public function index()
	{

		$data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->Email;

		$this->view('workout',$data); 
	}

	public function exerciseInfo($exerciseID){
		
		$data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->Email;

		$data['exerciseID'] = $exerciseID;
		$exercise = new Exercise();
		$instruction = new Instruction();
		$equipment = new ExerciseEquipment();
		$category = new Category();
		$exerciseDetails = $exercise->getExerciseByID($exerciseID);
		$exerciseInstructions  = $instruction->getInstructionsByExerciseID($exerciseID);
		$equipmentDetails = $equipment->getEquipmentByExerciseID($exerciseID);
		$categoryDetails = $category->getCategoryByID($exerciseDetails[0]->CategoryID);
		$categoryExercises = $exercise->getExerciseByCategoryID($exerciseDetails[0]->CategoryID);
		if(empty($exerciseDetails)){
			error_log("Exercise not found: " . $exerciseID);
			redirect("Myplans");
			return;
		} else{
			$data['exerciseDetails'] = $exerciseDetails[0];
		}
		if(empty($exerciseInstructions)){
			error_log("Instructions not found for exercise: " . $exerciseID); 
		} else{
			$data['exerciseInstructions'] = $exerciseInstructions;
		}
		if(empty($equipmentDetails)){
			error_log("Equipment not found: " . $exerciseDetails[0]->EquipmentID);
		}else{
			$data['equipmentDetails'] = $equipmentDetails;
		}
		if(empty($categoryDetails)){
			error_log("Category not found: " . $exerciseDetails[0]->CategoryID);
		}else{
			$data['categoryDetails'] = $categoryDetails[0];
		}
		if(empty($categoryExercises)){
			error_log("Category exercises not found: " . $exerciseDetails[0]->CategoryID);
		}else{
			$data['categoryExercises'] = $categoryExercises;
		}

		error_log("Data: " . print_r($data, true));
		error_log("SESSION " . print_r($_SESSION, true));

		$this->view('workout',$data);
	}

}
