<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/nav.css">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Admin/Feedback.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <title>Admin Announcements</title>
</head>

<body>
    <div class="sidebar" id="sidebar">
        <div class="header">
            <a href="<?=ROOT?>/Admin/">
                <img src="<?=ROOT?>/assets/images/logo.png" alt="logo" class="logo">
            </a>
            <a href="<?=ROOT?>/Admin/">
                <h1 class="name">Flexwell</h1>
            </a>
        </div>
        <br>
        <ul class="navbar">
            <li><a href="<?=ROOT?>/Admin/" class="active">Dashboard</a></li>
            <li><a href="<?=ROOT?>/Admin/package">Package</a></li>
            <li><a href="<?=ROOT?>/Admin/users">User Accounts </a></li>
            <li><a href="<?=ROOT?>/AnnouncementController">Announcements</a></li>
            <li><a href="<?=ROOT?>/Admin/feedbacks">Feedbacks</a></li>
            <li><a href="<?=ROOT?>/JoinRequest">Join Requests</a></li>
            <li><a href="<?=ROOT?>/Admin/adminprofile">Profile</a></li>
        </ul>
        <div class="sidebar-foot" style=" display: flex;">
            <a href="<?=ROOT?>/Admin/profile" class="profile-link">
                <img src="<?=ROOT?>/assets/images/profile_img.png" alt="profile" class="profile">
                <h3>Admin</h3>
            </a>
            <form action="<?=ROOT?>/Logout" method="POST">
                <button type="submit" style="background: none; border: none; padding: 0;">
                    <img src="<?=ROOT?>/assets/images/logout.png" alt="logout" class="logout">
                </button>
            </form>
        </div>
    </div>
    <button class="toggle-btn" id="toggle-btn">&#x25C0;</button>
    <div class="main-content" id="main-content">
        <h2>Feedbacks</h2>
        <div id="feedbacks-container" class="feedbacks-container">
            <?php foreach ($feedbacks as $feedback): ?>
            <div class="card">
                <div class="feedback-header">
                    <span>
                        <?= htmlspecialchars($feedback->FeedbackDate) ?>
                    </span>
                </div>
                <div class="feedback-content">
                    <?= htmlspecialchars($feedback->FeedbackContent) ?>
                </div>
                <div class="feedback-rating">
                    Rating:
                    <?php for ($i = 0; $i < 5; $i++): ?>
                    <span class="star <?= $i < $feedback->Rating ? 'filled' : '' ?>">★</span>
                    <?php endfor; ?>
                    <div class="feedback-client-id">Client ID: <?= htmlspecialchars($feedback->ClientName) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="<?=ROOT?>/assets/js/script.js"></script>
</body>

</html>