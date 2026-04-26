<?php 

/**
 * workoutanddietplans class
 */
class WorkoutAndDietPlans
{
	use Controller;

	public function index()
	{

		$data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->UserName;

		$this->view('workoutdietplans',$data);
	}

}
