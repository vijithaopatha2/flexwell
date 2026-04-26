<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <title>Document</title>

    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/categories.css">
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

        <!-- Add this script to auto-remove the alerts -->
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
        <div class="category-container">
            <div class="header-actions">
                <h1>Category Management</h1>
                <button class="add-btn" onclick="openAddModal()">+ Add Category</button>
            </div>
            <div id="loader" class="loader" style="display: none;"></div>

            <div class="table-responsive">
                <?php if(!empty($data['categories'])): ?>
                    <table class="category-table">
                        <thead>
                            <tr>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($data['categories'] as $category): ?>
                                <tr>
                                    <td><?=$category->CategoryName?></td>
                                    <td><?=$category->Description?></td>
                                    <td class="action-cell">
                                        <button class="icon-btn edit-btn" onclick="openEditModal(<?=$category->CategoryID?>)">
                                            <img src="<?=ROOT?>/assets/images/icon-editw.svg" alt="Edit">
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="no-category">No category added yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>


    <!-- Add Category Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <h2>Add New Category</h2>
            <form action="<?=ROOT?>/CategoryController/add" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Category Name</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" required></textarea>
                </div>
                <div class="modal-buttons">
                    <button type="button" onclick="closeAddModal()" class="cancel-btn">Cancel</button>
                    <button type="submit" class="submit-btn">Add Category</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Edit Category Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h2>Edit Category</h2>
            <form id="editCategoryForm" action="<?=ROOT?>/CategoryController/update/" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="CategoryID" id="editCategoryID">
                <div class="form-group">
                    <label>Category Name</label>
                    <input type="text" name="CategoryName" id="editCategoryName" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="Description" id="editDescription" required></textarea>
                </div>
                <div class="modal-buttons">
                    <button type="button" onclick="closeEditModal()" class="cancel-btn">Cancel</button>
                    <button type="submit" class="submit-btn">Update Category</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        const ROOT = '<?=ROOT?>';
        
    </script>                
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <script src="<?=ROOT?>/assets/js/Trainer/categories.js"></script>
</body>
</html>