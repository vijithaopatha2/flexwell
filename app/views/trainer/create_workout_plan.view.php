<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Plan</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/create_workout_plan.css">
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
            <h1>Create New Workout Plan</h1>
            
            <form class="plan-form" enctype="multipart/form-data" id="workoutPlanForm" action="<?=ROOT?>/TrainerController/new_workout_plan" method="POST">
                <input type="hidden" name="clientID" value="<?=$_GET['url'] ? explode('/', $_GET['url'])[2] : ''?>">
                <div class="form-section">
                    <h2>Workout Plan Details</h2>
                    <div class="flexrow">
                        <div>
                            <label for="planTitle">Plan Title:</label>
                            <input type="text" id="planTitle" name="planTitle" required placeholder="e.g., Summer Strength Program">
                        </div>
                        <div>
                            <label for="planLevel">Fitness Level:</label>
                            <select id="planLevel" name="planLevel">
                                <option value="Beginner">Beginner</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Advanced">Advanced</option>
                            </select>
                        </div>
                    </div>
                    <div class="flexrow">
                        <div>
                            <label for="startDate">Start Date:</label>
                            <input type="date" id="startDate" name="startDate" style="color: white;">
                        </div>
                        <div>
                            <label for="endDate">End Date:</label>
                            <input type="date" id="endDate" name="endDate" style="color: white;">
                        </div>
                    </div>

                    <label for="planNotes">General Notes:</label>
                    <textarea id="planNotes" name="planNotes" placeholder="Enter any general notes about this workout plan"></textarea>

                    <label for="routineExample">Weekly Routine Example:</label>
                    <textarea id="routineExample" name="routineExample" placeholder="E.g., Monday: Upper Body, Tuesday: Rest, etc."></textarea>
                </div>

                <div class="form-section">
                    <h2>Workout Categories</h2>
                    <p>Create categories for the workout plan (e.g., Upper Body, Lower Body, Cardio)</p>

                    <div id="categoriesContainer" class="categories">
                        <!-- Categories will be added here -->
                    </div>

                    <button type="button" id="addCategoryBtn" class="btn-secondary">+ Add Category</button>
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
                    <button type="submit" class="submit-btn">Create Plan</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Templates -->
    <template id="categoryTemplate">
        <div class="card category-card" data-id="{{categoryId}}">
            <div class="card-header">
                <h3>
                    <span class="move-handle">☰</span> 
                    <span class="category-name">New Category</span>
                    <i class="fas fa-chevron-down toggle-arrow category-toggle"></i>
                </h3>
                <div class="card-tools">
                    <button type="button" class="icon-button edit-category">✏️</button>
                    <button type="button" class="icon-button delete-category">🗑️</button>
                </div>
            </div>
            <div class="category-content">
                <div class="category-form">
                    <div class="flexrow">
                        <div>
                            <label>Category Name:</label>
                            <input type="text" class="category-name-input" placeholder="e.g., Upper Body">
                        </div>
                        <div>
                            <label>Frequency:</label>
                            <input type="text" class="category-frequency" placeholder="e.g., 2x per week">
                        </div>
                    </div>
                </div>

                <div class="sections-container">
                    <!-- Sections will be added here -->
                </div>

                <button type="button" class="add-section-btn btn-secondary">+ Add Section</button>
            </div>
        </div>
    </template>

    <template id="sectionTemplate">
        <div class="card section-card" data-id="{{sectionId}}">
            <div class="card-header">
                <h4>
                    <span class="move-handle">☰</span> 
                    <span class="section-name">New Section</span>
                    <i class="fas fa-chevron-down toggle-arrow category-toggle"></i>
                </h4>
                <div class="card-tools">
                    <button type="button" class="icon-button edit-section">✏️</button>
                    <button type="button" class="icon-button delete-section">🗑️</button>
                </div>
            </div>
            <div class="section-content">
                <div class="section-form">
                    <div class="flexrow">
                        <div>
                            <label>Section Name:</label>
                            <input type="text" class="section-name-input" placeholder="e.g., Chest & Triceps">
                        </div>
                    </div>
                    <div>
                        <label>Description:</label>
                        <textarea class="section-description" placeholder="Description or instructions for this section"></textarea>
                    </div>
                </div>

                <div class="exercises-container">
                    <!-- Exercises will be added here -->
                </div>

                <button type="button" class="add-exercise-btn btn-secondary">+ Add Exercise</button>
            </div>
        </div>
    </template>

   <!-- Replace the existing exercise template with this -->
    <template id="exerciseTemplate">
        <div class="card exercise-card" data-id="{{exerciseId}}">
            <div class="card-header">
                <h4>
                    <span class="move-handle">☰</span> 
                    <span class="exercise-name">New Exercise</span>
                    <i class="fas fa-chevron-down toggle-arrow category-toggle"></i>
                </h4>
                <div class="card-tools">
                    <button type="button" class="icon-button edit-exercise">✏️</button>
                    <button type="button" class="icon-button delete-exercise">🗑️</button>
                </div>
            </div>
            <div>
                <div class="exercise-form">
                    <div class="select-wrapper">
                        <input type="text" class="exercise-search" placeholder="Search exercises...">
                        <select class="exercise-selector" required>
                            <?php if(!empty($data['exercises'])):?>
                            <option value="">Select an exercise</option>
                            <?php foreach($data['exercises'] as $exercise): ?>
                                <option value="<?= $exercise->ExerciseID ?>" 
                                        data-name="<?= htmlspecialchars($exercise->ExerciseName) ?>"
                                        data-muscle="<?= htmlspecialchars($exercise->PrimaryMuscleGroup) ?>"
                                        data-equipment="<?= htmlspecialchars($exercise->EquipmentName) ?>"
                                        data-category="<?= htmlspecialchars($exercise->CategoryName) ?>">
                                    <?= htmlspecialchars($exercise->ExerciseName) ?> 
                                    (<?= htmlspecialchars($exercise->PrimaryMuscleGroup) ?>)
                                </option>
                            <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">No exercises available</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="flexrow">
                        <div>
                            <label>Sets:</label>
                            <input type="number" class="exercise-sets" min="1" placeholder="e.g., 3">
                        </div>
                        <div>
                            <label>Reps:</label>
                            <input type="text" class="exercise-reps" placeholder="e.g., 8-10 or 12">
                        </div>
                    </div>
                    
                    <div class="flexrow">
                        <div>
                            <label>Duration (optional):</label>
                            <input type="text" class="exercise-duration" placeholder="e.g., 30 sec">
                        </div>
                        <div>
                            <label>Rest Time (seconds):</label>
                            <input type="number" class="exercise-rest" min="0" placeholder="e.g., 60">
                        </div>
                    </div>
                    
                    <div>
                        <label>Notes:</label>
                        <textarea class="exercise-notes" placeholder="Additional notes for this exercise"></textarea>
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

    <script src="<?=ROOT?>/assets/js/trainer/createWorkoutPlan.js"></script>
</body>
</html>