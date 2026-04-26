<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Exercise</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/exerciselib.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>
<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content">
        <h1>Create Exercise</h1>
        <form action="<?=ROOT?>/ExerciseController/store" method="POST" enctype="multipart/form-data">
            <div class="form-group flex-row">
                <div class="flex-item exercise-name">
                    <label for="ExerciseName">Exercise Name:</label>
                    <input type="text" id="ExerciseName" name="ExerciseName" required>
                </div>
                <div class="flex-item difficulty">
                    <label for="Difficulty">Difficulty:</label>
                    <select id="Difficulty" name="Difficulty" required>
                        <option value="">Select difficulty</option>
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="Description">Description</label>
                <textarea style="background-color: #495057; color:white; border-radius:5px; border:none; padding:5px; font-size:16px" id="Description" name="Description" rows="4" cols="50" placeholder="Enter description here..." required></textarea>            
            </div>
            <div class="form-group"> 
            <label for="Equipment">Equipment:</label>
                <div class="select-wrapper" id="equipment-container">
                    <div class="equipment-row">
                        <input type="text" id="equipmentSearch" placeholder="Search equipment..." class="search-input">
                        <select id="Equipment" name="EquipmentID[]" required>
                            <?php if (empty($equipments)): ?>
                                <option value="">No equipment available</option>
                            <?php else: ?>
                                <option value="">Select equipment</option>
                                <?php foreach ($equipments as $equipment): ?>
                                    <option value="<?= $equipment->EquipmentID ?>" 
                                        data-name="<?= strtolower(htmlspecialchars($equipment->EquipmentName)) ?>">
                                        <?= htmlspecialchars($equipment->EquipmentName) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>    
                        <select name="Status[]" id="" required>
                            <option value="">Select status</option>
                            <option value="Required">Required</option>
                            <option value="Optional">Optional</option>
                        </select>
                        <button type="button" class="remove-equipment" onclick="removeEquipment(this)">×</button>
                    </div>                   
                </div>
                <button type="button" onclick="addEquipment()" class="add-instruction-btn">+ Add Equipment</button>
            </div>
            <div class="form-group">
                <label for="PrimaryMuscleGroup">Primary Muscle Group:</label>
                <div class="select-wrapper">
                    <input type="text" id="muscleGroupSearch" placeholder="Search muscle group..." class="search-input">
                    <select id="PrimaryMuscleGroup" name="PrimaryMuscleGroup" required>
                        <option value="">Select muscle group</option>
                        <option value="Chest" data-name="chest">Chest</option>
                        <option value="Back" data-name="back">Back</option>
                        <option value="Shoulders" data-name="shoulders">Shoulders</option>
                        <option value="Biceps" data-name="biceps">Biceps</option>
                        <option value="Triceps" data-name="triceps">Triceps</option>
                        <option value="Forearms" data-name="forearms">Forearms</option>
                        <option value="Quadriceps" data-name="quadriceps">Quadriceps</option>
                        <option value="Hamstrings" data-name="hamstrings">Hamstrings</option>
                        <option value="Calves" data-name="calves">Calves</option>
                        <option value="Glutes" data-name="glutes">Glutes</option>
                        <option value="Abs" data-name="abs">Abs</option>
                        <option value="Lower Back" data-name="lower back">Lower Back</option>
                        <option value="Full Body" data-name="full body">Full Body</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="CategoryID">Exercise Type:</label>
                <div class="select-wrapper">
                    <input type="text" id="categorySearch" placeholder="Search exercise type..." class="search-input">
                    <select id="CategoryID" name="CategoryID" required>
                        <?php if (!empty($categories)): ?>
                        <option value="">Select an exercise type</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category->CategoryID ?>" data-name="<?= strtolower(htmlspecialchars($category->CategoryName)) ?>">
                                <?= htmlspecialchars($category->CategoryName) ?>
                            </option>
                        <?php endforeach; ?> 
                        <?php else: ?>
                            <option value="">No exercise types available</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Instructions:</label>
                <div id="instructions-container">
                    <div class="instruction-row">
                        <input type="number" name="StepNumber[]" placeholder="Step #" min="1" class="step-number" required>
                        <input type="text" name="InstructionText[]" placeholder="Instruction text" class="instruction-text" required>
                        <button type="button" class="remove-instruction" onclick="removeInstruction(this)">×</button>
                    </div>
                </div>
                <button type="button" onclick="addInstruction()" class="add-instruction-btn">+ Add Instruction</button>
            </div>

            <div class="form-group">
                <label for="Attachment">Attachment:</label>
                <input type="text" id="Attachment" name="Attachment" placeholder="Enter YouTube video URL">
                <div id="video-preview" class="video-preview-container"></div>
            </div>
            <div class="submitCloseBtns">
                <button type="button" class="closeBtn" onclick="history.back()">Close</button>    
                <button type="submit" class="submitBtn">Create Exercise</button>
            </div>
        </form>
    </div>
    <script>
        const equipments = <?= json_encode($equipments) ?>;
    </script>
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <script src="<?=ROOT?>/assets/js/Trainer/exerciselib.js"></script>
</body>
</html>