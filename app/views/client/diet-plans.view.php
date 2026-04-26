<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <title>Plans</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Client/dietplan.css" />
</head>

<body>
    <div class="container">
        <div class="main-content">
            <?php if(!empty($data['planName'])):?>
            <div class="plan-header">
                <div class="plan-title">
                    <h1><?=htmlspecialchars($data['planName'] ?? "")?></h1>
                    <span class="plan-badge"><?=htmlspecialchars($data['status']) ?? ""?></span>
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
                                if(empty($data['StartDate']) || empty($data['EndDate'])) {
                                    echo "N/A";
                                    return;
                                }
                                $currentWeek = ceil($data['days_since_start'] / 7);
                                $totalWeeks = ceil($data['duration'] / 7);
                                echo "Week $currentWeek of $totalWeeks";
                            ?>
                        </span>
                    </div>
                </div>
                <div class="plan-description">
                    <p><?=htmlspecialchars($data['planDescription'] ?? "") ?? ""?></p>
                </div>
            </div>

            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-value" id="consumedCalories">0</div>
                    <div class="stat-label">Daily Calories</div>
                    <div class="progress-percent">of <?php echo round($data['clientDietGoals']->Calories ?? "") ?> kcal
                    </div>
                    <div class="progress-bar">
                        <div class="progress-value" id="caloriesProgressBar"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="consumedProtein">0g</div>
                    <div class="stat-label">Protein</div>
                    <div class="progress-percent">of <?php echo round($data['clientDietGoals']->Protein ?? "")?>g</div>
                    <div class="progress-bar">
                        <div class="progress-value" id="proteinProgressBar"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="consumedCarbs">0g</div>
                    <div class="stat-label">Carbs</div>
                    <div class="progress-percent">of <?php echo round($data['clientDietGoals']->Carbs ?? "")?>g</div>
                    <div class="progress-bar">
                        <div class="progress-value" id="carbsProgressBar"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="consumedFats">0g</div>
                    <div class="stat-label">Fats</div>
                    <div class="progress-percent">of <?php echo round($data['clientDietGoals']->Fat ?? "")?>g</div>
                    <div class="progress-bar">
                        <div class="progress-value" id="fatsProgressBar"></div>
                    </div>
                </div>
            </div>

            <!-- Meal Plan -->
            <div class="meal-plan">
                <h2 class="section-title">Your Meal Plan</h2>
                <?php if(!empty($data['mealsByTime'])): ?>
                <div id="meal-schedule" class="meal-schedule">
                    <?php foreach($data['mealsByTime'] as $timeID => $timeGroup): ?>
                    <div class="meal-time-header">
                        <div class="meal-time-info">
                            <h3><?= htmlspecialchars($timeGroup['timeInfo']['name']) ?></h3>
                            <div class="tooltip-container">
                                <span class="info-icon">i</span>
                                <div class="tooltip"><?= htmlspecialchars($timeGroup['timeInfo']['description']) ?>
                                </div>
                            </div>
                        </div>
                        <div class="arrow-below">&#9650;</div>
                    </div>

                    <div class="meal-selection">
                        <?php foreach($timeGroup['meals'] as $item): ?>
                        <?php 
                                    $isDessert = isset($item->isDessert);
                                    $itemId = $isDessert ? $item->DessertID : $item->MealID;
                                    $itemName = $isDessert ? $item->DessertName : $item->MealName;
                                    $itemImage = $isDessert ? $item->Image : $item->MealImage;
                                    $itemCategory = $isDessert ? 'Dessert' : $item->MCategoryName;
                                    $itemCalories = round($item->Calories);
                                    $itemCarbs = round($item->Carbs);
                                    $itemFat = round($item->Fat);
                                    $itemProtein = round($item->Protein);
                                ?>
                        <div class="meal-option">
                            <div class="meal-checkbox">
                                <label>
                                    <input type="checkbox" name="consumed_meals[]" value="<?=$itemId?>"
                                        data-mealtime="<?=$timeID?>" data-meal="<?=$itemId?>"
                                        data-plan="<?=$data['planID']?>"
                                        data-type="<?=$isDessert ? 'dessert' : 'meal'?>"
                                        class="meal-check meal-consumed" <?php 
                                                    if($isDessert) {
                                                        echo in_array($itemId, $data['loggedDesserts']) ? 'checked' : '';
                                                    } else {
                                                        echo in_array($itemId, $data['loggedMeals']) ? 'checked' : '';
                                                    }
                                                ?>>
                                    <i class="fas fa-check"></i>
                                </label>
                            </div>
                            <a href="<?=ROOT?>/<?=$isDessert ? 'Dessert' : 'DietCard'?>/mealInfo/<?=$itemId?>"
                                class="meal-details">
                                <div class="meal-info">
                                    <div>
                                        <div class="meal-name"><?=htmlspecialchars($itemName)?></div>
                                        <p class="meal-category"><?=htmlspecialchars($itemCategory)?></p>
                                        <div class="meal-macros">
                                            <?php if (!$isDessert): ?>
                                            <span>P: <?=htmlspecialchars($itemProtein)?> g</span>
                                            <span>C: <?=htmlspecialchars($itemCarbs)?> g</span>
                                            <span>F: <?=htmlspecialchars($itemFat)?> g</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="meal-calories"><?=htmlspecialchars($itemCalories)?> kcal</div>
                                </div>
                            </a>
                            <?php if (!empty($itemImage)): ?>
                            <img src="<?=ROOT?>/uploads/<?=$isDessert ? 'desserts' : 'meals'?>/<?=basename($itemImage)?>"
                                alt="<?=htmlspecialchars($itemName)?>" class="meal-thumbnail">
                            <?php else: ?>
                            <div class="meal-image-placeholder">
                                <img src="https://placehold.co/60x60?text=<?=urlencode($itemName)?>"
                                    style="border-radius:5px; margin-left:12px;">
                            </div>
                            <?php endif; ?>
                            <div class="submit-container">
                                <button class="submit-button" data-mealtime="<?= $timeID ?>"
                                    data-client="<?=$data['clientID']?>" data-meal="<?=$itemId?>"
                                    data-plan="<?=$data['planID']?>" data-type="<?=$isDessert ? 'dessert' : 'meal'?>">
                                    Log
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="meal-schedule">
                    <p class="no-meals" style="padding: 30px; text-align: center;">No meals assigned to your plan yet.
                    </p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Instructions Section -->
            <h2 class="section-title">Notes & Instructions</h2>
            <p class="section-description">Please read these guidelines carefully for the best results</p>
            <div class="instructions-section">
                <div class="instructions-grid">
                    <?php if(!empty($data['normalInstructs'])):?>
                    <?php foreach($data['normalInstructs'] as $instruction): ?>
                    <div class="instruction-item">
                        <p><?=htmlspecialchars($instruction->InstrucText)?></p>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <div class="instruction-item">
                        <p>No instructions available.</p>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($data['importantInstructs'])):?>
                    <?php foreach($data['importantInstructs'] as $instruction): ?>
                    <div class="important-note">
                        <p><?=htmlspecialchars($instruction->InstrucText)?></p>
                    </div>
                    <?php endforeach;?>
                    <?php else: ?>
                    <div class="important-note">
                        <p>No important instructions available.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="no-plan">
                <h2>No Diet Plan Assigned</h2>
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
        <script>
        const ROOT = '<?=ROOT?>';
        </script>
        <script src="<?=ROOT?>/assets/js/Client/dietplan.js"></script>
</body>

</html>