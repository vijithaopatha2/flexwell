<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=htmlspecialchars($data['PlanName'])?></title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/previous_workout_plan.css">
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
                    <h1><?=htmlspecialchars($data['PlanName']) ?? "-"?></h1>
                    <span class="plan-status completed"><?=htmlspecialchars($data['Status']) ?? "-"?></span>
                </div>
                <div class="plan-meta">
                    <div class="meta-item">
                        <span class="label">Period:</span>
                        <span class="value">
                            <?=htmlspecialchars((new DateTime($data['StartDate']))->format('F')) ?? "-"?> - 
                            <?=htmlspecialchars((new DateTime($data['EndDate']))->format('F, Y')) ?? "-"?>
                        </span>
                    </div>
                    <div class="meta-item">
                        <span class="label">Duration:</span>
                        <span class="value"><?=htmlspecialchars($data['Duration']) ?? "-"?> week(s)</span>
                    </div>
                    <div class="meta-item">
                        <span class="label">Completion Date:</span>
                        <span class="value"><?=htmlspecialchars((new DateTime($data['EndDate']))->format('j F, Y')) ?? "-"?></span>
                    </div>
                </div>
            </div>

            <div class="results-section">
                <h2>Program Results</h2>
                <div class="results-grid">
                    <div class="result-card">
                        <span class="result-label">Completion Rate</span>
                        <div class="circular-progress">
                            <div class="progress-circle" data-progress="92">
                                <span class="progress-value">92%</span>
                            </div>
                        </div>
                    </div>
                    <div class="result-card">
                        <span class="result-label">Weight Change</span>
                        <div class="result-value">
                            <span class="number">-4.5</span>
                            <span class="unit">kg</span>
                        </div>
                    </div>
                    <div class="result-card">
                        <span class="result-label">Strength Increase</span>
                        <div class="result-value">
                            <span class="number">+15</span>
                            <span class="unit">%</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="plan-details">
                <div class="details-card">
                    <h2>Program Overview</h2>
                    <p><?=htmlspecialchars($data['Description']) ?? "-"?></p>
                </div>

                <div class="tracking-card">
                    <h2>Final Statistics</h2>
                    <div class="tracking-stats">
                        <div class="stat-item">
                            <span class="stat-label">Total Workouts</span>
                            <span class="stat-value">22/24</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Avg. Intensity</span>
                            <span class="stat-value">8.5/10</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Consistency</span>
                            <span class="stat-value">92%</span>
                        </div>
                    </div>
                </div>

                <div class="schedule-card">
                    <h2>Program Schedule</h2>
                    <div class="workout-days">
                        <?php if(!empty($data['WorkoutCategories'])):?>
                        <?php foreach ($data['WorkoutCategories'] as $category):?>
                        <div class="day-card">
                                <h3><?=htmlspecialchars($category->Name)?></h3>
                                <?php foreach($category->WorkoutSections as $section) :?>
                                    <p class="workout-type"><?=htmlspecialchars($section->Name)?></p>
                                    <ul class="exercise-list">
                                        <?php foreach ($section->WorkoutExercises as $exercise):?>
                                        <li><?=htmlspecialchars($exercise->Name)?> - 30 min</li>
                                        <?php endforeach ?>
                                    </ul>
                                <?php endforeach ?>
                            </div>
                        <?php endforeach ?>
                        <?php else: ?>
                            <p>No workouts scheduled for this plan.</p>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="notes-section">
                <h2>Trainer's Notes</h2>
                <div class="notes-content">
                    <p><?=htmlspecialchars($data['FinalNote']) ?? "-"?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>