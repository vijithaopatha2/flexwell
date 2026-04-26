<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dessert</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/create_desserts.css">
</head>
<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content" id="main-content">
        <h1>Edit Dessert</h1>

        <div class="container">
            <div class="form-group">
                <label for="searchQuery">Search Dessert:</label>
                <input
                    type="text"
                    id="searchQuery"
                    placeholder="Enter food name (e.g., apple, chicken breast, etc.)"
                    value = "<?=htmlspecialchars($data['dessert'][0]->DessertName)?>"
                />
            </div>

            <button class="search-button" id="searchButton">Search Dessert</button>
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
                    <div class="form-group">
                        <label for="PortionDescription">Portion Size:</label>
                        <input
                            type="text"
                            id="PortionDescription"
                            name="PortionDescription"
                            value="<?= htmlspecialchars($data['dessert'][0]->PortionDescription) ?>"
                            readonly
                            style="background-color: #f9f9f9; border: 1px solid #ddd; padding: 10px; width: 100%;"
                        >
                    </div>

                    <div class="form-group">
                        <label for="PortionWeight">Portion Weight (g):</label>
                        <input
                            type="text"
                            id="PortionWeight"
                            name="PortionWeight"
                            value="<?= htmlspecialchars($data['dessert'][0]->PortionWeight) ?>"
                            readonly
                            style="background-color: #f9f9f9; border: 1px solid #ddd; padding: 10px; width: 100%;"
                        >
                    </div>
                    <input type="hidden" id="DessertID" value="<?= $data['dessertID']; ?>">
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

                    <div class="form-group">
                        <label for="DessertImage">Dessert Image:</label>
                        <input type="file" id="DessertImage" name="DessertImage" accept="image/*">
                        <div id="imagePreviewContainer" style="margin-top: 10px;">
                            <?php if (!empty($data['dessert'][0]->Image)): ?>
                                <img id="imagePreview" src="<?= ROOT . '/' . htmlspecialchars($data['dessert'][0]->Image) ?>" alt="Current Dessert Image" style="max-width: 200px; height: auto; border: 1px solid #ddd; border-radius: 5px;">
                            <?php else: ?>
                                <img id="imagePreview" src="#" alt="Image Preview" style="max-width: 200px; height: auto; display: none; border: 1px solid #ddd; border-radius: 5px;">
                            <?php endif; ?>                        
                        </div>
                    </div>

                    <button id="updateDessertBtn" class="action-button">
                        Update Dessert
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        const ROOT = '<?=ROOT?>';
        const dessertID = <?= json_encode($data['dessertID']) ?>;
    </script>
    <script src="<?=ROOT?>/assets/js/Trainer/edit_dessert.js"></script>
</body>
</html>