<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Exercise</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/exerciselib.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content">
        <h1>Edit Exercise</h1> 
        <form action="<?=ROOT?>/ExerciseController/update/<?= $exercise->ExerciseID ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group flex-row">
                <div class="flex-item exercise-name">
                    <label for="ExerciseName">Exercise Name:</label>
                    <input type="text" id="ExerciseName" name="ExerciseName" value="<?= htmlspecialchars($exercise->ExerciseName) ?>" required>
                </div>
                <div class="flex-item difficulty">
                    <label for="Difficulty">Difficulty:</label>
                    <select id="Difficulty" name="Difficulty" required>
                        <option value="">Select difficulty</option>
                        <option value="Beginner" <?= $exercise->Difficulty == 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                        <option value="Intermediate" <?= $exercise->Difficulty == 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                        <option value="Advanced" <?= $exercise->Difficulty == 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="Description">Description</label>
                <textarea style="background-color: #495057; color:white; border-radius:5px; border:none; padding:5px; font-size:16px" id="Description" name="Description" rows="4" cols="50" placeholder="Enter description here...">
                    <?= htmlspecialchars($exercise->Description ?? '') ?>
                </textarea>            
            </div>
 
            <div class="form-group">
                <label for="Equipment">Equipment:</label>
                <div class="select-wrapper" id="equipment-container">
                    <?php if (!empty($data['exerciseEquipments'])): ?>
                        <?php foreach ($data['exerciseEquipments'] as $equipment): ?>
                            <div class="equipment-row">
                                <input type="text" placeholder="Search equipment..." class="search-input">
                                <select name="EquipmentID[]">
                                    <option value="">Select equipment</option>
                                    <?php foreach ($data['exerciseEquipments'] as $equip): ?>
                                        <option value="<?= $equip->EquipmentID ?>" 
                                                data-name="<?= strtolower(htmlspecialchars($equip->EquipmentName)) ?>"
                                                <?= $equip->EquipmentID == $equipment->EquipmentID ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($equip->EquipmentName) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <select name="Status[]">
                                    <option value="">Select status</option>
                                    <option value="Required" <?= $equipment->Status == 'Required' ? 'selected' : '' ?>>Required</option>
                                    <option value="Optional" <?= $equipment->Status == 'Optional' ? 'selected' : '' ?>>Optional</option>
                                </select>
                                <button type="button" class="remove-equipment" onclick="removeEquipment(this)">×</button>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="equipment-row">
                            <input type="text" placeholder="Search equipment..." class="search-input">
                            <select name="EquipmentID[]">
                                <option value="">Select equipment</option>
                                <?php foreach ($equipments as $equip): ?>
                                    <option value="<?= $equip->EquipmentID ?>" data-name="<?= strtolower(htmlspecialchars($equip->EquipmentName)) ?>">
                                        <?= htmlspecialchars($equip->EquipmentName) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <select name="Status[]">
                                <option value="">Select status</option>
                                <option value="Required">Required</option>
                                <option value="Optional">Optional</option>
                            </select>
                            <button type="button" class="remove-equipment" onclick="removeEquipment(this)">×</button>
                        </div>
                    <?php endif; ?>
                </div>
                <button type="button" onclick="addEquipment()" class="add-instruction-btn">+ Add Equipment</button>
            </div>
            <div class="form-group">
                <label for="PrimaryMuscleGroup">Primary Muscle Group:</label>
                <div class="select-wrapper">
                    <input type="text" id="muscleGroupSearch" placeholder="Search muscle group..." class="search-input">
                    <select id="PrimaryMuscleGroup" name="PrimaryMuscleGroup" required>
                        <option value="">Select muscle group</option>
                        <?php 
                        $muscleGroups = ["Chest", "Back", "Shoulders", "Biceps", "Triceps", "Forearms", 
                                       "Quadriceps", "Hamstrings", "Calves", "Glutes", "Abs", "Lower Back", "Full Body"];
                        foreach ($muscleGroups as $muscle): ?>
                            <option value="<?= $muscle ?>" 
                                    data-name="<?= strtolower($muscle) ?>"
                                    <?= $muscle == $exercise->PrimaryMuscleGroup ? 'selected' : '' ?>>
                                <?= $muscle ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="CategoryID">Exercise Type:</label>
                <div class="select-wrapper">
                    <input type="text" id="categorySearch" placeholder="Search exercise type..." class="search-input">
                    <select id="CategoryID" name="CategoryID" required>
                        <?php if(!empty($categories)):?>
                        <option value="">Select an exercise type</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category->CategoryID ?>" 
                                    data-name="<?= strtolower(htmlspecialchars($category->CategoryName)) ?>"
                                    <?= $category->CategoryID == $exercise->CategoryID ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category->CategoryName) ?>
                            </option>
                        <?php endforeach; ?>
                        <?else:?>
                            <option value="">No exercise types available</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Instructions:</label>
                <div id="instructions-container">
                    <?php if (!empty($exercise->instructions)): ?>
                        <?php foreach ($exercise->instructions as $instruction): ?>
                            <div class="instruction-row">
                                <input type="number" name="StepNumber[]" value="<?= htmlspecialchars($instruction->StepNumber) ?>" min="1" class="step-number" required>
                                <input type="text" name="InstructionText[]" value="<?= htmlspecialchars($instruction->InstructionText) ?>" class="instruction-text" required>
                                <button type="button" class="remove-instruction" onclick="removeInstruction(this)">×</button>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="instruction-row">
                            <input type="number" name="StepNumber[]" value="1" min="1" class="step-number" required>
                            <input type="text" name="InstructionText[]" placeholder="Instruction text" class="instruction-text" required>
                            <button type="button" class="remove-instruction" onclick="removeInstruction(this)">×</button>
                        </div>
                    <?php endif; ?>
                </div>
                <button type="button" onclick="addInstruction()" class="add-instruction-btn">+ Add Instruction</button>
            </div>

            <div class="form-group">
                <label for="Attachment">Attachment:</label>
                <input type="text" id="Attachment" name="Attachment" 
                       placeholder="Enter YouTube video URL"
                       value="<?=htmlspecialchars($exercise->Attachment)?>">
                <div id="video-preview" class="video-preview-container">
                    <?php if (!empty($exercise->Attachment)): ?>
                        <iframe 
                            width="100%" 
                            height="200" 
                            src="<?= htmlspecialchars($exercise->Attachment) ?>"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    <?php else: ?>
                        <p>No video available</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="submitCloseBtns">
                <button type="button" class="closeBtn" onclick="history.back()">Close</button>
                <button type="submit" class="submitBtn">Update Exercise</button>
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