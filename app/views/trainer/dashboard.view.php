<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer | Dashboard</title>
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/index.css">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/dashboard.css">
</head>
<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content" id="main-content">
        <div class="welcome-section"> 
            <div>
                <h1 style="color: white;">Dashboard</h1>    
                <h2 style="color: white;">Hello, <?= htmlspecialchars($UserName) ?> 👋</h2>
            </div>
            <div class="header-icons">
                <a class="icon-btn" href="<?=ROOT?>/notifications" id="notifications-btn">
                    <i class="fas fa-bell"></i>
                    <span class="badge" id="notifications-badge" style="display: none;">0</span>
                </a>
                <a class="icon-btn" href="<?=ROOT?>/chat" id="chat-btn">
                    <i class="fas fa-comment"></i>
                    <span class="badge" id="chat-badge" style="display: none;">0</span>
                </a>
            </div>
        </div>
        <div class="dashboard">
            <div class="stats-container">
                <div class="stats-row">
                    <div class="stat-card primary">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-details">
                            <h3>Active Clients</h3>
                            <div class="stat-number"><?=htmlspecialchars($data['countActiveClients']) ?? "-"?></div>
                            <div class="stat-trend <?= $data['percentageChangeClients'] >= 0 ? 'positive' : 'negative' ?? "-"?>">
                                <i class="fas <?= $data['percentageChangeClients'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' ?? "-"?>"></i>
                                <span><?= abs($data['percentageChangeClients']) ?? "-"?>% from last month</span>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card success">
                        <div class="stat-icon">
                            <i class="fas fa-dumbbell"></i>
                        </div>
                        <div class="stat-details">
                            <h3>Active Workout Plans</h3>
                            <div class="stat-number"><?= htmlspecialchars($data['countWorkoutPlans']) ?? "-"?></div>
                            <div class="stat-trend <?= $data['percentageChangeWorkoutPlans'] >= 0 ? 'positive' : 'negative' ?? "-"?>">
                                <i class="fas <?= $data['percentageChangeWorkoutPlans'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' ?? "-" ?>"></i>
                                <span><?= abs($data['percentageChangeWorkoutPlans']) ?? "-"?>% from last month</span>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card warning">
                        <div class="stat-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div class="stat-details">
                            <h3>Active Diet Plans</h3>
                            <div class="stat-number"><?= htmlspecialchars($data['countDietPlans']) ?? "-"?></div>
                            <div class="stat-trend <?= $data['percentageChangeDietPlans'] >= 0 ? 'positive' : 'negative' ?? "-"?>">
                                <i class="fas <?= $data['percentageChangeDietPlans'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' ?? "-"?>"></i>
                                <span><?= abs($data['percentageChangeDietPlans']) ?? "-"?>% from last month</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="stats-row">
                <div class="meetings-table-container">
    <h3>Upcoming Meetings</h3>
    <table class="meetings-table">
        <thead>
            <tr>
                <th>Client Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data['upcomingMeetings'])): ?>
                <?php foreach ($data['upcomingMeetings'] as $meeting): ?>
                    <tr>
                        <td><?= htmlspecialchars($meeting->ClientName) ?></td>
                        <td><?= htmlspecialchars($meeting->MeetingDate) ?></td>
                        <td><?= htmlspecialchars($meeting->MeetingTime) ?></td>
                        <td>
                            <?php if (!empty($meeting->MeetingLink)): ?>
                                <a href="<?= htmlspecialchars($meeting->MeetingLink) ?>" target="_blank" class="join-btn">Join Meeting</a>
                            <?php else: ?>
                                <span class="no-link">No Link Available</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No upcoming meetings.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
                        

                    
                </div>
            </div>
        </div> 
    </div>

    <script>
        // Function to update notification count
        async function updateNotificationCount() {
            try {
                const response = await fetch('<?=ROOT?>/notifications/getUnreadCount');
                const data = await response.json();
                if (data.success) {
                    const badge = document.getElementById('notifications-badge');
                    badge.textContent = data.count;
                    badge.style.display = data.count > 0 ? 'block' : 'none';
                }
            } catch (error) {
                console.error('Error fetching notification count:', error);
            }
        }

        // Function to update chat count
        async function updateChatCount() {
            try {
                const response = await fetch('<?=ROOT?>/chat/getUnreadCount');
                const data = await response.json();
                if (data.success) {
                    const badge = document.getElementById('chat-badge');
                    badge.textContent = data.count;
                    badge.style.display = data.count > 0 ? 'block' : 'none';
                }
            } catch (error) {
                console.error('Error fetching chat count:', error);
            }
        }

        // Initialize counts and set up periodic updates
        document.addEventListener('DOMContentLoaded', () => {
            updateNotificationCount();
            updateChatCount();

            // Update counts every 30 seconds
            setInterval(() => {
                updateNotificationCount();
                updateChatCount();
            }, 30000);
        });
    </script>
</body>
</html>