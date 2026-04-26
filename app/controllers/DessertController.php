<?php 

/**
 * home class
 */
class DessertController		
{
	use Controller;

	public function __construct()
    {
        $this->checkUserRole(3);
    } 

	public function index()
	{
		$data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';
        $dessert = new Desserts(); 
        $data['desserts'] = $dessert->getAll();
        $this->view('trainer/desserts', $data);
    }

    public function create()
    {
        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $dessert = new Desserts(); 
    
            // Validate numeric fields
            $numeric_fields = ['PortionWeight', 'Calories', 'Carbs', 'Fat', 'Protein'];
            foreach ($numeric_fields as $field) {
                if (!is_numeric($_POST[$field])) {
                    $_SESSION['error'] = "$field must be a number!";
                    error_log($_SESSION['error']);
                    redirect('DessertController');
                    return;
                }
            }

            $imagePath = null;
            if (!empty($_FILES['DessertImage']['name'])) {
                $targetDir = "uploads/desserts/";
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true); // Create the directory if it doesn't exist
                }
                $imagePath = $targetDir . basename($_FILES['DessertImage']['name']);
                if (!move_uploaded_file($_FILES['DessertImage']['tmp_name'], $imagePath)) {
                    $_SESSION['error'] = "Failed to upload image.";
                    error_log($_SESSION['error']);
                    redirect('DessertController');
                    return;
                }
            }
                
            $data = [
                'DessertName' => htmlspecialchars($_POST['DessertName']),
                'PortionDescription' => htmlspecialchars($_POST['PortionDescription']),
                'PortionWeight' => floatval($_POST['PortionWeight']),
                'Calories' => floatval($_POST['Calories']),
                'Carbs' => floatval($_POST['Carbs']),
                'Fat' => floatval($_POST['Fat']),
                'Protein' => floatval($_POST['Protein']),
                'Image' => $imagePath ?? null,
                'UpdatedDate' => date('Y-m-d H:i:s')
            ];
    
            if ($dessert->isDessertExist($data['DessertName'])) {
                $_SESSION['error'] = "Dessert already exists!";
                error_log($_SESSION['error']);
                redirect('DessertController');
                return;
            }
    
            if ($dessert->create($data)) {
                $_SESSION['success'] = 'Dessert added successfully!';
                error_log($_SESSION['success']);
            } else {
                $_SESSION['error'] = "Failed to add dessert.";
                error_log($_SESSION['error']);
            }
            redirect('DessertController');
        }
        error_log(print_r($_SERVER['REQUEST_METHOD'], true));

        $this-> view('trainer/create_desserts',$data);
    }
	public function edit($id)
    {
        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';
        $data['dessertID'] = $id;
        $dessert = new Desserts();

        error_log("POST DATA: " . print_r($_POST,true));
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $imagePath = null;
            if (!empty($_FILES['DessertImage']['name'])) {
                $targetDir = "uploads/desserts/";
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                $imagePath = $targetDir . basename($_FILES['DessertImage']['name']);
                move_uploaded_file($_FILES['DessertImage']['tmp_name'], $imagePath);
            }else {
                // Keep the existing image if no new image is uploaded
                $existingDessert = $dessert->getDessertByID($id);
                $imagePath = $existingDessert[0]->Image ?? null;
            }
            $data = [
                'DessertName' => substr(trim(preg_replace('/\s+/', ' ', htmlspecialchars($_POST['DessertName']))), 0, 255),
                'PortionDescription' => htmlspecialchars($_POST['PortionDescription']),
                'PortionWeight' => floatval($_POST['PortionWeight']),
                'Calories' => floatval($_POST['Calories']),
                'Carbs' => floatval($_POST['Carbs']),
                'Fat' => floatval($_POST['Fat']),
                'Protein' => floatval($_POST['Protein']),
                'Image' => $imagePath,
                'UpdatedDate' => date('Y-m-d H:i:s')
            ];
            if ($dessert->update($id, $data, 'DessertID')) {
                $_SESSION['success'] = 'Dessert updated successfully!';
                error_log($_SESSION['success']);
            } else {
                $_SESSION['error'] = "Failed to update dessert.";
                error_log($_SESSION['error']);
            }
            redirect('DessertController');
            
        } else {
            $dessertData = $dessert->getDessertByID($id);
            $data['dessert'] = $dessertData;
            error_log( "Dessert edit details: " . print_r($data['dessert'], true));
            $this->view('trainer/edit_desserts', $data);

            
            
        }
    }

    public function delete($id)
    {
        $clientDessert = new ClientDesserts();
        $dessert = new Desserts();
        // Check if dessert is referenced in ClientDesserts
        if($clientDessert->hasRef($id)) {
            $_SESSION['error'] = "Cannot delete dessert. It is being used in one or more meal plans.";
            error_log($_SESSION['error']);
            redirect('DessertController');
            return;
        }else{

        // If no references, proceed with deletion
        if($dessert->delete($id)){
            $_SESSION['flash_message'] = 'Dessert deleted successfully!';
            error_log($_SESSION['flash_message']);
        } else {
            $_SESSION['error'] = "Failed to delete dessert.";
            error_log($_SESSION['error']);
        }
        redirect('DessertController');
    }
    }

} 
