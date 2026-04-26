<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=htmlspecialchars($data['PlanName'] ?? "-")?></title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/current_workout_plan.css">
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
                    <h1><?=htmlspecialchars($data['PlanName']  ?? "-")?></h1>
                    <span class="plan-status active"><?=htmlspecialchars($data['Status'] ?? "-")?></span> 
                </div>
                <div class="plan-meta">
                    <div class="meta-item">
                        <span class="label">Started:</span>
                        <span class="value"><?=htmlspecialchars((new DateTime($data['StartDate']  ?? "-"))->format('j F, Y'))?></span>
                    </div>
                    <div class="meta-item">
                        <span class="label">Duration:</span>
                        <span class="value"><?=htmlspecialchars($data['Duration'] ?? "-")?> week(s)</span>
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

            <div class="plan-details">
                <div class="details-card">
                    <h2>Plan Overview</h2>
                    <p><?=htmlspecialchars($data['Description'] ?? "-")?></p>
                    <div class="goals">
                        <h3>Primary Goals</h3>
                        <ul>
                            <li>Increase muscle mass</li>
                            <li>Improve strength</li>
                            <li>Enhance form and technique</li>
                        </ul>
                    </div>
                </div>

                <div class="schedule-card">
                    <div class="schedule-header"> 
                        <h2>Workout Schedule</h2>
                    </div> 
                    <?php if(!empty($data['WorkoutCategories'])):?>
                    <div class="workout-days">
                        <?php foreach ($data['WorkoutCategories'] as $category):?>
                            <div class="day-card">
                                <h3><?=htmlspecialchars($category->Name)?></h3>
                                <?php foreach($category->WorkoutSections as $section) :?>
                                    <p class="workout-type"><?=htmlspecialchars($section->Name)?></p>
                                    <ul class="exercise-list">
                                        <?php foreach ($section->WorkoutExercises as $exercise):?>
                                        <li><?=htmlspecialchars($exercise->Name)?> - <?=htmlspecialchars($exercise->Sets)?>x<?=htmlspecialchars($exercise->Reps)?></li>
                                        <?php endforeach ?>
                                    </ul>
                                <?php endforeach ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else:?>
                        <div>
                            <p>No Schedule Available</p>
                        </div>
                    <?php endif?>


                </div>

                <div class="tracking-card">
                    <h2>Progress Tracking</h2>
                    <div class="tracking-stats">
                        <div class="stat-item">
                            <span class="stat-label">Completed Workouts</span>
                            <span class="stat-value">18/36</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Avg. Intensity</span>
                            <span class="stat-value">7.5/10</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Consistency</span>
                            <span class="stat-value">85%</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <button class="complete-btn" onclick="openModal()">Mark as Complete</button>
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