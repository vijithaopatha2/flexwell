<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/dietcard.css" />
    <title><?=htmlspecialchars($data['mealName'])?></title>
</head>
<body>
    <?php include 'header.view.php'; ?>
    <button onclick="window.history.back()" class="back-btn">
         ← Back
    </button> 
    <div class="container">
        <div class="left-column">
            <h1 class="meal-name"><?=htmlspecialchars($data['mealName'])?></h1>
            <?php if (empty($data['meal']->MealImage)):?>
            <div class="meal-image-container">
                <img src="https://placehold.co/400x400?text=<?=urlencode($data['mealName'])?>" alt="<?=htmlspecialchars($data['mealName'])?>" class="meal-image">
            </div>
            <?php else: ?>
                <div class="meal-image-container">
                    <img src="<?=ROOT?>/uploads/meals/<?=basename($data['meal']->MealImage)?>" alt="<?=htmlspecialchars($data['mealName'])?>" class="meal-image">
                </div>
            <?php endif?>
            
            <div class="nutrients">
                <h2 class="nutrient-title">Nutrition Facts</h2>
                <div class="nutrient-item">
                    <span>Calories</span>
                    <span><?=htmlspecialchars($data['meal']->Calories)?> kcal</span>
                </div>
                <div class="nutrient-item">
                    <span>Carbohydrates</span>
                    <span><?=htmlspecialchars($data['meal']->Carbs)?>g</span>
                </div>
                <div class="nutrient-item">
                    <span>Fat</span>
                    <span><?=htmlspecialchars($data['meal']->Fat)?>g</span>
                </div>
                <div class="nutrient-item">
                    <span>Protein</span>
                    <span><?=htmlspecialchars($data['meal']->Protein)?>g</span>
                </div>
            </div>
        </div>
        
        <div class="right-column">
            <div class="ingredient-list">
                <h2 class="section-title">Ingredients</h2>
                <?php if(!empty($data['mealIngredients'])): ?>
                    <ul>
                        <?php foreach ($data['mealIngredients'] as $ingredient)?>
                        <li><?=htmlspecialchars($ingredient->IngredientQuantity)?> &#x2715; <?=htmlspecialchars($ingredient->PortionWeight)?> g - <?=htmlspecialchars($ingredient->IngredientName)?></li>
                    </ul>
                <?php else: ?>
                    <p>No Ingredients Available</p>
                <?php endif?>
            </div>
            
            <div class="instructions">
                <h2 class="section-title">Instructions</h2>
                <?php if(!empty($data['mealInstructions'])):?>
                    <?php foreach($data['mealInstructions'] as $instruction):?>
                        <div class="instruction-step">
                            <div class="step-number"><?=htmlspecialchars($instruction->StepNumber)?></div>
                            <div class="step-text"><?=htmlspecialchars($instruction->InstrucText)?></div>
                        </div>
                    <?php endforeach?>
                <?php else: ?>
                    <div class="instruction-step">
                    <div class="step-number">-</div>
                    <div class="step-text">No Instructions Available</div>
                </div>
                <?php endif;?>
            </div>
        </div>
    </div>
    <div class="Group8395">
        <div class="Rectangle2">
            <div class="Submit">Submit</div>
        </div>
        <div class="Footer">
            <div class="Group198">
                <div class="text">Give us your valuable feedback about this workout</div>
                <div class="Feedback">///Feedback</div>
            </div>
            <div class="Group196">
                <div class="text">Enter your message...</div>
                <div class="Rectangle20"></div>
            </div>
        </div>
    </div>
    <?php include 'footer.view.php'; ?>
</body>
</html>