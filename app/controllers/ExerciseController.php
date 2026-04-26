<?php

class ExerciseController
{
    use Controller;

    public function index(){

        $exercise = new Exercise();
        $category = new Category();
        $instruction = new Instruction(); 
        $exerciseEquipment = new ExerciseEquipment();

        $data['exercises'] = $exercise->findAll();
        $data['UserName'] = isset($_SESSION['USER']) && $_SESSION['USER'] ? $_SESSION['USER']->UserName : 'User';

       if (!empty($data['exercises'])) {
        $data['currentExercise'] = $data['exercises'][0];
        $data['currentExercise']->Instructions = $instruction->getInstructionsByExerciseID($data['currentExercise']->ExerciseID) ?? [];
        $data['currentExercise']->Equipments = $exerciseEquipment->getEquipmentByExerciseID($data['currentExercise']->ExerciseID);
        $data['currentExercise']->CategoryName = $category->getCategoryNameById($data['currentExercise']->CategoryID);
        }

        // Fetch equipment and category for each exercise
        foreach ($data['exercises'] as $exerciseItem) {
            $exerciseItem->Equipments = $exerciseEquipment->getEquipmentByExerciseID($exerciseItem->ExerciseID);
            $exerciseItem->CategoryName = $category->getCategoryNameById($exerciseItem->CategoryID);
            $exerciseItem->Instructions = $instruction->getInstructionsByExerciseID($exerciseItem->ExerciseID);
        }

        $data['initialInstructions'] = !empty($data['exercises']) ? $data['exercises'][0]->Instructions : [];


        // Ensure data is not empty before passing to view
        if (empty($data['exercises'])) { 
            $data['errorMessage'] = 'No exercises found.';
        }

        error_log("Exercises: " . print_r($data,true));
        // Output JavaScript to log all details of each exercise item to the browser's console
        foreach ($data['exercises'] as $exerciseItem) {
            echo "<script>console.log(" . json_encode($exerciseItem) . ");</script>";
            echo "<script>console.log(" . json_encode($exerciseItem->Equipments) . ");</script>";
            echo "<script>console.log(" . json_encode($exerciseItem->CategoryName) . ");</script>";
            echo "<script>console.log(" . json_encode($exerciseItem->Instructions) . ");</script>";
        }
        $this->view('trainer/exerciselib', $data);
    }
    
        public function create()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $exercise = new Exercise(); 
                $instruction = new Instruction();
                $exerciseId = $exercise->insert($_POST);
                error_log("POST in request: " . print_r($_POST, true));

                // Handle instructions
                if (isset($_POST['StepNumber']) && isset($_POST['InstructionText'])) {
                    $stepNumbers = $_POST['StepNumber'];
                    $instructionTexts = $_POST['InstructionText'];
                    
                    for ($i = 0; $i < count($stepNumbers); $i++) {
                        $instructionData = [
                            'ExerciseID' => $exerciseId,
                            'StepNumber' => $stepNumbers[$i],
                            'InstructionText' => $instructionTexts[$i]
                        ];
                        $instruction->insert($instructionData);
                    }
                }

