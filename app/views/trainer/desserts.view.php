<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desserts</title>
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/desserts.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head> 
<body> 
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content" id="main-content">
        <div class="dessert-container">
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
            <div class="header-actions">
                <h1>Desserts</h1>
                <div class = header-right>
                    <button onclick="window.location.href='<?=ROOT?>/DessertController/create'" class="add-btn">+</button>
                    <input type="text" id = "searchBar" class="search-bar" placeholder="Search Desserts...">
                </div>
            </div>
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
            <table class= "desserts-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Dessert Name</th>
                        <th>Portion Description</th>
                        <th>Portion Weight(g)</th>
                        <th>Calories(kCal)</th>
                        <th>Carbs(g)</th>
                        <th>Fat(g)</th>
                        <th>Protein(g)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id ="dessertsTableBody">
                <?php if(empty($data['desserts'])): ?>
                    <tr>
                        <td colspan="3">No desserts found</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['desserts'] as $dessert): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($dessert->Image)): ?>
                                        <img src="<?= ROOT . '/' . htmlspecialchars($dessert->Image) ?>" alt="<?= htmlspecialchars($dessert->DessertName) ?>" style="width: 50px; height: 50px; border-radius: 5px;">
                                    <?php else: ?>
                                        <img src="https://placehold.co/50x50?text=<?=urlencode($dessert->DessertName) ?>" alt="<?= htmlspecialchars($dessert->DessertName) ?>" style="width: 50px; height: 50px; border-radius: 5px;">
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($dessert->DessertName) ?></td>
                                <td><?= htmlspecialchars($dessert->PortionDescription) ?></td>
                                <td><?= htmlspecialchars($dessert->PortionWeight) ?></td>
                                <td><?= htmlspecialchars($dessert->Calories) ?></td>
                                <td><?= htmlspecialchars($dessert->Carbs) ?></td>
                                <td><?= htmlspecialchars($dessert->Fat) ?></td>
                                <td><?= htmlspecialchars($dessert->Protein) ?></td>
                                <td class="action-buttons">
                                    <button onclick="window.location.href = '<?=ROOT?>/DessertController/edit/<?= $dessert->DessertID ?>'" class="icon-button">
                                        <i class="fas fa-edit"></i>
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
   <script src="<?=ROOT?>/assets/js/Trainer/desserts.js"></script> 
</body>
</html>