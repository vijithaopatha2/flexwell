<?php 

/**
 * home class
 */
class IngredientController		
{
	use Controller;

	public function __construct()
    {
        $this->checkUserRole(3);
    }
 
	public function index()
	{
		$data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';
        $ingredient = new Ingredient(); 
        $data['ingredients'] = $ingredient->getAllIngredients();
        $this->view('trainer/ingredients', $data);
    }

	public function getIngredients() {
        $ingredient = new Ingredient();
        $ingredients = $ingredient->getAllIngredients(); // Fetch from database
        header('Content-Type: application/json');
        echo json_encode($ingredients);
        exit;
    }

    public function create()
    {
        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $ingredient = new Ingredient(); 
    
            // Validate numeric fields
            $numeric_fields = ['PortionWeight', 'Calories', 'Carbs', 'Fat', 'Protein'];
            foreach ($numeric_fields as $field) {
                if (!is_numeric($_POST[$field])) {
                    $_SESSION['error'] = "$field must be a number!";
                    error_log($_SESSION['error']);
                    redirect('IngredientController');
                    return;
                }
            }
                
            $data = [
                'IngredientName' => htmlspecialchars($_POST['IngredientName']),
                'PortionDescription' => htmlspecialchars($_POST['PortionDescription']),
                'PortionWeight' => floatval($_POST['PortionWeight']),
                'Calories' => floatval($_POST['Calories']),
                'Carbs' => floatval($_POST['Carbs']),
                'Fat' => floatval($_POST['Fat']),
                'Protein' => floatval($_POST['Protein']),
                'UpdatedDate' => date('Y-m-d H:i:s')
            ];
    
            if ($ingredient->isIngExist($data['IngredientName'])) {
                $_SESSION['error'] = "Ingredient already exists!";
            } else if ($ingredient->insert($data)) {
                $_SESSION['success'] = "Ingredient added successfully!";
            } else {
                $_SESSION['error'] = "Failed to add ingredient.";
            }
            redirect('IngredientController');
        }
        error_log(print_r($_SESSION, true));

        $this-> view('trainer/create_ingredients',$data);
    }
	public function edit($id)
    {
        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';
        error_log("ID VALUE" . print_r($id, true));
        $ingredient = new Ingredient();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $existingIngredient = $ingredient->first(['IngredientID' => $id]);
            error_log("EXISTING INGREDIENT" . print_r($existingIngredient, true));
            if (!$existingIngredient) {
                redirect('IngredientController');
            }

            $apiKey = "uDduQdjgfybWAl0uMfCDjRo0EVUPbMtqj5qvWRGZ";
            $apiUrl = "https://api.nal.usda.gov/fdc/v1/foods/search";
            $searchQuery = urlencode($existingIngredient->IngredientName);
            $url = "{$apiUrl}?query={$searchQuery}&dataType=Foundation,SR%20Legacy,Survey%20(FNDDS)&pageSize=1&api_key={$apiKey}";

            $apiResponse = file_get_contents($url);

            if ($apiResponse === false) {
                echo json_encode(['success' => false, 'message' => 'Failed to fetch data from the API!']);
                exit;
            }
        
            $apiData = json_decode($apiResponse, true);
            error_log("API DATA" . print_r($apiData, true));
        
            if (empty($apiData['foods'])) {
                echo json_encode(['success' => false, 'message' => 'No data found for the ingredient!']);
                exit;
            }
        
            $exactMatch = null;
            foreach ($apiData['foods'] as $food) {
                if (
                    strcasecmp(trim($food['description']), trim($existingIngredient->IngredientName)) === 0 &&
                    isset($food['foodMeasures']) // Ensure foodPortions exist
                ) {
                    foreach ($food['foodMeasures'] as $portion) {
                        // Remove the weight part (e.g., "(100g)") from the portion description
                        $apiPortionDescription = preg_replace('/\s*\(.*?\)\s*/', '', trim($portion['disseminationText']));
                        $dbPortionDescription = preg_replace('/\s*\(.*?\)\s*/', '', trim($existingIngredient->PortionDescription));

                        error_log("API Portion Description: " . $apiPortionDescription);
                        error_log("DB Portion Description: " . $dbPortionDescription);
                        if (strcasecmp($apiPortionDescription, $dbPortionDescription) === 0) {
                            $exactMatch = [
                                'food' => $food,
                                'portion' => $portion
                            ];
                            break;
                        }
                    }
                }
                if ($exactMatch) {
                    break;
                }
            }

            if (!$exactMatch) {
                echo json_encode(['success' => false, 'message' => 'No exact match found for the ingredient and portion description!']);
                exit;
            }

            $nutrients = [
                'Calories' => 0,
                'Carbs' => 0,
                'Fat' => 0,
                'Protein' => 0,
            ];

            // Extract nutrient values and scale them to the existing portion size
            $referenceWeight = 100; // Weight of the matched portion
            $portionWeight = floatval($existingIngredient->PortionWeight); // Existing portion size
            $ratio = $portionWeight / $referenceWeight;

            foreach ($exactMatch['food']['foodNutrients'] as $nutrient) {
                if (strpos($nutrient['nutrientName'], 'Energy') !== false) {
                    $nutrients['Calories'] = $nutrient['value'] * $ratio;
                } elseif (strpos($nutrient['nutrientName'], 'Carbohydrate') !== false) {
                    $nutrients['Carbs'] = $nutrient['value'] * $ratio;
                } elseif (strpos($nutrient['nutrientName'], 'Total lipid') !== false) {
                    $nutrients['Fat'] = $nutrient['value'] * $ratio;
                } elseif (strpos($nutrient['nutrientName'], 'Protein') !== false) {
                    $nutrients['Protein'] = $nutrient['value'] * $ratio;
                }
            }

            // Update the database with the new values
            $data = [
                'Calories' => floatval($nutrients['Calories']),
                'Carbs' => floatval($nutrients['Carbs']),
                'Fat' => floatval($nutrients['Fat']),
                'Protein' => floatval($nutrients['Protein']),
                'UpdatedDate' => date('Y-m-d H:i:s')
            ];

        
            $ingredient->update($id, $data, 'IngredientID');
            //redirect('IngredientController');
            echo json_encode(['success' => true, 'message' => 'Ingredient updated successfully!']);
            exit;

        } else {
            redirect('IngredientController');
        }
    }

    public function delete($id)
    {
        $ingredient = new Ingredient();
        // Check if ingredient is referenced in MealIngredients
        if($ingredient->hasReferences($id)) {
            $_SESSION['error'] = "Cannot delete ingredient. It is being used in one or more meals.";
            error_log($_SESSION['error']);
            redirect('IngredientController');
            return;
        }else{

        // If no references, proceed with deletion
        if(!$ingredient->deleteIngd($id)){
            $_SESSION['flash_message'] = 'Ingredient deleted successfully!';
            error_log($_SESSION['flash_message']);
        } else {
            $_SESSION['error'] = "Failed to delete ingredient.";
            error_log($_SESSION['error']);
        }
        redirect('IngredientController');
    }
    }

} 
