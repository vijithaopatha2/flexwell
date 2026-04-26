<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Client/myplans.css" />
    <style>
        .date-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            background-color:rgb(48, 48, 48);
            border-radius: var(--border-radius);
            padding: 15px 20px;
            box-shadow: var(--shadow);
            color:white;
        }
        
        .date-display {
            font-size: 18px;
            font-weight: 600;
        }
        
        .date-nav-btn {
            background-color:rgb(150, 141, 141);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.2s;
            font-size: 18px;
        }
        
        .date-nav-btn:hover {
            background-color: #e0e0e0;
        }
    </style>
</head>

<body>
    <?php require_once __DIR__ . '/../header.view.php'; ?>
    <div id="content-switcher-container">
        <div class="ContentSwitcher">
            <div class="Rectangle21"></div>
            <div class="Rectangle22"></div>
            <div class="WorkoutPlans" id="workout-text">Workout Plans</div>
            <div class="DietPlans" id="diet-text">Diet Plans</div>
        </div>
        
    </div>
    
    <div class="date-navigation">       
        <button class="date-nav-btn" onclick="navigateDate(-1)">
            <i class="fas fa-chevron-left"><</i>
        </button>
        <div class="date-display" id="currentDate">Saturday, April 12, 2025</div>
        <button class="date-nav-btn" onclick="navigateDate(1)">
            <i class="fas fa-chevron-right">></i>
        </button>
    </div>
    <div id="content-display">
        <div id="diet-content" style="display: none;">
        <?php
            // Extract the data array to create variables
            extract($data);
            require_once __DIR__ . '/diet-plans.view.php';
        ?>
            </div>
            <div id="workout-content" style="display: none;">
                <?php require_once __DIR__ . '/workout-plans.view.php';  ?>
            </div>
                <!-- Dynamic content from PHP will be displayed here -->
        </div>
    <?php require_once __DIR__ . '/../footer.view.php'; ?>
    <script>
        // Add this to debug the data
        console.log('PHP Data:', <?php echo json_encode($data); ?>);
    </script>
    <script src="<?=ROOT?>/assets/js/Client/myplans.js"></script>
</body>
</html>
