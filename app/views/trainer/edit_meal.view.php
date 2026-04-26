<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/createeditmeal.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>
<body>
    <div id="editedModal" class="popup-modal" style="display: none;">
        <div class="popup-modal-content">
            <span class="popup-close-btn" onclick="closeEditedModal()">&times;</span>
            <h2>Success!</h2>
            <p>Meal updated successfully!</p> 
        </div>
    </div>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content" id="main-content">
    <h1 style="color:white; margin-bottom:10px;">Edit Meal</h1>
        <form action="<?=ROOT?>/MealController/edit/<?=$meal -> MealID?>" method="POST" enctype="multipart/form-data" class="meal-form">
            <div class="form-group">
                <label for="title">Meal Name:</label>
                <input type="text" id="title" name="title" required value="<?=htmlspecialchars($meal->MealName)?>" class="form-input">
            </div>
            <div class="form-group">
                <label>Ingredients:</label>
                <div id="ingredients-container">
                    <?php if($data['ingredients']): ?>
                        <?php foreach ($data['ingredients'] as $ing): ?>
                        <div class="ingredient-row">
                            <div class="select-container">
                                <input type="text" 
                                    class="ingredient-search" 
                                    placeholder="Search ingredient..."
                                    autocomplete="off">
                                <select name="ingredient[]" required class="ingredient-select">
                                    <option value="">Select an ingredient</option>
                                    <?php foreach ($data['mealIngredients'] as $ingredient): ?>
                                        <option value="<?=$ingredient->IngredientID?>" 
                                            data-unit="<?=$ingredient->PortionDescription?>">
                                            <?=$ingredient->IngredientName?>
                                        </option>
                                    <?php endforeach; ?>
                                        <option value="<?=$ing->IngredientID?>" 
                                            data-unit="<?=$ing->PortionDescription?>" selected>
                                            <?=htmlspecialchars($ing->IngredientName)?>
                                        </option>
                                </select>
                            </div>
                            <input type="number" name="quantity[]" min="0" step="0.01" placeholder="Quantity" required value= "<?=htmlspecialchars($ing->IngredientQuantity)?>">
                            <span class="unit-display" placeholder="Unit"><?=htmlspecialchars($ing->PortionDescription)?></span>
                            <input type="hidden" name="unit[]" class="unit-input" placeholder="Unit">
                            <button type="button" class="remove-ingredient" onclick="removeIngredient(this)">×</button>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="ingredient-row">
                            <div class="select-container">
                                <input type="text" 
                                    class="ingredient-search" 
                                    placeholder="Search ingredient..."
                                    autocomplete="off">
                                <select name="ingredient[]" class="ingredient-select" required>
                                    <option value="">Select an ingredient</option>
                                    <?php foreach ($data['mealIngredients'] as $ingredient): ?>
                                        <option value="<?=$ingredient->IngredientID?>" 
                                                data-unit="<?=$ingredient->PortionDescription?>">
                                            <?=$ingredient->IngredientName?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <input type="number" name="quantity[]" class="number-input" min="0" step="0.01" placeholder="Quantity" required>
                            <span class="unit-display" placeholder="Unit">Unit</span>
                            <input type="hidden" name="unit[]" class="unit-input" placeholder="Unit">
                            <button type="button" class="remove-ingredient" onclick="removeIngredient(this)">×</button>
                        </div>
                    <?php endif; ?>
                </div>
                <button type="button" onclick="addIngredient()" class="add-ingredient-btn">+ Add Ingredient</button>
            </div>

            <div class="form-group">
            <label>Instructions:</label>
                <div id="instructions-container">
                    <?php if ($data['instructions']): ?>
                        <?php foreach ($data['instructions'] as $index => $instruction): ?>
                            <div class="instruction-row">
                            <input type="number" name="StepNumber[]" 
                                value="<?= $index + 1 ?>" 
                                min="1" 
                                class="step-number" 
                                required>
                            <input type="text" name="InstrucText[]" 
                                value="<?= htmlspecialchars($instruction->InstrucText) ?>" 
                                class="instruction-text" 
                                required>    
                            <button type="button" class="remove-instruction" onclick="removeInstruction(this)">×</button>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="instruction-row">
                        <input type="number" name="StepNumber[]" placeholder="Step #" min="1" class="step-number" required>
                        <input type="text" name="InstrucText[]" placeholder="Instruction text" class="instruction-text" required>
                        <button type="button" class="remove-instruction" onclick="removeInstruction(this)">×</button>
                    </div>
                    <?php endif; ?>
                </div>
                <button type="button" onclick="addInstruction()" class="add-instruction-btn">+ Add Instruction</button>
            </div>

            <div class="form-group">
                <label for="meal_image">Meal Image:</label>
                <?php if (!empty($data['meal']->MealImage)): ?>
                    <?php 
                    $filename = basename($data['meal']->MealImage);
                    error_log("Image path debug: " . print_r([
                        'full_path' => $data['meal']->MealImage,
                        'filename' => $filename,
                        'constructed_url' => ROOT . '/public/uploads/meals/' . $filename
                    ], true));
                    ?>
                    <div class="current-image">
                        <img src="<?=ROOT?>/uploads/meals/<?=$filename?>" 
                            alt="Current meal image"
                            onerror="console.error('Failed to load:', this.src)">
                    </div>
                <?php endif; ?>
                <input type="file" 
                    id="meal_image" 
                    name="meal_image" 
                    accept="image/*" 
                    class="form-input">
            </div>

            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required class="form-input">
                    <?php if(!empty($data['mealCategories'])):?>
                    <option value="">Select a category</option>
                    <option value="<?=$data['meal']->MCategoryID?>" selected><?=htmlspecialchars($data['category'])?></option>
                    <?php foreach ($data['mealCategories'] as $category): ?>
                        <option value="<?=$category->MCategoryID?>"><?=$category->MCategoryName?></option>
                    <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">No categories available</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-actions">
                <div>
                <button type="button" class="closeBtn" onclick="history.back()">Close</button>
                </div>  
                <div>
                <button type="submit" class="submit-btn">Update</button>
                </div>
            </div>
        </form>
    </div>
    <script>
        const ROOT = '<?=ROOT?>';
    </script>  
    <script src="<?=ROOT?>/assets/js/Trainer/create_edit_meals.js"></script>
</body>
</html>