<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Exercise</title>
        <script>
            const ROOT = '<?=ROOT?>';
        </script>
        <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
        <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/exerciselib.css">    
    </head>
<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content" id="main-content">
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

        <!-- Add this script right after the alerts -->
        <script>
            // Function to handle alert removal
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
        <div class="libheader">
            <h1 style="color: white;">Exercise Library</h1>
            <a class="floating-btn" href="<?=ROOT?>/ExerciseController/create">+ Exercise</a>        
        </div>
        <br><br> 
        <div class="container">
            <div class="sidecolumn"> 
                <input type="text" class="search-bar" placeholder="Search exercises">
                <ul class="exercise-list">
                    <?php if (!empty($data['exercises'])): ?>
                        <?php foreach ($data['exercises'] as $exercise): ?>
                            <li class="exercise-item" 
                                data-id="<?= htmlspecialchars($exercise->ExerciseID) ?>"
                                data-name="<?= htmlspecialchars($exercise->ExerciseName) ?>"
                                data-equipments="<?= htmlspecialchars(json_encode($exercise->Equipments)) ?>"
                                data-primary-muscle="<?= htmlspecialchars($exercise->PrimaryMuscleGroup) ?>"
                                data-type="<?= htmlspecialchars($exercise->CategoryName) ?>"
                                data-attachment="<?= htmlspecialchars($exercise->Attachment) ?>"
                                data-instructions='<?= htmlspecialchars(json_encode($exercise->Instructions ?? [])) ?>'
                                data-description = "<?= htmlspecialchars($exercise->Description) ?>"
                                data-difficulty = "<?= htmlspecialchars($exercise->Difficulty) ?>">
                                <div class="exercise-content">
                                    <div >
                                        <p><?= htmlspecialchars($exercise->ExerciseName) ?></p>
                                    </div>
                                    <div class="exercise-buttons">
                                        <a href="<?=ROOT?>/ExerciseController/edit/<?= $exercise->ExerciseID ?>" >
                                            <img src="<?=ROOT?>/assets/images/icon-edit.svg" alt="Edit" class="icon" >
                                        </a>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>No exercises found.</li>
                    <?php endif; ?>
                </ul>
                <?php if (!empty($data['errorMessage'])): ?>
                    <div class="error-message">
                        <?= htmlspecialchars($data['errorMessage']) ?>
                    </div>
                <?php endif; ?>
            </div>

            <main class="content">
                <?php if (!empty($data['currentExercise'])): ?>
                    <div class="content-header">
                        <h1 id="exercise-name"><?= htmlspecialchars($data['currentExercise']->ExerciseName) ?></h1>
                    </div>

                    <div class="exercise-details">
                        <div class="about-card">
                            <div class="aboutheader">
                                <h2>Exercise Details</h2>
                                <div class="subtitle">Workout Information</div>
                            </div>
                            <div class="about-content">
                                <div class="column">
                                    <div class="info-item">
                                    <div class="label"><span class="icon">🔧</span>Equipment</div>
                                        <div class="exercise-equipments">
                                        </div>
                                    </div>
                                    <div class="info-item">
                                        <div class="label"><span class="icon">💪</span>Primary Muscle Group</div>
                                        <div class="value" id="exercise-primary-muscle"><?= htmlspecialchars($data['currentExercise']->PrimaryMuscleGroup) ?></div>
                                    </div>
                                </div>
                                <div class="column">
                                    <div class="info-item">
                                        <div class="label"><span class="icon">🏋️</span>Exercise Type</div>
                                        <div class="value" id="exercise-type"><?= htmlspecialchars($data['currentExercise']->CategoryName) ?></div>
                                    </div>
                                    
                                    <div class="info-item">
                                        <div class="label"><span class="icon">⭐</span>Difficulty</div>
                                        <div class="value">
                                            <span class="difficulty-badge" id="exercise-difficulty"><?= htmlspecialchars($data['currentExercise']->Difficulty) ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div style="width: 100%;">
                                    <div class="description">
                                        <div class="label"><span class="icon">📝</span>Description</div>
                                        <div class="description-value" id="exercise-description">
                                            <?= htmlspecialchars($data['currentExercise']->Description) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="about-card instructions">
                        <div class="aboutheader">
                            <h2>Exercise Instructions</h2>
                        </div>
                        <div class="info-item" style="padding: 10px;">
                        <ol id="exercise-instructions">
                        
                        </ol>
                        </div>
                    </div>

                    <div class="about-card attachment">
                        <div class="aboutheader">
                        <h2>Attachment</h2>
                        </div>
                        <div class="ytvideo-container" id="exercise-attachment-link">
                            <?php if (!empty($data['currentExercise']->Attachment)): ?>
                                <iframe 
                                    width="250" 
                                    height="150" 
                                    src="<?= str_replace('youtube.com/', 'youtube.com/embed/', htmlspecialchars($data['currentExercise']->Attachment)) ?>"
                                    title="YouTube video player"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                    loading="lazy"
                                    referrerpolicy="strict-origin-when-cross-origin">
                                </iframe>
                            <?php else: ?>
                                <p class="no-attachment">No attachment available</p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="content-header">
                        <h1>No Exercise Selected</h1>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="<?=ROOT?>/assets/js/Trainer/exerciselib.js"></script>
</body>
</html>