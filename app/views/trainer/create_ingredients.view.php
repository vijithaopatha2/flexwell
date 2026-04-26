<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/create_ingredients.css">
    <title>Create Ingredient</title>
</head>
<body>
    <?php include 'sidebar.view.php'; ?>
    <div class = "main-content" id="main-content">
        <h1>Ingredient Tracker</h1>

        <div class="container">
        <div class="form-group">
            <label for="searchQuery">Search Food:</label>
            <input
            type="text"
            id="searchQuery"
            placeholder="Enter food name (e.g., apple, chicken breast, etc.)"
            />
        </div>

        <button class="search-button" id="searchButton">Search Food</button>
        </div>

        <div id="loading">Searching for food data...</div>
        <div class="page-layout">
        <div class="search-column">
            <h2>Search Results</h2>
            <div id="searchResults">
            <p>Food search results will appear here...</p>
            </div>
        </div>
        <div class="details-column">
            <div class="container" id="detailsContainer" style="display: none">
            <div id="foodName">
                <!-- Food name will be inserted here -->
            </div>

            <!-- Portion selector will be inserted inside foodName div -->

            <h2>Macronutrients</h2>

            <!-- Selected portion info display -->
            <div id="selectedPortionInfo"></div>

            <div class="macro-card">
                <div class="macro">
                <div class="macro-value" id="protein">--</div>
                <div class="macro-unit">g</div>
                <div class="macro-label">Protein</div>
                </div>
                <div class="macro">
                <div class="macro-value" id="carbs">--</div>
                <div class="macro-unit">g</div>
                <div class="macro-label">Carbs</div>
                </div>
                <div class="macro">
                <div class="macro-value" id="fat">--</div>
                <div class="macro-unit">g</div>
                <div class="macro-label">Fat</div>
                </div>
            </div>

            <div id="calories" class="macro-card" style="justify-content: center">
                <div class="macro">
                <div class="macro-value" id="calorieValue">--</div>
                <div class="macro-unit">kcal</div>
                <div class="macro-label">Calories</div>
                </div>
            </div>

            <button id="addIngredientBtn" class="action-button">
                Add to My Ingredients
            </button>
            </div>
        </div>
        </div>
    </div>
    <script>
        const ROOT = '<?=ROOT?>';
    </script>
    <script src="<?=ROOT?>/assets/js/Trainer/create_ingredient.js"></script>
    
</body>
</html>