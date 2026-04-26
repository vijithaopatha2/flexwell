<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=htmlspecialchars($data['PlanName'] ?? "Diet Plan")?></title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/current_diet_plan.css">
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
            <div class="plan-header">
                <div class="plan-title">
                    <h1><?=htmlspecialchars($data['PlanName'] ?? "")?></h1>
                    <span class="plan-status active"><?=htmlspecialchars($data['Status'] ?? "")?></span>
                </div>
                <div class="plan-meta">
                    <div class="meta-item">
                        <span class="label">Started:</span>
                        <span class="value"><?=htmlspecialchars((new DateTime($data['StartDate'] ?? ""))->format('F j, Y'))?></span>
                    </div>
                    <div class="meta-item">
                        <span class="label">Duration:</span>
                        <span class="value"><?=htmlspecialchars($data['Duration']) ?? ""?> week(s)</span>
                    </div>
                    <div class="meta-item">
                        <span class="label">Progress:</span>
                        <span class="value">
                            <?php
                                $currentWeek = ceil($data['DaysSinceStart'] / 7) ?? 0;
                                $totalWeeks = ceil($data['Duration'] / 7) ?? 0;
                                echo "Week $currentWeek of $totalWeeks";
                            ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="progress-section">
                <h2>Overall Progress</h2>
                <div class="progress-bar">
                    <div class="progress" style="width: 45%">45%</div>
                </div>
            </div>

            <div class="nutrition-overview">
                <div class="macro-card">
                    <h2>Daily Targets</h2>
                    <div class="macro-grid">
                        <div class="macro-item">
                            <span class="macro-label">Calories</span>
                            <span class="macro-value"><?=htmlspecialchars($data['Calories']) ?? ""?></span>
                            <span class="macro-unit">kcal</span>
                        </div>
                        <div class="macro-item">
                            <span class="macro-label">Protein</span>
                            <span class="macro-value"><?=htmlspecialchars($data['Protein']) ?? ""?></span>
                            <span class="macro-unit">g</span>
                        </div>
                        <div class="macro-item">
                            <span class="macro-label">Carbs</span>
                            <span class="macro-value"><?=htmlspecialchars($data['Carbs']) ?? ""?></span>
                            <span class="macro-unit">g</span>
                        </div>
                        <div class="macro-item">
                            <span class="macro-label">Fats</span>
                            <span class="macro-value"><?=htmlspecialchars($data['Fat']) ?? ""?></span>
                            <span class="macro-unit">g</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="meal-schedule">
                <div class="schedule-header">
                    <h2>Daily Meal Schedule</h2>
                    <!--<button class="edit-btn" onclick="window.location.href='<?=ROOT?>/TrainerController'">Edit Meals</button>-->
                </div>
                <?php if(!empty($data['MealsByTime'])):?>
                <div class="meals-grid">
                    <?php foreach ($data['MealsByTime'] as $mealTime): ?>    
                        <div class="meal-card">
                            <div class="meal-header">
                                <h3><?=htmlspecialchars($mealTime['timeInfo']['name']) ?? ""?></h3>
                            </div>
                            <?php foreach ($mealTime['meals'] as $item):?>
                                <div class="meal-content">
                                    <?php 
                                        $isDessert = isset($item->isDessert);
                                        $itemName = $isDessert ? $item->DessertName : $item->MealName;
                                        $itemCalories = $item->Calories; 
                                        $itemProtein = $item->Protein;
                                        $itemCarbs = $item->Carbs;
                                        $itemFat = $item->Fat;
                                    ?>
                                    <div class="meal-item">
                                        <span class="item-name"><?=htmlspecialchars($itemName) ?? ""?></span>
                                        <span class="item-calories"><?=htmlspecialchars($itemCalories) ?? ""?> kcal</span>
                                    </div>
                                    <div class="meal-macros">
                                        <span>P: <?=htmlspecialchars($itemProtein) ?? ""?>g</span>
                                        <span>C: <?=htmlspecialchars($itemCarbs) ?? ""?>g</span>
                                        <span>F: <?=htmlspecialchars($itemFat) ?? ""?>g</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div> 
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <div class="no-meals">
                        <p>No meals scheduled for today.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="notes-section">
                <h2>Dietary Notes</h2>
                <div class="notes-content">
                    <div class="dietary-restrictions">
                        <h3>Restrictions</h3>
                        <ul>
                            <li>Lactose intolerant - use alternatives</li>
                            <li>No artificial sweeteners</li>
                        </ul>
                    </div>
                    <div class="additional-notes">
                        <h3>Additional Notes</h3>
                        <p>Drink at least 2L of water daily. Avoid eating 2 hours before bedtime.</p>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <button class="complete-btn" onclick="openModal()">Mark as Complete</button>
            </div>
        </div>
    </div>
</div>
<div id="completeModal" class="modal" style="display: none;">
    <div class="modal-content">
        <h2>Add a Note</h2>
        <textarea id="completionNote" placeholder="Enter your note here..."></textarea>
        <div class="modal-actions">
            <button onclick="submitCompletion()">Submit</button>
            <button onclick="closeModal()">Cancel</button>
        </div>
    </div>
<script> 
    function openModal() {
        document.getElementById('completeModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('completeModal').style.display = 'none';
    }

    function submitCompletion() {
        const note = document.getElementById('completionNote').value;
        if (note.trim() === '') {
            alert('Please enter a note before submitting.');
            return;
        }

        // Redirect to the mark_as_complete route with the note as a query parameter
        const planID = <?=json_encode($data['PlanID'])?>;
        const clientID = <?=json_encode($data['ClientID'])?>;
        const url = `<?=ROOT?>/TrainerController/mark_as_complete/${planID}/${clientID}?note=${encodeURIComponent(note)}`;
        window.location.href = url;
    }
</script>
</body>
</html>