<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/workout.css">
    <title>Workout</title>
</head>
<body>
    <?php include 'header.view.php'; ?>
    <div class="container">
        <div class="exercise-container">
            <div class="video-container">
                <!-- Replace with actual YouTube embed code -->
                <iframe src="<?=($data['exerciseDetails']->Attachment)?>" title="Exercise Tutorial" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>

            <div class="exercise-info">
                <h1 class="exercise-title"><?=htmlspecialchars($data['exerciseDetails']->ExerciseName)?></h1>
                        
                <div class="tags">
                    <span class="tag"><?=htmlspecialchars($data['exerciseDetails']->PrimaryMuscleGroup)?></span>
                    <span class="tag"><?=htmlspecialchars($data['categoryDetails']->CategoryName)?></span>
                    <span class="difficulty"><?=htmlspecialchars($data['exerciseDetails']->Difficulty)?></span>
                </div>    
                <div class="exercise-meta">
                    <?php if(!empty($data['equipmentDetails'])):?>
                    <div class="meta-item">
                        <i>🏋️</i> Equipment: 
                        <?php foreach($data['equipmentDetails'] as $equipment):?>
                        <?=htmlspecialchars($equipment->EquipmentName)?>
                        <?php if ($equipment !== end($data['equipmentDetails'])): ?>,<?php endif; ?>
                        <?php endforeach?>

                    </div>
                    <?php else:?>
                        <div class="meta-item">
                            <i>🏋️</i> Equipment: None
                        </div>
                    <?php endif?>
                </div>
                <p class="exercise-description">
                    <?=htmlspecialchars($data['exerciseDetails']->Description)?>
                </p>
            </div>
            <?php if (!empty($data['exerciseInstructions'])):?>
                <div class="instructions">
                    <h2>Step-by-Step Instructions</h2>
                    <ol class="steps">
                        <?php foreach($data['exerciseInstructions'] as $instruction):?>
                            <li><?=htmlspecialchars($instruction->InstructionText)?></li>
                        <?php endforeach;?>
                    </ol>
                </div>
            <?php else:?>
                <div class="instructions">
                    <h2>Step-by-Step Instructions</h2>
                    <p>No instructions available for this exercise.</p>
                </div>
            <?php endif?>
        </div> 
    
        <div class="resources-section">
            <!-- Equipment Card -->
            <?php if(!empty($data['equipmentDetails'])):?>
                <div class="equipment-section">
                <h2 class="section-title">Required Equipment</h2>
                <div class="equipment-grid">
                    <?php foreach ($data['equipmentDetails'] as $equipment):?>
                        <div class="equipment-card">
                            <div class="info-badge"><?=htmlspecialchars($equipment->Status)?></div>
                            <?php if(!empty($equipment->Image)):?>
                                <img src="<?=ROOT?>/uploads/equipments/<?=basename($equipment->Image)?>" alt="<?=htmlspecialchars($equipment->EquipmentName)?>" class="equipment-image">
                            <?php else: ?>
                                <img src="https://placehold.co/400x400?text=<?=urlencode($equipment->EquipmentName)?>" alt="<?=htmlspecialchars($equipment->EquipmentName)?>" class="equipment-image">
                            <?php endif?>
                            <div class="equipment-details">
                                <h3 class="equipment-name"><?=htmlspecialchars($equipment->EquipmentName)?></h3>
                                <p class="equipment-description">
                                    <?=htmlspecialchars($equipment->Description)?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach;?>
                </div>
            </div>
            <?php else:?>
                <div></div>
            <?php endif?>
                    
            <!-- Category Card -->
            <?php if(!empty($data['categoryDetails'])):?>
                <div>
                    <h2 class="section-title">Exercise Category</h2>
                    <div class="category-card">
                        <div class="category-content">
                            <h3 class="category-name"><?=htmlspecialchars($data['categoryDetails']->CategoryName)?></h3>
                            <p class="category-description">
                                <?=htmlspecialchars($data['categoryDetails']->Description)?>
                            </p>
                            <?php if(!empty($data['categoryExercises'])):?>
                                <div class="category-exercises">
                                    <?php foreach($data['categoryExercises'] as $exercise):?>
                                        <span class="related-exercise" onclick="window.location.href='<?=ROOT?>/WorkoutCard/exerciseInfo/<?=$exercise->ExerciseID?>'"><?=htmlspecialchars($exercise->ExerciseName)?></span>
                                    <?php endforeach;?>
                                </div>
                            <?php else:?>
                                <div></div>
                            <?php endif?>
                        </div>
                    </div>
                </div>
            <?php else:?>
                <div></div>
            <?php endif?>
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