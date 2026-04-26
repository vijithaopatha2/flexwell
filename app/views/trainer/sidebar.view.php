<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/nav.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="header">
            <a href="<?=ROOT?>/TrainerController/dashboard">
                <img src="<?=ROOT?>/assets/images/logo.png" alt="logo" class="logo">
            </a>
            <a href="<?=ROOT?>/TrainerController/dashboard">
                <h1 class="name">Flexwell</h1>
            </a>
        </div>
        <br>
        <ul class="navbar">
            <li><a href="<?=ROOT?>/TrainerController/dashboard" <?= strpos($_SERVER['REQUEST_URI'], 'TrainerController/dashboard') !== false ? 'class="active"' : '' ?>>Dashboard</a></li>
            <li><a href="<?=ROOT?>/TrainerController/clients" <?= strpos($_SERVER['REQUEST_URI'], 'TrainerController/clients') !== false ? 'class="active"' : '' ?>>Clients</a></li>
            <li class="dropdown" id="workoutDropdown" <?= 
                (strpos($_SERVER['REQUEST_URI'], 'ExerciseController') !== false || 
                strpos($_SERVER['REQUEST_URI'], 'EquipmentController') !== false || 
                strpos($_SERVER['REQUEST_URI'], 'CategoryController') !== false) 
                ? 'class="active"' : '' 
            ?>>                
                <button class="dropdown-btn" >
                    Workout
                    <span class="arrow">▼</span>
                </button>
                <div class="dropdown-content">
                    <a href="<?=ROOT?>/ExerciseController" <?= strpos($_SERVER['REQUEST_URI'], 'ExerciseController') !== false ? 'class="active"' : '' ?>>Exercise Library</a>
                    <a href="<?=ROOT?>/EquipmentController" <?= strpos($_SERVER['REQUEST_URI'], 'EquipmentController') !== false ? 'class="active"' : '' ?>>Equipments</a>
                    <a href="<?=ROOT?>/CategoryController" <?= strpos($_SERVER['REQUEST_URI'], 'CategoryController') !== false ? 'class="active"' : '' ?>>Categories</a>
                </div>
            </li>
            <li class="dropdown" id="dietDropdown">
                <button class="dropdown-btn">
                    Diet
                    <span class="arrow">▼</span>
                </button>
                <div class="dropdown-content">
                    <a href="<?=ROOT?>/MealController" <?= strpos($_SERVER['REQUEST_URI'], 'MealController') !== false ? 'class="active"' : '' ?>>Meal Library</a>
                    <a href="<?=ROOT?>/IngredientController" <?= strpos($_SERVER['REQUEST_URI'], 'IngredientController') !== false ? 'class="active"' : '' ?>>Ingredients</a>
                    <a href="<?=ROOT?>/DessertController" <?= strpos($_SERVER['REQUEST_URI'], 'DessertController') !== false ? 'class="active"' : '' ?>>Desserts</a>
                </div>
            </li>
            <li><a href="<?=ROOT?>/ArticleController" <?= strpos($_SERVER['REQUEST_URI'], 'ArticleController') !== false ? 'class="active"' : '' ?>>Articles</a></li>
            <li><a href="<?=ROOT?>/MeetingController" <?= strpos($_SERVER['REQUEST_URI'], 'MeetingController') !== false ? 'class="active"' : '' ?>>Meetings</a></li>
            <li><a href="<?=ROOT?>/Availability" <?= strpos($_SERVER['REQUEST_URI'], 'Availability') !== false ? 'class="active"' : '' ?>>Availability</a></li>

        </ul>
        <div class="sidebar-foot">
        <div class="profile-section">
            <a href="<?=ROOT?>/TrainerController/trainerprofile" class="profile-link">
                <?php if(!empty($data['Image'])):?>
                    <img src="<?= ROOT . '/' . htmlspecialchars($Image)?>" alt="profile" class="profile-img">
                <?php else: ?>
                <img src="<?=ROOT?>/assets/images/profile_img.png" alt="profile">
                <?php endif; ?>
                <h3><?= htmlspecialchars($UserName) ?></h3>
            </a>
            <form action="<?=ROOT?>/Logout" method="POST" class="logout-form">
                <button type="submit" style="background: none; border: none; padding: 0; display: flex;">
                    <img src="<?=ROOT?>/assets/images/logout.png" alt="logout" class="logout">
                </button>
            </form>
        </div>
        </div>
    </div>
    <button class="toggle-btn" id="toggle-btn">&#x25C0;</button>
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>

</body>