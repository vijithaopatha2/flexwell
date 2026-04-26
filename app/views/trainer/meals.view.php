<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="root" content="<?=ROOT?>">
        <title>Meal Library</title>
        <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
        <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/meallist.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    </head>
    <body>
        <div id="deletedModal" class="popup-modal" style="display: none;">
            <div class="popup-modal-content">
                <span class="popup-close-btn" onclick="closeDeletedModal()">&times;</span>
                <h2>Success!</h2>
                <p>Meal deleted successfully!</p>
            </div>
        </div>
        <?php include 'sidebar.view.php'; ?>
        <div class="main-content" id="main-content">
            <div class="libheader">
                <h1 style="color: white;">Meal Library</h1>
                <a class="floating-btn" href="<?=ROOT?>/MealController/create">+ Meal</a>        
            </div>
            <div class = "container">
                <?php if (isset($_SESSION['flash_message'])): ?>
                    <div class="flash-message success">
                        <?php 
                            echo $_SESSION['flash_message'];
                            unset($_SESSION['flash_message']);
                        ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="flash-message error">
                        <?php 
                            echo $_SESSION['error'];
                            unset($_SESSION['error']);
                        ?>
                    </div>
                <?php endif; ?>
                <div class="sidecolumn">
                    <input type="text" class="search-bar" placeholder="Search exercises" id="searchBar">
                    <ul class="meal-list" id="meal-list">
                        <?php if (!empty($data['meal'])): ?>
                            <?php foreach ($data['meal'] as $meal): ?>
                                <li class="meal-item" 
                                    data-id="<?= htmlspecialchars($meal->MealID) ?>"
                                    data-name="<?= htmlspecialchars($meal->MealName) ?>"
                                    data-category="<?= htmlspecialchars($meal->MealCategories) ?>"
                                    data-image="<?= htmlspecialchars($meal->MealImage) ?>"
                                    data-instructions='<?= htmlspecialchars(json_encode($meal->Instructions ?? [])) ?>'
                                    data-ingredients='<?= htmlspecialchars(json_encode($meal->Ingredients ?? [])) ?>'
                                    data-calories = '<?= htmlspecialchars($meal->Calories) ?>'
                                    data-protein = '<?= htmlspecialchars($meal->Protein) ?>'
                                    data-carbs = '<?= htmlspecialchars($meal->Carbs) ?>'
                                    data-fats = '<?= htmlspecialchars($meal->Fat) ?>'
                                    >
                                    <?php if (!empty($meal->MealImage)): ?>
                                        <?php 
                                        // Extract filename from full path
                                        $filename = basename($meal->MealImage);
                                        ?>
                                        <img src="<?=ROOT?>/uploads/meals/<?=$filename?>" 
                                            alt="<?= htmlspecialchars($meal->MealName) ?>">
                                    <?php else: ?>
                                        <img src="https://placehold.co/600x400?text=<?= htmlspecialchars($meal->MealName) ?>" 
                                            alt="Default meal image">
                                    <?php endif; ?>
                                    <div class="meal-content">
                                        <div >
                                            <p><?= htmlspecialchars($meal->MealName) ?></p>
                                        </div>
                                        <div class="meal-buttons">
                                            <a href="<?=ROOT?>/MealController/edit/<?= $meal->MealID ?>" class="icon-edit">
                                                <img src="<?=ROOT?>/assets/images/icon-edit.svg" alt="Edit" class="icon" >
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li style = "color: white;">No meals found.</li>
                        <?php endif; ?>
                    </ul>
                    <?php if (!empty($data['errorMessage'])): ?>
                        <div class="error-message">
                            <?= htmlspecialchars($data['errorMessage']) ?>
                        </div>
                    <?php endif; ?>
                </div>
                <main class="content">
                        <div class="content-header">
                            <h1 id="meal-name"></h1>
                        </div>

                        <div class="meal-details">
                            <div class="card">
                                <div class="about-section">
                                    <h2>About</h2>
                                    <p><strong>Meal Name:</strong> <span id="meal-equipment"></span></p>
                                    <p><strong>Meal Category: </strong><span id="meal-type"></span></p>
                                    <div class="nutrient-grid">
                                        <div class="nutrient-item">
                                            <span class="nutrient-value" id="meal-calories">0</span>
                                            <span class="nutrient-label">Calories</span>
                                        </div>
                                        <div class="nutrient-item">
                                            <span class="nutrient-value" id="meal-protein">0g</span>
                                            <span class="nutrient-label">Protein</span>
                                        </div>
                                        <div class="nutrient-item">
                                            <span class="nutrient-value" id="meal-carbs">0g</span>
                                            <span class="nutrient-label">Carbs</span>
                                        </div>
                                        <div class="nutrient-item">
                                            <span class="nutrient-value" id="meal-fats">0g</span>
                                            <span class="nutrient-label">Fats</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="meal-image-container">
                                    <img id="meal-image" src="" alt="Meal image">
                                </div>
                            </div>
                        </div>
                        
                        <div class="card instructions">
                            <h2>Meal Ingredients</h2>
                            <ol id="meal-ingredients">

                            </ol>
                        </div>

                        <div class="card instructions">
                            <h2>Meal Instructions</h2>
                            <ol id="meal-instructions">
                            
                            </ol>
                        </div>
                </main>
            </div>
        </div>
        <script src="<?=ROOT?>/assets/js/Trainer/meals.js"></script>
    </body>
</html>