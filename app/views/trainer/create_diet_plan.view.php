<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Diet Plan</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/create_diet_plan.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
</head>
<body>
    <?php include 'sidebar.view.php'; ?>  
    <div class="main-content" id="main-content">
        <button onclick="window.history.back()" class="back-btn"> 
            ← Back
        </button>
        
        <div class="plan-container">
            <h1>Create New Diet Plan</h1>
            
            <form class="plan-form" enctype="multipart/form-data" id="dietPlanForm" action="<?=ROOT?>/TrainerController/new_diet_plan" method="POST">
                <input type="hidden" name="clientID" value="<?=$_GET['url'] ? explode('/', $_GET['url'])[2] : ''?>" id="clientID">    
                <div class="form-section">
                    <h2>Basic Information</h2>
                    <div class="flexrow">
                        <div>
                            <label for="planName">Diet Plan Name</label>
                            <input type="text" id="planName" name="planName" required>
                        </div>
                    </div>
                    <div class="flexrow">
                        <div>
                            <label for="startDate">Start Date</label>
                            <input type="date" id="startDate" name="startDate" required>
                        </div>
                        
                        <div>
                            <label for="endDate">End Date</label>
                            <input type="date" id="endDate" name="endDate" min="1" required>
                        </div>
                    </div>

                    <label for="planNotes">General Notes:</label>
                    <textarea id="planNotes" name="planNotes" placeholder="Enter any general notes about this workout plan"></textarea>

                    <label for="routineExample">Weekly Routine Example:</label>
                    <textarea id="routineExample" name="routineExample" placeholder="E.g., Monday: Upper Body, Tuesday: Rest, etc."></textarea>
                </div>

                <div class="form-section">
                    <h2>Diet Goals</h2>
                    <div class="form-group">
                        <label for="meals">Meals per Day</label>
                        <input type="number" id="meals" name="meals" min="1" max="6" required>
                    </div>

                    <div class="flexrow">
                        <div >
                            <label for="calories">Target Calories (kcal)</label>
                            <input type="number" id="calories" name="calories" min="0" required>
                        </div>
                        
                        <div>
                            <label for="protein">Target Protein (g)</label>
                            <input type="number" id="protein" name="protein" required>
                        </div>
                    </div>
                    <div class="flexrow">
                        <div >
                            <label for="carbs">Target Carbs (g)</label>
                            <input type="number" id="carbs" name="carbs" min="0" required>
                        </div>
                        
                        <div>
                            <label for="fat">Target Fats (g)</label>
                            <input type="number" id="fats" name="fat" required>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2>Meal Plan</h2>
                    <p>Create categories for the workout plan (e.g., Upper Body, Lower Body, Cardio)</p>

                    <div id="categoriesContainer" class="categories">
                        <!-- Categories will be added here -->
                    </div>

                    <button type="button" id="addCategoryBtn" class="btn-secondary">+ Add Mealtime</button>
                </div>
                <div class="form-section">
                    <h2>Additional Notes</h2>
                    <p>Add specific instructions or notes for this workout plan</p>

                    <div id="notesContainer">
                        <!-- Notes will be added here -->
                    </div>

                    <button type="button" id="addNoteBtn" class="btn-secondary">+ Add Note</button>
                </div>

                <div class="form-actions">
                    <button type="button" class="cancel-btn" onclick="window.history.back()">Cancel</button>
                    <button type="submit" class="submit-btn">Create Diet Plan</button>
                </div>
            </form>
        </div>
    </div>

    <template id="categoryTemplate">
        <div class="card category-card" data-id="{{categoryId}}">
            <div class="card-header">
                <h3>
                    <span class="move-handle">☰</span> 
                    <span class="category-name">New Mealtime</span>
                    <i class="fas fa-chevron-down toggle-arrow category-toggle"></i>
                </h3>
                <div class="card-tools">
                    <button type="button" class="icon-button delete-category">🗑️</button>
                </div>
            </div>
            <div class="category-content">
                <div class="category-form">
                    <div class="flexrow">
                        <div class="mealtime-select-container">
                            <label>Mealtime</label>
                            <div class="custom-select">
                                <input type="text" class="mealtime-search" placeholder="Search mealtimes...">
                                <input type="hidden" class="mealtime-id" name="mealtime_id[]">
                                <input type="text" class="mealtime-name-input" placeholder="Selected mealtime" readonly>
                                <div class="mealtime-dropdown">
                                    <ul class="mealtime-options">
                                        <!-- Mealtime options will be populated dynamically -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sections-container">
                    <!-- Sections will be added here -->
                </div>
                <div class="desserts-container">
                    <!-- Desserts will be added here -->
                </div>

                <button type="button" class="add-section-btn btn-secondary">+ Add Meals</button>
                <button type="button" class="add-dessert-btn btn-secondary">+ Add Desserts</button>
            </div>
        </div>
    </template>

    <template id="sectionTemplate">
        <div class="card section-card" >
                <div class="section-form">
                    <div class="flexrow">
                        <div class = "meal-select-container">
                            <label>Meal:</label>
                            <div class="custom-select">
                                <input type="text" class="meal-search" placeholder="Search meals...">
                                <input type="hidden" class="meal-id" name="meal_id[]">
                                <input type="text" class="section-name-input" placeholder="Selected meal" readonly>
                                <div class="meal-dropdown">
                                    <ul class="meal-options">
                                        <!-- Meal options will be populated dynamically -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                            <div class="card-tools">
                                <button type="button" class="icon-button delete-section">🗑️</button>
                            </div>
                    </div>
                </div>
        </div>
    </template>

    <template id="dessertTemplate">
        <div class="card dessert-card" data-id="{{dessertId}}">
                <div class="dessert-form">
                    <div class="flexrow">
                        <div class="dessert-select-container">
                            <label>Dessert:</label>
                            <div class="custom-select">
                                <input type="text" class="dessert-search" placeholder="Search desserts...">
                                <input type="hidden" class="dessert-id" name="dessert_id[]">
                                <input type="text" class="dessert-name-input" placeholder="Selected dessert" readonly>
                                <div class="dessert-dropdown">
                                    <ul class="dessert-options">
                                        <!-- Dessert options will be populated dynamically -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <button type="button" class="icon-button delete-dessert">🗑️</button>
                        </div>
                    </div>
                </div>
        </div>
    </template>

    <template id="noteTemplate">
        <div class="card note-card" data-id="{{noteId}}">
            <div class="card-header">
                <h4><span class="move-handle">☰</span> Note</h4>
                <div class="card-tools">
                    <button type="button" class="icon-button delete-note">🗑️</button>
                </div>
            </div>
            
            <div class="note-form">
                <div>
                    <label>Content:</label>
                    <textarea class="note-content" placeholder="Enter note content"></textarea>
                </div>
            </div>
        </div>
    </template>
    <script>
        const ROOT = '<?=ROOT?>';
    </script>
    <script>
        const mealsData = <?php echo json_encode($meals ?? []); ?>;
        const mealtimesData = <?php echo json_encode($mealtimes ?? []); ?>;
        const dessertsData = <?php echo json_encode($desserts ?? []); ?>;
    </script>

    <script>
        // Add this JavaScript for the range input functionality
        document.querySelectorAll('input[type="range"]').forEach(input => {
            const valueDisplay = input.nextElementSibling;
            input.addEventListener('input', () => {
                valueDisplay.textContent = input.value + '%';
            });
        });
    </script>

    <script src = "<?=ROOT?>/assets/js/Trainer/create_diet.js"></script>

</body>
</html>