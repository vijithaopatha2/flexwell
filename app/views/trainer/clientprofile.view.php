<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Profile</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/clientprofile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
</head>
<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content" id="main-content">
    <button onclick="window.history.back()" class="back-btn">
         ← Back 
    </button>
        <div class="profile-container">
            <div class="header-container">
                <img src="<?=ROOT?>/assets/images/profile_img.png" alt="profile" class="cprofile">
                <div class="profile-info">
                    <h1><?= htmlspecialchars($data['clientInfo'][0]['name']) ?></h1>
                    <p>Member since: <?= htmlspecialchars((new DateTime($data['clientInfo'][0]['start_date']))->format('jS F, Y')) ?></p>
                    <p>Email: <?= htmlspecialchars($data['clientInfo'][0]['email']) ?></p>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-title">Current Weight</span>
                        <span class="stat-date">Last updated: <?= htmlspecialchars((new DateTime($data['currentWeight'][0]->UpdatedDate ?? ""))->format('jS F, Y')) ?>
                        </span>
                    </div>
                    <h2 class="stat-value"><?=htmlspecialchars($data['currentWeight'][0]->Weight ?? "") ?? ""?> kg</h2>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-title">Height</span>
                        <span class="stat-date">Last updated: <?= htmlspecialchars((new DateTime($data['currentHeight'][0]->UpdatedDate ?? ""))->format('jS F, Y'))?>
                        </span>
                    </div>
                    <h2 class="stat-value"><?=htmlspecialchars($data['currentHeight'][0]->ClientHeight ?? "") ?? ""?> cm</h2>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-title">BMI</span>
                        <span class="stat-date">Current</span>
                    </div>
                    <h2 class="stat-value">
                    <?php
                        $weight = $data['currentWeight'][0]->Weight ?? 0;
                        $height_cm = $data['currentHeight'][0]->ClientHeight ?? 0; 
                        $height_m = $height_cm / 100;

                        if ($height_m > 0) {
                            $bmi = $weight / ($height_m * $height_m);
                            echo number_format($bmi, 2);
                        } else {
                            echo "Invalid height";
                        }
                        ?>
                    </h2>
                </div>
            </div>

            <div class="progress-section">
                <div class="progress-header">
                    <h2>Weight Progress</h2>
                    <select id="timeRange">
                        <option value="1">Last Month</option>
                        <option value="3">Last 3 Months</option>
                        <option value="6">Last 6 Months</option>
                        <option value="12">Last Year</option>
                    </select>
                </div>
                <canvas id="weightChart" class="progress-chart"></canvas>
            </div>
            <div class="plans-section">
                <div class="plans-header">
                    <h2>Workout Plans</h2>
                    <a href="<?=ROOT?>/TrainerController/new_workout_plan/<?= $data['clientInfo'][0]['clientID']?>" class="add-plan-btn">+ New Plan</a>
                </div>
                <?php if(!empty($data['activeWorkoutPlan']) || (!empty($data['completedWorkoutPlans']))): ?>
                <div class="plans-grid">
                    <?php if(!empty($data['activeWorkoutPlan'])): ?>
                    <div class="plan-card active">
                        <div class="plan-status"><?=htmlspecialchars($data['activeWorkoutPlan'][0]->Status)?></div>
                        <h3><?=htmlspecialchars($data['activeWorkoutPlan'][0]->PlanName)?></h3>
                        <div class="plan-details">
                            <p>Started: 
                                <?php
                                    $startDate = date('F j, Y', strtotime($data['activeWorkoutPlan'][0]->StartDate));
                                    echo htmlspecialchars($startDate)
                                ?>
                            </p>
                            <p>Duration: 
                                <?php
                                    $start = new DateTime($data['activeWorkoutPlan'][0]->StartDate);
                                    $startDate = $start->format('Y-m-d');
                                    $end = new DateTime($data['activeWorkoutPlan'][0]->EndDate);
                                    $endDate = $end->format('Y-m-d');
                                    $now = new DateTime();
                                    $days_since_start = $start->diff($now)->days;
                                    $duration  = $start->diff($end)->days;

                                    echo htmlspecialchars(ceil($duration/7)) . " weeks"
                                ?>
                            </p>
                        </div>
                        <div class="plan-progress">
                            <div class="progress-bar">
                                <div class="progress" style="width: <?=($duration > 0) ? min(($days_since_start / $duration) * 100, 100) : 0?>%"></div>
                            </div>
                            <span>
                                <?php
                                    $currentWeek = ceil($days_since_start/7);
                                    $totalWeeks = ceil($duration/7);
                                    echo "Week ".htmlspecialchars($currentWeek) . " of " . htmlspecialchars($totalWeeks);
                                ?>
                            </span>
                        </div>
                        <a href="<?=ROOT?>/TrainerController/current_workout_plan/<?=htmlspecialchars($data['activeWorkoutPlan'][0]->PlanID)?>/<?=htmlspecialchars($data['clientInfo'][0]['clientID'])?>" class="view-plan-btn">View Details</a>
                    </div>
                    <?php else: ?>
                        <div class="no-plans">
                            <p>No active workout plans available.</p>
                        </div>
                    <?php endif; ?>
                    <?php if(!empty($data['completedWorkoutPlans'])): ?>
                    <?php foreach($data['completedWorkoutPlans'] as $plan): ?>
                        <div class="plan-card completed">
                            <div class="plan-status"><?=htmlspecialchars($plan->Status)?></div>
                            <h3><?=htmlspecialchars($plan->PlanName)?></h3>
                            <div class="plan-details">
                                <p>Period: 
                                    <?php 
                                        $startDate = date('F', strtotime($plan->StartDate));
                                        $endDate = date('F, Y', strtotime($plan->EndDate));
                                        echo htmlspecialchars($startDate) . " - " . htmlspecialchars($endDate);
                                    ?>
                                </p>
                                <p>Duration: 
                                    <?php
                                        $start = new DateTime($plan->StartDate);
                                        $end = new DateTime($plan->EndDate);
                                        $duration  = $start->diff($end)->days;
                                        echo htmlspecialchars(ceil($duration/7)) . " weeks"
                                    ?>
                                </p>
                            </div>
                            <a href="<?=ROOT?>/TrainerController/previous_workout_plan/<?=htmlspecialchars($plan->PlanID)?>/<?=htmlspecialchars($data['clientInfo'][0]['clientID'])?>" class="view-plan-btn">View Details</a>
                        </div>
                    <?php endforeach;?>
                    <?php else: ?>
                        <div class="no-plans">
                            <p>No completed workout plans available.</p>
                        </div>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                    <div class="no-plans">
                        <p>No workout plans available.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="plans-section">
                <div class="plans-header">
                    <h2>Diet Plans</h2>
                    <a href="<?=ROOT?>/TrainerController/new_diet_plan/<?= $data['clientInfo'][0]['clientID']?>" class="add-plan-btn">+ New Plan</a>
                </div>
                <?php if(!empty($data['activeDietPlan']) || (!empty($data['completedDietPlans']))): ?>
                    <div class="plans-grid">
                        <?php if(!empty($data['activeDietPlan'])): ?>
                            <div class="plan-card active">
                                <div class="plan-status"><?=htmlspecialchars($data['activeDietPlan'][0]->Status)?></div>
                                <h3><?=htmlspecialchars($data['activeDietPlan'][0]->PlanName)?></h3>
                                <div class="plan-details">
                                    <p>Started: 
                                    <?php
                                        $startDate = date('F j, Y', strtotime($data['activeDietPlan'][0]->StartDate));
                                        echo htmlspecialchars($startDate)
                                    ?>
                                    </p>
                                    <p>Duration: 
                                    <?php
                                        $start = new DateTime($data['activeDietPlan'][0]->StartDate);
                                        $startDate = $start->format('Y-m-d');
                                        $end = new DateTime($data['activeDietPlan'][0]->EndDate);
                                        $endDate = $end->format('Y-m-d');
                                        $now = new DateTime();
                                        $days_since_start = $start->diff($now)->days;
                                        $duration  = $start->diff($end)->days;

                                        echo htmlspecialchars(ceil($duration/7)) . " weeks"
                                    ?>
                                    </p>
                                </div>
                                <div class="plan-progress">
                                    <div class="progress-bar">
                                        <div class="progress" style="width: <?=($duration > 0) ? min(($days_since_start / $duration) * 100, 100) : 0?>%"></div>
                                    </div>
                                    <span>
                                    <?php
                                        $currentWeek = ceil($days_since_start/7);
                                        $totalWeeks = ceil($duration/7);
                                        echo "Week ".htmlspecialchars($currentWeek) . " of " . htmlspecialchars($totalWeeks);
                                    ?>
                                    </span>
                                </div>
                                <a  href="<?=ROOT?>/TrainerController/current_diet_plan/<?=htmlspecialchars($data['activeDietPlan'][0]->PlanID)?>/<?=htmlspecialchars($data['clientInfo'][0]['clientID'])?>" class="view-plan-btn">View Details</a>
                            </div>
                        <?php else: ?>
                            <div class="no-plans">
                                <p>No active diet plans available.</p>
                            </div>
                        <?php endif; ?>
                        <?php if(!empty($data['completedDietPlans'])): ?>
                            <?php foreach($data['completedDietPlans'] as $plan): ?>
                                <div class="plan-card completed">
                                    <div class="plan-status"><?=htmlspecialchars($plan->Status)?></div>
                                    <h3><?=htmlspecialchars($plan->PlanName)?></h3>
                                    <div class="plan-details">
                                        <p>Period: 
                                        <?php 
                                            $startDate = date('F', strtotime($plan->StartDate));
                                            $endDate = date('F, Y', strtotime($plan->EndDate));
                                            echo htmlspecialchars($startDate) . " - " . htmlspecialchars($endDate);
                                        ?>
                                        </p>
                                        <p>Duration: 
                                        <?php
                                            $start = new DateTime($plan->StartDate);
                                            $end = new DateTime($plan->EndDate);
                                            $duration  = $start->diff($end)->days;
                                            echo htmlspecialchars(ceil($duration/7)) . " weeks"
                                        ?>
                                        </p>
                                    </div>
                                    <a href="<?=ROOT?>/TrainerController/previous_diet_plan/<?=htmlspecialchars($plan->PlanID)?>/<?=htmlspecialchars($data['clientInfo'][0]['clientID'])?>" class="view-plan-btn">View Details</a>
                                </div>
                            <?php endforeach;?>
                        <?php else: ?>
                            <div class="no-plans">
                                <p>No completed diet plans available.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="no-plans">
                        <p>No diet plans available.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script>
        const clientWeights = <?php echo json_encode($data['clientWeights']); ?>;
    </script>
    <script src="<?=ROOT?>/assets/js/Trainer/clientprofile.js"></script>
</body>
</html>