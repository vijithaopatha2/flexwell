<?php 

/**
 * workoutpricing class
 */
class WorkoutPricing
{
	use Controller;

	public function index()
	{

		$data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->email;

		$this->view('workout-pricing',$data);
	}

}
