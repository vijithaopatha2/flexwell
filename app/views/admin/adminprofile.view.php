<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/nav.css">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Trainer/trainerprofile.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <title>Admin Profile</title>
</head>

<body>
    <div class="sidebar" id="sidebar">
        <div class="header">
            <a href="<?= ROOT ?>/Admin/">
                <img src="<?= ROOT ?>/assets/images/logo.png" alt="logo" class="logo">
            </a>
            <a href="<?= ROOT ?>/Admin/">
                <h1 class="name">Flexwell</h1>
            </a>
        </div>
        <br>
        <ul class="navbar">
            <li><a href="<?= ROOT ?>/Admin/" class="active">Dashboard</a></li>
            <li><a href="<?= ROOT ?>/Admin/package">Package</a></li>
            <li><a href="<?= ROOT ?>/Admin/users">User Accounts </a></li>
            <li><a href="<?= ROOT ?>/AnnouncementController">Announcements</a></li>
            <li><a href="<?= ROOT ?>/Admin/feedbacks">Feedbacks</a></li>
            <li><a href="<?= ROOT ?>/JoinRequest">Join Requests</a></li>
            <li><a href="<?= ROOT ?>/Admin/adminprofile">Settings</a></li>
        </ul>
        <div class="sidebar-foot" style=" display: flex;">
            <div class="profile-section">
                <a href="<?=ROOT?>/Admin/adminprofile" class="profile-link">
                    <?php if(!empty($data['Image'])):?>
                    <img src="<?= ROOT . '/' . htmlspecialchars($data['Image'])?>" alt="profile" class="profile-img">
                    <?php else: ?>
                    <img src="<?=ROOT?>/assets/images/profile_img.png" alt="profile">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($UserName) ?></h3>
                </a>
                <a href="<?=ROOT?>/Admin/notifications" class="notification-bell">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </a>
                <form action="<?=ROOT?>/Logout" method="POST" class="logout-form">
                    <button type="submit" style="background: none; border: none; padding: 0; display: flex;">
                        <img src="<?=ROOT?>/assets/images/logout.png" alt="logout" class="logout">
                    </button>
                </form>
            </div>
        </div>
    </div>
    <button class="toggle-btn" id="toggle-btn">&#x25C0;</button>
    <div class="main-content" id="main-content">

        <div class="main-content">
            <h1 class="page-title">Profile Settings</h1>

            <div class="profile-container">
                <!-- Profile Tab Content -->
                <div class="tab-content active" id="profile">
                    <div class="trprofile-section">
                        <div class="section-header">
                            <h2>Profile Information</h2>
                            <p>Update your profile information and photo</p>
                        </div>
                        <form id="profile-form" class="profile-form" method="post"
                            action="<?= ROOT ?>/Admin/update_profile" enctype="multipart/form-data">
                            <div class="profile-content">
                                <div class="profile-photo-section">
                                    <?php if (!empty($data['Image'])): ?>
                                    <div class="photo-container">
                                        <img src="<?= ROOT . '/' . htmlspecialchars($data['Image']) ?>"
                                            alt="Profile Photo" id="profile-preview">
                                        <div class="photo-overlay">
                                            <i class="fas fa-camera"></i>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <div class="photo-container">
                                        <img src="<?= ROOT ?>/assets/images/default_profile.png" alt="Profile Photo"
                                            id="profile-preview">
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
                                    <input type="text" id="username" name="username"
                                        value="<?= htmlspecialchars($UserName) ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($Email) ?>"
                                        required>
                                </div>

                                <div class="card">
                                    <div class="card-title">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                        </svg>
                                        Account Security
                                    </div>
                                    <div class="form-group">
                                        <label for="current-password">Current Password</label>
                                        <input type="password" id="current-password" name="current_password"
                                            class="form-control" placeholder="Enter current password">
                                    </div>

                                    <div class="form-row">
                                        <div class="form-col">
                                            <div class="form-group">
                                                <label for="new-password">New Password</label>
                                                <input type="password" id="new-password" name="new_password"
                                                    class="form-control" placeholder="Enter new password">
                                            </div>
                                        </div>
                                        <div class="form-col">
                                            <div class="form-group">
                                                <label for="confirm-password">Confirm New Password</label>
                                                <input type="password" id="confirm-password" name="confirm_password"
                                                    class="form-control" placeholder="Confirm new password">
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


    <script src="<?= ROOT ?>/assets/js/script.js"></script>
</body>

</html>