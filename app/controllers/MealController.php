<?php 

/**
 * home class
 */
class MealController		
{
	use Controller;

	public function __construct()
    {
        $this->checkUserRole(3); // Only allow users with RoleID 1 (Admin)
    }

	public function index()
	{
        $meal = new Meal();
        $mealCategories = new MealCategories();
        $mealInstructions = new MealInstructions();
        $mealIngredients = new MealIngredients();
        $ingredient = new Ingredient();

        $data['meal'] = $meal->findAll();
        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';

        if (!empty($data['meal'])) {
            foreach ($data['meal'] as $mealItem) {
                $mealItem->MealCategories = $mealCategories->getCategoryNameById($mealItem->MCategoryID);
                $mealItem->Instructions = $mealInstructions->getInstructionsByMealID($mealItem->MealID);
                $ingredients = $mealIngredients->getIngredientByMealID($mealItem->MealID);
                
                // Process ingredients to include names
                if ($ingredients) {
                    foreach ($ingredients as $ing) {
                        $ingredientDetails = $ingredient->getIngredientById($ing->IngredientID);
                        if ($ingredientDetails) {
                            $ing->IngredientName = $ingredientDetails->IngredientName;
                            $ing->PortionDesc = $ingredientDetails->PortionDescription;
                            $ing-> PortionWeight = $ingredientDetails->PortionWeight;
                            $ing-> Quantity = $ing-> IngredientQuantity;
                            $ing-> Calories = $ingredientDetails->Calories;
                            $ing-> TotalCalories = $ing-> IngredientQuantity * $ingredientDetails->Calories;
                            $ing->Carbs = $ingredientDetails->Carbs;
                            $ing->TotalCarbs = $ing-> IngredientQuantity * $ingredientDetails->Carbs;
                            $ing->Fat = $ingredientDetails->Fat;
                            $ing->TotalFat = $ing-> IngredientQuantity * $ingredientDetails->Fat;
                            $ing->Protein = $ingredientDetails->Protein;
                            $ing->TotalProtein = $ing-> IngredientQuantity * $ingredientDetails->Protein;
                        }
                    }
                } 
                $mealItem->Ingredients = $ingredients;
            }
            $data['currentMeal'] = $data['meal'][0];
        }

        $data['initialInstructions'] = !empty($data['meal']) ? $data['meal'][0]->Instructions : [];

        foreach ($data['meal'] as $mealItem) {
            echo "<script>console.log(" . json_encode($mealItem) . ");</script>";
            echo "<script>console.log(" . json_encode($mealItem->MealCategories) . ");</script>";
            echo "<script>console.log(" . json_encode($mealItem->Instructions) . ");</script>";
        }

        error_log("Data" . print_r($data, true));


		$this->view('trainer/meals',$data);
	}

