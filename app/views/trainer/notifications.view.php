<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/trainerprofile.css">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/notifications.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <title>Document</title>
</head>
<body>
<?php include 'sidebar.view.php'; ?>

    <!-- notifications.view.php -->
<div class="main-content">
    <div class="notifications-header">
        <h1 class="page-title">Notifications</h1>
        <div class="notifications-actions">
            <button class="filter-btn">
                <i class="fas fa-filter"></i> Filter
                <div class="filter-dropdown">
                    <label><input type="checkbox" checked> Client Requests</label>
                    <label><input type="checkbox" checked> Workout Updates</label>
                    <label><input type="checkbox" checked> Session Reminders</label>
                    <label><input type="checkbox" checked> Progress Updates</label>
                </div>
            </button>
            <button class="mark-read-btn"><i class="fas fa-check-double"></i> Mark All as Read</button>
        </div>
    </div>

    <div class="notifications-container">
        <!-- Today -->
        <div class="notifications-group">
            <h2 class="date-header">Today</h2>
            <div class="notifications-list">
                <div class="notification-item unread">
                    <div class="notification-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-header">
                            <h4>New Client Request</h4>
                            <span class="notification-time">2 hours ago</span>
                        </div>
                        <p>Sarah Johnson has requested to join as your client</p>
                        <div class="notification-actions">
                            <button class="action-btn accept">Accept</button>
                            <button class="action-btn decline">Decline</button>
                        </div>
                    </div>
                </div>

                <div class="notification-item unread">
                    <div class="notification-icon">
                        <i class="fas fa-dumbbell"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-header">
                            <h4>Workout Completed</h4>
                            <span class="notification-time">5 hours ago</span>
                        </div>
                        <p>John Smith completed his workout session for today</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Yesterday -->
        <div class="notifications-group">
            <h2 class="date-header">Yesterday</h2>
            <div class="notifications-list">
                <div class="notification-item">
                    <div class="notification-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-header">
                            <h4>Session Reminder</h4>
                            <span class="notification-time">1 day ago</span>
                        </div>
                        <p>Upcoming training session with Mike Brown tomorrow at 10:00 AM</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Week -->
        <div class="notifications-group">
            <h2 class="date-header">This Week</h2>
            <div class="notifications-list">
                <div class="notification-item">
                    <div class="notification-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-header">
                            <h4>Progress Update</h4>
                            <span class="notification-time">2 days ago</span>
                        </div>
                        <p>Emily Davis reached her monthly weight loss goal</p>
                    </div>
                </div>

                <div class="notification-item">
                    <div class="notification-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-header">
                            <h4>Diet Plan Update</h4>
                            <span class="notification-time">3 days ago</span>
                        </div>
                        <p>Alex Wilson has updated their meal tracking for the week</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Load More Button -->
    <button class="load-more-btn">Load More</button>
</div>
</body>
</html>