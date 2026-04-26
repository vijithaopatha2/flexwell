<?php 

/**
 * dietCard class
 */
class DietCard
{
	use Controller;

	public function index()
	{

        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';

		$this->view('diet',$data);
	}

	public function mealInfo($mealID){ 
		$meal = new Meal();
		$mealIngredient = new MealIngredients();
		$mealInstruction = new MealInstructions();
		$mealCategories = new MealCategories();
		$mealDetails = $meal->getMealByID($mealID);

		$data['meal'] = $mealDetails[0];
		$data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';
		$data['mealID'] = $mealID;
		$data['mealName'] = $mealDetails[0]->MealName;

		$mealIngredients = $mealIngredient->getIngredientByMealID($mealID);
		error_log("Meal Ingredients: " . print_r($mealIngredients,true));
		$data['mealIngredients'] = $mealIngredients;

		$mealInstructions = $mealInstruction->getInstructionsByMealID($mealID);
		$data['mealInstructions'] = $mealInstructions;

		error_log("All data: " . print_r($data,true));
	
		$this->view('diet',$data);
	}

}
