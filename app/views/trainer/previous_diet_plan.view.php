<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=htmlspecialchars($data['PlanName'])?></title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/previous_diet_plan.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <?php include 'sidebar.view.php'; ?>
    </div>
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
                        <span class="value">
                            <?=htmlspecialchars((new DateTime($data['EndDate']))->format('j F, Y')) ?? "-"?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="results-section">
                <h2>Diet Plan Results</h2>
                <div class="results-grid">
                    <div class="result-card">
                        <span class="result-label">Adherence Rate</span>
                        <div class="circular-progress">
                            <div class="progress-circle" data-progress="85">
                                <span class="progress-value">85%</span>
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
                        <span class="result-label">Body Fat Change</span>
                        <div class="result-value">
                            <span class="number">-2.8</span>
                            <span class="unit">%</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nutrition-overview">
                <div class="macro-card">
                    <h2>Target Macros (Daily Average)</h2>
                    <div class="macro-grid">
                        <div class="macro-item">
                            <span class="macro-label">Calories</span>
                            <span class="macro-value"><?=htmlspecialchars($data['Calories']) ?? "-"?></span>
                            <span class="macro-unit">kcal</span>
                        </div>
                        <div class="macro-item">
                            <span class="macro-label">Protein</span>
                            <span class="macro-value"><?=htmlspecialchars($data['Protein']) ?? "-"?></span>
                            <span class="macro-unit">g</span>
                        </div>
                        <div class="macro-item">
                            <span class="macro-label">Carbs</span>
                            <span class="macro-value"><?=htmlspecialchars($data['Carbs']) ?? "-"?></span>
                            <span class="macro-unit">g</span>
                        </div>
                        <div class="macro-item">
                            <span class="macro-label">Fats</span>
                            <span class="macro-value"><?=htmlspecialchars($data['Fat']) ?? "-"?></span>
                            <span class="macro-unit">g</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="achievement-section">
                <h2>Goals & Achievements</h2>
                <div class="achievement-grid">
                    <div class="achievement-card">
                        <h3>Primary Goals</h3>
                        <ul class="achievement-list">
                            <li class="achieved">Reduce body fat percentage</li>
                            <li class="achieved">Maintain muscle mass</li>
                            <li class="partial">Improve eating habits</li>
                        </ul>
                    </div>
                    <div class="achievement-card">
                        <h3>Challenges Faced</h3>
                        <ul class="challenge-list">
                            <li>Weekend adherence</li>
                            <li>Social events management</li>
                            <li>Late-night cravings</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="meal-compliance">
                <h2>Meal Plan Compliance</h2>
                <div class="compliance-grid">
                    <div class="compliance-card">
                        <h3>Breakfast</h3>
                        <div class="compliance-rate">92%</div>
                        <p>Most consistent meal</p> 
                    </div>
                    <div class="compliance-card">
                        <h3>Lunch</h3>
                        <div class="compliance-rate">85%</div>
                        <p>Good workplace adaptation</p>
                    </div>
                    <div class="compliance-card">
                        <h3>Dinner</h3>
                        <div class="compliance-rate">78%</div>
                        <p>Social challenges noted</p>
                    </div>
                </div>
            </div>

            <div class="notes-section">
                <h2>Final Assessment</h2>
                <div class="notes-content">
                    <div class="assessment-notes">
                        <h3>Overall Progress</h3>
                        <p>Client showed strong commitment to the program with notable improvements in eating habits and body composition. 
                        Challenges were mainly around social eating situations but developed good coping strategies.</p>
                    </div>
                    <div class="recommendations">
                        <h3>Future Recommendations</h3>
                        <ul>
                            <li>Continue with protein intake goals</li>
                            <li>Gradually increase carb intake</li>
                            <li>Focus on meal timing optimization</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>