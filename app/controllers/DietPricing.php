<?php 

/**
 * dietpricing class
 */
class DietPricing
{
	use Controller;

	public function index()
	{

		$data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->email;

		$this->view('diet-pricing',$data);
	}

}