                redirect('ExerciseController');

            } else {
                $category = new Category();
                $equipment = new Equipment();
                $exercise = new Exercise(); 
                $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
                $data['categories'] = $category->getAllCategories();
                $data['equipments'] = $equipment->getAllEquipments();
                $this->view('trainer/create_exercise', $data);
            }
        }

        public function edit($id)
    {
        $exercise = new Exercise();
        $category = new Category();
        $instruction = new Instruction();
        $exerciseEquipment = new ExerciseEquipment();
        $equipment = new Equipment();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $exercise->update($id, $_POST);
            redirect('ExerciseController');
        } else {
            // Get exercise data
            $data['exercise'] = $exercise->firstCategory(['ExerciseID' => $id]);
            // Get instructions using simple ID
            $data['exercise']->instructions = $instruction->getInstructionsByExerciseID($id);
            
            // Get other required data
            $data['UserName'] = empty($_SESSION['USER']) ? 'User' : $_SESSION['USER']->UserName;
            $data['categories'] = $category->getAllCategories();
            $data['exerciseEquipments'] = $exerciseEquipment->getEquipmentByExerciseID($id);
            $data['equipments'] = $equipment->getAllEquipments();
            $data['equipments_json'] = json_encode($data['equipments']);

            error_log("Exercise data for edit: " . print_r($data, true));
            error_log("Instructions: " . print_r($data['exercise']->instructions, true));

            $this->view('trainer/edit_exercise', $data);
        }
    }

        public function store()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $exercise = new Exercise();
                $instruction = new Instruction();
                error_log("POST data: " . print_r($_POST, true));

                // Prepare exercise data
                $data = [
                    'ExerciseName' => $_POST['ExerciseName'],
                    //'EquipmentID' => !empty($_POST['EquipmentID']) ? $_POST['EquipmentID'] : null,
                    'PrimaryMuscleGroup' => $_POST['PrimaryMuscleGroup'],
                    'CategoryID' => $_POST['CategoryID'],
                    'Attachment' => !empty($_POST['Attachment']) ? $_POST['Attachment'] : null,
                    'Description' => !empty($_POST['Description']) ? $_POST['Description'] : null,
                    'Difficulty' => !empty($_POST['Difficulty']) ? $_POST['Difficulty'] : null
                ];

                // Insert exercise and get ID
                $exercise->insert($data);
                $newExercise = $exercise->first([
                    'ExerciseName' => $_POST['ExerciseName'],
                    //'EquipmentID' => !empty($_POST['EquipmentID']) ? $_POST['EquipmentID'] : null,
                    'PrimaryMuscleGroup' => $_POST['PrimaryMuscleGroup'],
                    'CategoryID' => $_POST['CategoryID'],
                    'Attachment' => !empty($_POST['Attachment']) ? $_POST['Attachment'] : null
                ]);
                error_log("New exercise data: " . print_r($newExercise, true));

                $exerciseId = $newExercise->ExerciseID;

                if ($exerciseId) {
                    // Handle instructions
                    if (isset($_POST['StepNumber']) && isset($_POST['InstructionText'])) {
                        $stepNumbers = $_POST['StepNumber'];
                        $instructionTexts = $_POST['InstructionText'];
                        
                        for ($i = 0; $i < count($stepNumbers); $i++) {
                            $instructionData = [
                                'ExerciseID' => $exerciseId,
                                'StepNumber' => $stepNumbers[$i],
                                'InstructionText' => $instructionTexts[$i]
                            ];
                            $instruction->insert($instructionData);
                        }
                    }

                    if(isset($_POST['EquipmentID'] )){
                        $exerciseEquipment = new ExerciseEquipment();
                        $equipments = $_POST['EquipmentID'];
                        $status = $_POST['Status'];

                        for ($i = 0; $i < count($equipments); $i++) {
                            $exerciseEquipment->insert([
                                'ExerciseID' => $exerciseId,
                                'EquipmentID' => $equipments[$i],
                                'Status' => $status[$i]
                            ]);
                        }

                    }

                    $_SESSION['success'] = "Exercise created successfully";
                } else {
                    $_SESSION['error'] = "Failed to create exercise";
                }

                error_log("Session data after exercise creation: " . print_r($_SESSION, true));

                redirect('ExerciseController');
            }
        }

        public function update($id)
        {
            $exercise = new Exercise();
            $instruction = new Instruction();
            $exerciseEquipment = new ExerciseEquipment();

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                try {
                    // Update exercise details
                    $exercise->update($id, $_POST, 'ExerciseID');

                    // Delete old instructions
                    $instruction->delete($id, 'ExerciseID');

                    // Insert new instructions
                    if (isset($_POST['StepNumber']) && isset($_POST['InstructionText'])) {
                        $stepNumbers = $_POST['StepNumber'];
                        $instructionTexts = $_POST['InstructionText'];

                        for ($i = 0; $i < count($stepNumbers); $i++) {
                            $instructionData = [
                                'ExerciseID' => $id,
                                'StepNumber' => $stepNumbers[$i],
                                'InstructionText' => $instructionTexts[$i]
                            ];
                            $instruction->insert($instructionData);
                        }
                    }

                    $exerciseEquipment->delete($id, 'ExerciseID');

                    if(isset($_POST['EquipmentID'] )){
                        $equipments = $_POST['EquipmentID'];
                        $status = $_POST['Status'];

                        for ($i = 0; $i < count($equipments); $i++) {
                            $exerciseEquipment->insert([
                                'ExerciseID' => $id,
                                'EquipmentID' => $equipments[$i],
                                'Status' => $status[$i]
                            ]);
                        }

                    }

                    // Set success message
                    $_SESSION['success'] = "Exercise updated successfully.";
                } catch (Exception $e) {
                    // Log the error and set error message
                    error_log("Error updating exercise: " . $e->getMessage());
                    $_SESSION['error'] = "Failed to update exercise.";
                }

                redirect('ExerciseController');
            }
        }

        public function getInstructions($id)
        {
            $instruction = new Instruction();
            $instructions = $instruction->getInstructionsByExerciseID($id);
            
            header('Content-Type: application/json');
            echo json_encode($instructions);
        }
}