<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipment Management</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/equipments.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>
<body>
    <div id="successModal" class="popup-modal" style="display: none;">
        <div class="popup-modal-content">
            <span class="popup-close-btn" onclick="closeSuccessModal()">&times;</span>
            <h2>Success!</h2>
            <p>Equipment added successfully!</p>
        </div>
    </div>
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

        <div class="equipment-container">
            <div class="header-actions"> 
                <h1>Equipment Management</h1>
                <button class="add-btn" onclick="openAddModal()">+ Add Equipment</button>
            </div>
            <div id="loader" class="loader" style="display: none;"></div> 

            <div class="equipment-grid">
                <?php if(!empty($data['equipments'])): ?> 
                    <?php foreach($data['equipments'] as $equipment): ?>
                        <div class="equipment-card">
                            <img src="<?=ROOT?>/<?=$equipment->Image?>" alt="<?=$equipment->EquipmentName?>">
                            <div class="equipment-info">
                                <h3><?=$equipment->EquipmentName?></h3>
                                <p><?=$equipment->Description?></p>
                            </div>
                            <div class="action-buttons">
                                <button class="icon-btn edit-btn" onclick="openEditModal(<?=$equipment->EquipmentID?>)">
                                    <img src="<?=ROOT?>/assets/images/icon-editw.svg" alt="Edit">
                                </button>
                            </div>  
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-equipment">No equipment added yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add Equipment Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <h2>Add New Equipment</h2>
            <form action="<?=ROOT?>/EquipmentController/add" method="POST" enctype="multipart/form-data" id="equipmentForm">
                <div class="form-group">
                    <label>Equipment Name</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <div class="image-preview-container">
                        <input type="file" id="equip-image" name="equip-image" accept="image/*">
                        <div id="addImagePreview"></div>
                    </div>
                </div>
                <div class="modal-buttons">
                    <button type="button" onclick="closeAddModal()" class="cancel-btn">Cancel</button>
                    <button type="submit" class="submit-btn">Add Equipment</button>
                </div>
            </form> 
        </div>
    </div>
    <!-- Edit Equipment Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h2>Edit Equipment</h2>
            <form action="" id="editEquipmentForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="EquipmentID" id="editEquipmentID">
                <div class="form-group">
                    <label>Equipment Name</label>
                    <input type="text" name="name" id="editEquipmentName" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="editDescription" required></textarea>
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <div class="image-preview-container">
                        <input type="file" id="edit-equip-image" name="equip-image" accept="image/*">
                        <div id="currentImagePreview"></div>
                    </div>
                </div>
                <div class="modal-buttons">
                    <button type="button" onclick="closeEditModal()" class="cancel-btn">Cancel</button>
                    <button type="submit" class="submit-btn">Update Equipment</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        const ROOT = '<?=ROOT?>';
    </script>                
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <script src="<?=ROOT?>/assets/js/Trainer/equipment.js"></script>

</body>
</html> 