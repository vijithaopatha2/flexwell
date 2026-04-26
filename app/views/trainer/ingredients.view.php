<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingredients</title>
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/ingredients.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head> 
<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content" id="main-content">
        <div class="ingredient-container">
            <div class="header-actions">
                <h1>Ingredients</h1>
                <div class = header-right>
                    <button onclick="window.location.href='<?=ROOT?>/IngredientController/create'" class="add-btn">+</button>
                    <input type="text" id = "searchBar" class="search-bar" placeholder="Search Ingredients...">
                </div>
            </div>
            <?php if (isset($_SESSION['success'])): ?>
                <div class="flash-message success">
                    <?php 
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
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
            <table class= "ingredients-table">
                <thead>
                    <tr>
                        <th>Ingredient Name</th>
                        <th>Portion Description</th>
                        <th>Portion Weight(g)</th>
                        <th>Calories(kCal)</th>
                        <th>Carbs(g)</th>
                        <th>Fat(g)</th>
                        <th>Protein(g)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id ="ingredientsTableBody">
                <?php if(empty($data['ingredients'])): ?>
                    <tr>
                        <td colspan="3">No ingredients found</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['ingredients'] as $ingredient): ?>
                            <tr>
                                <td><?= htmlspecialchars($ingredient->IngredientName) ?></td>
                                <td><?= htmlspecialchars($ingredient->PortionDescription) ?></td>
                                <td><?= htmlspecialchars($ingredient->PortionWeight) ?></td>
                                <td><?= htmlspecialchars($ingredient->Calories) ?></td>
                                <td><?= htmlspecialchars($ingredient->Carbs) ?></td>
                                <td><?= htmlspecialchars($ingredient->Fat) ?></td>
                                <td><?= htmlspecialchars($ingredient->Protein) ?></td>
                                <td class="action-buttons">
                                    <button onclick="updateIngredient(<?= $ingredient->IngredientID ?>)" class="icon-button">
                                        Update
                                    </button>
                                </td>
                            </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            </table>
        </div>
    </div>
    <script> 
        const ROOT = '<?=ROOT?>';
    </script>                
   <script src="<?=ROOT?>/assets/js/Trainer/ingredients.js"></script> 
</body>
</html>