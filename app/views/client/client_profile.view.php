<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <link href="<?=ROOT?>/assets/css/Client/client_profile.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>My Profile</title>
</head>
<body style = "margin: 0 !important;">
    <?php require_once __DIR__ . '/../header.view.php'; ?>
    <?php if ($data['edit_profile']): ?>
        <?php include 'edit_profile.view.php'; ?>
    <?php else: ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger" id="alert-error">
                <?php 
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success" id="alert-success">
                <?php 
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Add this script to auto-remove the alerts -->
        <script>
            function removeAlert(alertId) {
                const alert = document.getElementById(alertId);
                if (alert) {
                    setTimeout(() => {
                        alert.classList.add('fade-out');
                        setTimeout(() => alert.remove(), 500);
                    }, 3000);
                }
            }

            // Remove both types of alerts if they exist
            removeAlert('alert-error');
            removeAlert('alert-success');
        </script>
        <div class="container">
        <div class="profile-section">
            <div class="profile-header">
                <img class="profile-img" 
                src="<?= !empty($data['clientInfo']->Image) ? ROOT . '/' . $data['clientInfo']->Image : ROOT . '/assets/images/default-profile.png' ?>" 
                alt="Profile Image">
                <div class="profile-info">
                    <h1 class="profile-name"><?=htmlspecialchars($data['username']) ?? ""?></h1>
                    <p class="profile-email"><?=htmlspecialchars($data['userInfo']->Email) ?? ""?></p>
                    <p class="profile-email">Target Weight: <?=htmlspecialchars($data['clientInfo']->TargetWeight ?? "-") ?? ""?> kg</p>
                    <div>
                        <a href="<?=ROOT?>/ClientProfile/EditProfile/<?=$data['clientID']?>" class="btn btn-primary">Edit Profile</a>
                        <a href="<?=ROOT?>/Logout" class="btn btn-secondary">Logout</a>
                    </div>
                </div>
                <div class="profile-info-desc">
                    <p class="profile-email">Activity Level: <?=htmlspecialchars($data['clientInfo']->ActivityLevel ?? "-")?></p>
                    <p>Fitness Goal:</p>
                    <p class="profile-goal"><?=htmlspecialchars($data['clientInfo']->CliFitnessGoal ?? "-")?></p>
                </div>
            </div>
        </div>
        </div>
        <?php endif; ?>
        <div class="container">
        <div class="profile-section">
            <h2 class="section-title">Track Your Measurements</h2>
            
            <form id="measurements-form" class="measurements-form" action="<?=ROOT?>/ClientProfile/updateMeasurements/<?=$data['clientID']?>" method="POST">
                <div class="form-group">
                    <label for="weight">Weight (kg)</label>
                    <input type="number" id="weight" name="weight" step="0.1" min="0" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="height">Height (cm)</label>
                    <input type="number" id="height" name="height" step="0.1" min="0" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" class="form-control" required>
                </div>
                <div class="form-group" style="display: flex; align-items: flex-end;">
                    <button type="submit" class="btn btn-primary">Save Measurement</button>
                </div>
            </form>
            
            <div class="tabs">
                <div class="tab active" data-tab="weight">Weight History</div>
                <div class="tab" data-tab="height">Height History</div>
                <div class="tab" data-tab="bmi">BMI Calculation</div>
            </div>
            
            <div class="tab-content active" id="weight-tab">
                <div class="graph-container">
                    <canvas id="weightChart"></canvas>
                </div>
                <table class="measurement-history">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Weight (kg)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <?php if(!empty($data['weights'])):?>
                        <tbody id="weight-history">
                            <?php foreach($data['weights'] as $weight):?>
                                <tr>
                                    <td><?=htmlspecialchars((new DateTime($weight->UpdatedDate))->format('d-m-Y'))?></td>
                                    <td><?=htmlspecialchars(number_format($weight->Weight, 2))?> kg</td>                                    
                                    <td><button class="btn btn-secondary" onclick="deleteWeight(<?=$weight->ClientWID?>)">Delete</button></td>
                                </tr>
                            <?php endforeach;?>
                        </tbody>
                    <?php else:?>
                        <tbody id="weight-history">
                            <tr>
                                <td colspan="3" style="text-align: center;">No weight data available.</td>
                            </tr>
                        </tbody>
                    <?php endif;?>
                </table>
            </div>
            
            <div class="tab-content" id="height-tab">
                <div class="graph-container">
                    <canvas id="heightChart"></canvas>
                </div>
                <table class="measurement-history">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Height (cm)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <?php if(!empty($data['weights'])):?>
                    <tbody id="height-history">
                        <?php foreach($data['heights'] as $height):?>
                        <tr>
                            <td><?=htmlspecialchars($height->UpdatedDate)?></td>
                            <td><?=htmlspecialchars($height->ClientHeight)?></td>
                            <td><button class="btn btn-secondary" onclick="deleteHeight(<?=$height->ClientHID?>)">Delete</button></td>
                        </tr>
                        <?php endforeach;?>
                    </tbody>
                    <?php else:?>
                    <tbody id="height-history">
                        <tr>
                            <td colspan="3" style="text-align: center;">No height data available.</td>
                        </tr>
                    </tbody>
                    <?php endif;?>
                </table>
            </div>
            
            <div class="tab-content" id="bmi-tab">
                <div class="graph-container">
                    <canvas id="bmiChart"></canvas>
                </div>
                <div style="margin-top: 20px;">
                    <h3>BMI Categories:</h3>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <li>Underweight: BMI less than 18.5</li>
                        <li>Normal weight: BMI 18.5-24.9</li>
                        <li>Overweight: BMI 25-29.9</li>
                        <li>Obesity: BMI 30 or greater</li>
                    </ul>
                </div>
            </div>
        </div>
        </div>
    
    
    <?php require_once __DIR__ . '/../footer.view.php'; ?>

    <script>
        const ROOT = '<?=ROOT?>';
        const weights = <?=json_encode($data['weights'])?>;
        const heights = <?=json_encode($data['heights'])?>;
        const latestWeight = <?=json_encode($data['latestWeight'])?>;
        const latestHeight = <?=json_encode($data['latestHeight'])?>;
    </script>
    <script src="<?=ROOT?>/assets/js/Client/client_profile.js"></script>
</body>
</html>