	public function create()
    { 
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $meal = new Meal(); 
            $mealInstructions = new MealInstructions();

            if(isset($_FILES['meal_image']) && $_FILES['meal_image']['error'] === 0){
                error_log("Files in request: " . print_r($_FILES, true));
                $mealImage = $meal->uploadImage($_FILES['meal_image']);
                error_log("Upload result: " . $mealImage);
            }

            $mealData = [
                'MealName' => $_POST['title'],
                'MCategoryID' => (int)$_POST['category'],
                'MealImage' => $mealImage
            ];
            $meal->insert($mealData);
            $newMeal = $meal->first(['MealName' => $_POST['title']]);
            $mealID = $newMeal->MealID;

            if($mealID){

                $totalCalories = 0;
                $totalCarbs = 0;
                $totalFat = 0;
                $totalProtein = 0;

                // Handle instructions
                if (isset($_POST['InstrucText']) && is_array($_POST['InstrucText'])) {
                    $instructionTexts = $_POST['InstrucText'];
                    $stepNumbers = $_POST['StepNumber'];
                    
                    for($i = 0; $i < count($instructionTexts); $i++) {
                        if (!empty($instructionTexts[$i])) {
                            $instructionData = [
                                'MealID' => $mealID,
                                'StepNumber' => (int)$stepNumbers[$i],
                                'InstrucText' => $instructionTexts[$i]
                            ];
                            $mealInstructions->insert($instructionData);
                        }
                    }
                }
         

                // Handle Ingredients
                if (isset($_POST['ingredient']) && isset($_POST['quantity'])) {
                    $mealIngredients = new MealIngredients();
                    $ingredient = new Ingredient();
                    $ingredientID = $_POST['ingredient'];
                    $quantity = $_POST['quantity'];
                    
                    for($i=0; $i< count($ingredientID); $i++){
                        $ingredientDetails = $ingredient->getIngredientById((int)$ingredientID[$i]);
                        $qty = (float)$quantity[$i];

                        $totalCalories += $ingredientDetails->Calories * $qty;
                        $totalCarbs += $ingredientDetails->Carbs * $qty;
                        $totalFat += $ingredientDetails->Fat * $qty;
                        $totalProtein += $ingredientDetails->Protein * $qty;

                        $ingredientData = [
                            'MealID' => $mealID,
                            'IngredientID' => (int)$ingredientID[$i],
                            'IngredientQuantity' => (float)$quantity[$i]
                        ];
                        $mealIngredients->insert($ingredientData); 
                    }

                    if ($totalCalories > 9999.99 || $totalCarbs > 9999.99 || 
                        $totalFat > 9999.99 || $totalProtein > 9999.99) {
                        $_SESSION['error'] = "Nutrition values are too large. Please check ingredient quantities.";
                        redirect('MealController');
                        return;
                    }

                    $nutritionData = [
                        'Calories' => round($totalCalories, 2),
                        'Carbs' => round($totalCarbs, 2),
                        'Fat' => round($totalFat, 2),
                        'Protein' => round($totalProtein, 2)
                    ];
                    $meal->update($mealID, $nutritionData, 'MealID');
                }

            $_SESSION['flash_message'] = 'Meal added successfully!';
            } else {
                $_SESSION['error'] = "Failed to add meal.";
            }
            redirect('MealController');
        } else { 
            $mealCategory = new MealCategories();
            $data['mealCategories'] = $mealCategory->getAllCategories();
            $mealIngredients = new Ingredient();
            $data['mealIngredients'] = $mealIngredients->getAllIngredients();

            $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
            $this->view('trainer/create_meal', $data);
        }
    }

    public function edit(int $id) 
    {
        $meal = new Meal();
        $mealCategories = new MealCategories();
        $mealInstructions = new MealInstructions();
        $mealIngredients = new MealIngredients();
        $ingredient = new Ingredient();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Update meal details
            $mealData = [
                'MealName' => $_POST['title'],
                'MCategoryID' => (int)$_POST['category']
            ];

            // Handle image upload
            if(isset($_FILES['meal_image']) && $_FILES['meal_image']['error'] === 0) {
                // Delete old image if exists
                $oldMeal = $meal->first(['MealID' => $id]);
                if($oldMeal && $oldMeal->MealImage) {
                    unlink($oldMeal->MealImage);
                }
                $mealData['MealImage'] = $meal->uploadImage($_FILES['meal_image']);
            }

            $meal->update($id, $mealData,'MealID');

            // Delete and recreate instructions
            $mealInstructions->delete($id,'MealID');
            error_log("InstrucText POST data: " . print_r($_POST['InstrucText'], true));

            $instructions = [];
            if (isset($_POST['InstrucText']) && is_array($_POST['InstrucText'])) {
                $instructionTexts = array_values(array_filter($_POST['InstrucText'], 'strlen'));
                
                foreach ($instructionTexts as $index => $text) {
                    $instructions[] = [
                        'MealID' => $id,
                        'StepNumber' => $index + 1,
                        'InstrucText' => $text
                    ];
                    error_log("Adding instruction: " . print_r($instructions[count($instructions)-1], true));
                }
            }

            // Insert all instructions
            foreach ($instructions as $instruction) {
                $result = $mealInstructions->insert($instruction);
                error_log("Insert result: " . ($result ? "success" : "failed"));
            }
            $totalCalories = 0;
            $totalCarbs = 0;
            $totalFat = 0;
            $totalProtein = 0;

            // Delete and recreate ingredients
            $mealIngredients->delete($id,'MealID');
            if (isset($_POST['ingredient']) && isset($_POST['quantity'])) {
                $mealIngredients = new MealIngredients();
                $ingredient = new Ingredient();
                $ingredientID = $_POST['ingredient'];
                $quantity = $_POST['quantity'];
                
                for($i=0; $i< count($ingredientID); $i++){
                    $ingredientDetails = $ingredient->getIngredientById((int)$ingredientID[$i]);
                    $qty = (float)$quantity[$i];

                    $totalCalories += $ingredientDetails->Calories * $qty;
                    $totalCarbs += $ingredientDetails->Carbs * $qty;
                    $totalFat += $ingredientDetails->Fat * $qty;
                    $totalProtein += $ingredientDetails->Protein * $qty;

                    $ingredientData = [
                        'MealID' => $id,
                        'IngredientID' => (int)$ingredientID[$i],
                        'IngredientQuantity' => (float)$quantity[$i]
                    ];
                    $mealIngredients->insert($ingredientData); 
                }

                $nutritionData = [
                    'Calories' => round($totalCalories, 2),
                    'Carbs' => round($totalCarbs, 2),
                    'Fat' => round($totalFat, 2),
                    'Protein' => round($totalProtein, 2)
                ];
                $meal->update($id, $nutritionData, 'MealID');
            }

            $_SESSION['flash_message'] = "Meal updated successfully";
            redirect('MealController');

        } else {
            // Load data for edit form
            $data['meal'] = $meal->first(['MealID' => $id]);
            $data['mealCategories'] = $mealCategories->getAllCategories();
            $data['mealIngredients'] = $ingredient->getAllIngredients();
            $data['instructions'] = $mealInstructions->getInstructionsByMealID($id);
            $data['ingredients'] = $mealIngredients->getIngredientByMealID($id);
            $data['category'] = $mealCategories->getCategoryNameById($data['meal']->MCategoryID);
            $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;

            $this->view('trainer/edit_meal', $data);
        }
    }
}




