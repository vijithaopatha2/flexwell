<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Trainer/trainerprofile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="<?= ROOT ?>/assets/js/Trainer/script.js"></script>
    <title>Trainer Profile</title>
</head>

<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content">
        <h1 class="page-title">Profile Settings</h1>

        <!-- Tabs Navigation -->
        <div class="tabs">
            <button class="tab active" data-tab="profile">Profile Information</button>
        </div>

        <div class="profile-container">
            <!-- Profile Tab Content -->
            <div class="tab-content active" id="profile">
                <div class="trprofile-section">
                    <div class="section-header">
                        <h2>Profile Information</h2>
                        <p>Update your profile information and photo</p>
                    </div>
                    <form id="profile-form" class="profile-form" method="post" action="<?= ROOT ?>/TrainerController/update_profile" enctype="multipart/form-data">
                        <div class="profile-content">
                            <div class="profile-photo-section">
                                <?php if (!empty($data['Image'])): ?>
                                    <div class="photo-container">
                                        <img src="<?= ROOT . '/' . htmlspecialchars($data['Image']) ?>" alt="Profile Photo" id="profile-preview">
                                        <div class="photo-overlay">
                                            <i class="fas fa-camera"></i>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="photo-container">
                                        <img src="<?= ROOT ?>/assets/images/default_profile.png" alt="Profile Photo" id="profile-preview">
                                        <div class="photo-overlay">
                                            <i class="fas fa-camera"></i>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="photo-upload">
                                    <label for="profile-photo" class="upload-btn">
                                        <i class="fas fa-upload"></i> Change Photo
                                    </label>
                                    <input type="file" id="profile-photo" accept="image/*" name="image" hidden>
                                    <p class="hint">SVG, PNG, JPG, or GIF (max. 1000×1000px)</p>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" id="username" name="username" value="<?= htmlspecialchars($UserName) ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" value="<?= htmlspecialchars($Email) ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="qualifications">Qualifications</label>
                                <input type="text" id="qualifications" name="qualifications" placeholder="e.g., certifications like ACE, NASM"
                                    value=<?= htmlspecialchars($data['Qualifications']) ?>>
                            </div>

                            <div class="form-group">
                                <label for="experience">Years of Experience</label>
                                <input type="text" id="experience" name="experience" placeholder="e.g., 5 years"
                                    value=" <?= htmlspecialchars($data['Experience']) ?>">
                            </div>

                            <div class="form-group">
                                <label for="specializations">Specializations</label>
                                <input type="text" id="specializations" name="specializations" placeholder="(e.g., weight loss, strength training, prenatal fitness)"
                                    value=<?= htmlspecialchars($data['TrainerSpecialize']) ?>>
                            </div>

                            <div class="card">
                                <div class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                    </svg>
                                    Account Security
                                </div>
                                <div class="form-group">
                                    <label for="current-password">Current Password</label>
                                    <input type="password" id="current-password" name="current_password" class="form-control" placeholder="Enter current password">
                                </div>

                                <div class="form-row">
                                    <div class="form-col">
                                        <div class="form-group">
                                            <label for="new-password">New Password</label>
                                            <input type="password" id="new-password" name="new_password" class="form-control" placeholder="Enter new password">
                                        </div>
                                    </div>
                                    <div class="form-col">
                                        <div class="form-group">
                                            <label for="confirm-password">Confirm New Password</label>
                                            <input type="password" id="confirm-password" name="confirm_password" class="form-control" placeholder="Confirm new password">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="save-button">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Add this script at the bottom of the file -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const target = tab.dataset.tab;

                    // Remove active class from all tabs and contents
                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    // Add active class to clicked tab and corresponding content
                    tab.classList.add('active');
                    document.getElementById(target).classList.add('active');
                });
            });
        });
    </script>
</body>

</html>