<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Plans</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Client/workoutplan.css" rel="stylesheet" />
</head>

<body>
    <div class="container">
        <?php if(!empty($data['planName'])):?>

        <div class="plan-header">
            <div class="plan-title">
                <h1><?=htmlspecialchars($data['planName']  ?? "-")?></h1>
                <span class="plan-badge"><?=htmlspecialchars($data['planLevel'])?></span>
            </div>

            <div class="plan-meta">
                <div class="meta-item">
                    <span>📅</span>
                    <span>
                        <?php 
                            if(!empty($data['StartDate']) && !empty($data['EndDate'])) {
                                $startDate = date('F j', strtotime($data['StartDate']));
                                $endDate = date('F j, Y', strtotime($data['EndDate']));
                            } else {
                                $startDate = "N/A";
                                $endDate = "N/A";
                            }
                            echo htmlspecialchars($startDate) . " - " . htmlspecialchars($endDate);
                        ?>
                    </span>
                </div>
                <div class="meta-item">
                    <span>📊</span>
                    <span>
                        <?php
                            if(!empty($data['StartDate']) && !empty($data['EndDate'])) {
                            $currentWeek = ceil($data['days_since_start'] / 7);
                            $totalWeeks = ceil($data['duration'] / 7);
                            echo "Week $currentWeek of $totalWeeks";
                            } else {
                                echo "N/A";
                            }
                        ?>
                    </span>
                </div>
            </div>

            <div class="plan-description">
                <p><?=htmlspecialchars($data['planDescription'] ?? "")?></p>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-value"><?=htmlspecialchars($data['loggedCount'] ?? "")?></div>
                <div class="stat-label">Workouts Completed</div>
                <div class="progress-bar">
                    <div class="progress-value" style="width: <?=$data['loggedPercent'] ?? ""?>%"></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?=htmlspecialchars($data['days_since_start'] ?? "")?></div>
                <div class="stat-label">Days Since Start</div>
                <div class="progress-bar">
                    <div class="progress-value"
                        style="width: <?=($data['duration'] > 0) ? min(($data['days_since_start'] / $data['duration']) * 100, 100) : 0?>%">
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?=htmlspecialchars($data['total_categories'] ?? "")?></div>
                <div class="stat-label">Categories</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?=htmlspecialchars($data['total_exercises'] ?? "")?></div>
                <div class="stat-label">Exercises</div>
            </div>
        </div>
        <?php if (!empty($data['structured_workout'])): ?>
        <?php foreach($data['structured_workout'] as $categoryData): ?>
        <div class="category-card">
            <div class="category-header">
                <div class="category-name"><?=htmlspecialchars($categoryData['category_info']->Name)?></div>
                <div class="category-meta"><?=htmlspecialchars($categoryData['category_info']->Frequency)?></div>
            </div>
            <?php foreach($categoryData['sections'] as $sectionData): ?>
            <div class="section-card">
                <div class="section-header expanded">
                    <div class="section-title">
                        <span><?=htmlspecialchars($sectionData['section_info']->Name)?></span>
                    </div>
                    <div class="section-toggle">▾</div>
                </div>
                <div class="exercise-list">
                    <?php foreach($sectionData['exercises'] as $exercise): ?>
                    <div class="exercise-wrapper">
                        <div class="exercise-item ">
                            <div class="exercise-checkbox">
                                <label>
                                    <input type="checkbox" name="exercise_done[]"
                                        value="<?=$exercise->ClientExerciseID?>"
                                        data-exercise="<?=$exercise->ClientExerciseID?>"
                                        data-plan="<?=$categoryData['category_info']->ClientPlanID?>"
                                        class="exercise-check exercise-done" <?php 
                                                        echo in_array($exercise->ClientExerciseID, $data['loggedExercises']) ? 'checked' : '';
                                                    ?>>
                                    <i class="fas fa-check"></i>
                                </label>
                            </div>
                            <a href="<?=ROOT?>/WorkoutCard/exerciseInfo/<?=$exercise->ClientExerciseID?>">
                                <div class="exercise-name"><?=htmlspecialchars($exercise->Name)?></div>
                            </a>
                            <div class="exercise-details">
                                <div class="detail">
                                    <span>Sets:</span>
                                    <strong><?=htmlspecialchars($exercise->Sets)?></strong>
                                </div>
                                <div class="detail">
                                    <span>Reps:</span>
                                    <strong><?=htmlspecialchars($exercise->Reps)?></strong>
                                </div>
                                <div class="detail">
                                    <span>Rest:</span>
                                    <strong><?=htmlspecialchars($exercise->RestTime)?></strong>
                                </div>
                            </div>
                            <div class="exercise-actions">
                                <?php if(!empty($exercise->Notes)): ?>
                                <?php error_log("Adding notes button for exercise: " . $exercise->ExerciseID); ?>
                                <button class="btn btn-outline toggle-notes"
                                    data-target="notes-<?=htmlspecialchars($exercise->ExerciseID)?>">
                                    Notes
                                </button>
                                <?php endif; ?>
                                <button class="btn btn-primary submit-button" data-client="<?=$data['clientID']?>"
                                    data-exercise="<?=$exercise->ClientExerciseID?>"
                                    data-plan="<?=$categoryData['category_info']->ClientPlanID?>">
                                    Log
                                </button>
                            </div>
                        </div>
                        <?php if(!empty($exercise->Notes)): ?>
                        <div class="notes-section hidden" id="notes-<?=htmlspecialchars($exercise->ExerciseID)?>">
                            <li><?=htmlspecialchars($exercise->Notes)?></li>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
        <div class="workout-notes">
            <h3>Notes</h3>
            <ul class="notes-list">
                <?php foreach($data['clientWorkoutNotes'] as $note):?>
                <li><?=htmlspecialchars($note->Content)?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php else: ?>
        <p>No workout plans available.</p>
        <?php endif; ?>
        <?php else:?>
        <div class="no-plan">
            <h2>No Workout Plan Assigned</h2>
            <p>Please contact your trainer for more information.</p>
        </div>
        <?php endif; ?>
        <?php if(!empty($data['planName'])):?>
        <div class="feedback-container">
            <div class="feedback-form" id="feedbackForm">
                <div class="header">
                    <h1>Your Feedback Matters</h1>
                    <p class="subtitle">Help us improve with your valuable insights</p>
                </div>

                <form id="feedbackForm" method="POST"
                    action="<?=ROOT?>/PlanFeedback/create/<?=$data['planID']?>/<?=$data['trainerID']?>/<?=$data['clientID']?>">
                    <div class="form-group">

                        <label for="feedback">Please share your thoughts:</label>
                        <textarea id="feedback" name="feedbackcontent"
                            placeholder="Tell us what you think..."></textarea>
                    </div>

                    <div class="rating-container">
                        <label>How would you rate your experience?</label>
                        <div class="rating">
                            <input type="radio" id="star5" name="rating" value="5" /><label for="star5">★</label>
                            <input type="radio" id="star4" name="rating" value="4" /><label for="star4">★</label>
                            <input type="radio" id="star3" name="rating" value="3" /><label for="star3">★</label>
                            <input type="radio" id="star2" name="rating" value="2" /><label for="star2">★</label>
                            <input type="radio" id="star1" name="rating" value="1" /><label for="star1">★</label>
                        </div>
                    </div>
                    <button type="submit" id="submitButton">Submit Feedback</button>
                </form>
            </div>
        </div>
        <?php else:?>
        <div></div>
        <?php endif;?>
    </div>
    <script src="<?=ROOT?>/assets/js/Client/workoutplan.js"></script>
</body>

</html>