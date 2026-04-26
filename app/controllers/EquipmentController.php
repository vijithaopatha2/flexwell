<?php 

/**
 * home class
 */
class EquipmentController			
{
	use Controller;

	public function __construct()
    {
        $this->checkUserRole(3); 
    }


	public function index()
    {
        $equipment = new Equipment();
        $data['equipments'] = $equipment->getAllEquipments();
        $data['UserName'] = isset($_SESSION['USER']) ? $_SESSION['USER']->UserName : 'User';
        $this->view('trainer/equipments', $data);
    }

    public function getEquipments() {
        $equipment = new Equipment();
        $equipments = $equipment->getAllEquipments(); // Fetch from database
        header('Content-Type: application/json');
        echo json_encode($equipments);
        exit;
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $equipment = new Equipment();

            if(empty($equipment->IsEuipExist($_POST['name']))){

            if(isset($_FILES['equip-image']) && $_FILES['equip-image']['error'] === 0){
                error_log("Files in request: " . print_r($_FILES, true));
                $equipImage = $equipment->uploadImage($_FILES['equip-image']);
                error_log("Upload result: " . $equipImage);
            }
            
            $data = [
                'EquipmentName' => $_POST['name'],
                'Description' => $_POST['description'],
                'Image' => $equipImage ?? null
            ]; 

            if ($equipment->insertEquipment($data)) {
                // Set a session variable to indicate success
                $_SESSION['success'] = "Equipment added successfully!";
            } else {
                // Optionally handle the error case
                $_SESSION['error'] = "Failed to add equipment.";
            }
            } else{
                $_SESSION['error'] = "Equipment already exists";
            }

            redirect('EquipmentController');
        }  
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $equipment = new Equipment();
            
            // Get current equipment data
            $currentEquipment = $equipment->getEquipmentById($id);
            error_log("Current Equipment: " . print_r($currentEquipment, true)); // Debugging log
            
            // Handle image upload if new image is provided
            $equipImage = $currentEquipment[0]->Image; // Keep existing image by default
            if (isset($_FILES['equip-image']) && $_FILES['equip-image']['error'] === 0) {
                $newImage = $equipment->uploadImage($_FILES['equip-image']);
                if ($newImage) {
                    // Delete old image if exists
                    if ($currentEquipment->Image) {
                        $oldImagePath = $_SERVER['DOCUMENT_ROOT'] . '/Flexwell/public/' . $currentEquipment->Image;
                        if (file_exists($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }
                    $equipImage = $newImage;
                }
            }

            // Prepare update data
            $data = [
                'EquipmentName' => $_POST['name'],
                'Description' => $_POST['description'],
                'Image' => $equipImage
            ];

            // Validate required fields
            if (empty($data['EquipmentName'])) {
                $_SESSION['error'] = "Equipment name is required";
                redirect('EquipmentController');
                return;
            }

            // Update equipment
            if ($equipment->updateEquipment($id, $data)) {
                $_SESSION['success'] = "Equipment updated successfully!";
            } else {
                $_SESSION['error'] = "Failed to update equipment";
            }

            redirect('EquipmentController');
        }
    }

}