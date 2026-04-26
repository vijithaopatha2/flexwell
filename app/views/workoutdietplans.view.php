<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <script src="<?=ROOT?>/assets/js/wdplans.js"></script>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/workoutdietplans.css" />
</head>
<body>
<?php include 'header.view.php'; ?>
<div class="text" style="color: white; font-size: 65px; font-family: Outfit; font-weight: 700; text-transform: capitalize; position: relative; letter-spacing: 3.25px; word-wrap: break-word; text-align: center;">Membership Pricing</div>
    </br>
    <div id="content-switcher-container">
        <div class="ContentSwitcher">
            <div class="Rectangle21"></div>
            <div class="Rectangle22"></div>
            <div class="WorkoutPlans" id="workout-text">Workout Plans</div>
            <div class="DietPlans" id="diet-text">Diet Plans</div>
        </div>
        
    </div>
    <div id="content-display">
            <!-- Dynamic content from PHP will be displayed here -->
        </div>
    <?php include 'footer.view.php'; ?>
    <script src = "<?=ROOT?>/assets/js/workoutdietplans.js"></script>
    <script>
            const ROOT = '<?=ROOT?>';
    </script>
        <script src="<?=ROOT?>/assets/js/wdplans.js"></script>
        <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>


</body>
</html>