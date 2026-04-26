<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/createeditmeal.css">
    <script>
        window.ROOT = '<?=ROOT?>';
    </script>
</head>
<body> 
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content" id="main-content">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="flash-message error">
                <?= $_SESSION['error']; ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        <h1 style="color:white; margin-bottom:10px;">Create Meal</h1>
        <form action="<?=ROOT?>/MealController/create" method="POST" enctype="multipart/form-data" class="meal-form">
            <div class="form-group">
                <label for="title">Meal Name:</label>
                <input type="text" id="title" name="title" required class="form-input">
            </div>

            <div class="form-group">
                <label>Ingredients:</label>
                <div id="ingredients-container">
                    <div class="ingredient-row">
                        <div class="select-container">
                            <input type="text" 
                                class="ingredient-search" 
                                placeholder="Search ingredient..."
                                autocomplete="off">
                            <select name="ingredient[]" class="ingredient-select" required>
                                <?php if(!empty($data['mealIngredients'])):?>
                                    <option value="">Select an ingredient</option>
                                <?php foreach ($data['mealIngredients'] as $ingredient): ?>
                                    <option value="<?=$ingredient->IngredientID?>" 
                                            data-unit="<?=$ingredient->PortionDescription?>">
                                        <?=$ingredient->IngredientName?>
                                    </option>
                                <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="">No ingredients available</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <input type="number" name="quantity[]" class="number-input" min="0" step="0.01" placeholder="Quantity" required>
                        <span class="unit-display" placeholder="Unit">Unit</span>
                        <input type="hidden" name="unit[]" class="unit-input" placeholder="Unit">
                        <button type="button" class="remove-ingredient" onclick="removeIngredient(this)">×</button>
                    </div>
                </div>
                <button type="button" class="add-ingredient-btn" onclick="addIngredient()">+ Add Ingredient</button>
                </div>

            <div class="form-group">
            <label>Instructions:</label>
                <div id="instructions-container">
                    <div class="instruction-row">
                        <input type="number" name="StepNumber[]" placeholder="Step #" min="1" class="step-number" required>
                        <input type="text" name="InstrucText[]" placeholder="Instruction text" class="instruction-text" required>
                        <button type="button" class="remove-instruction" onclick="removeInstruction(this)">×</button>
                    </div>
                </div>
                <button type="button" class="add-instruction-btn" onclick="addInstruction()">+ Add Instruction</button>
            <div class="form-group">
                <label for="cover_image">Cover Image:</label>
                <input type="file" id="meal_image" name="meal_image" accept="image/*" class="form-input">
            </div>

            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required class="form-input">
                    <?php if(!empty($data['mealCategories'])):?>
                    <option value="">Select a category</option>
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
                <button type="submit" class="submit-btn">Create Meal</button>
                </div>
            </div>
        </form>
    </div>
    <script>
        const ROOT = '<?=ROOT?>';
    </script>
    <script src="<?=ROOT?>/assets/js/Trainer/create_edit_meals.js"></script>
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
</body>
</html>