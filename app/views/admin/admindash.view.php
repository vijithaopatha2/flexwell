<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/nav.css">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Admin/Admindash.css">
    <script src="<?= ROOT ?>/assets/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Admin Dashboard</title>
    <style>
    .header-icons {
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 20px;
        justify-content: flex-end;
    }

    .icon-btn {
        position: relative;
        text-decoration: none;
        font-size: 1.5rem;
        color: #333;
        padding: 8px;
        transition: transform 0.2s;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-btn:hover {
        transform: scale(1.1);
        background: rgba(255, 255, 255, 1);
    }

    .badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background-color: #dc3545;
        color: white;
        border-radius: 50%;
        padding: 2px 6px;
        font-size: 0.7rem;
        min-width: 18px;
        text-align: center;
    }
    </style>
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
            <li><a href="<?=ROOT?>/Admin/" class="active">Dashboard</a></li>
            <li><a href="<?=ROOT?>/Admin/package">Package</a></li>
            <li><a href="<?=ROOT?>/Admin/users">User Accounts </a></li>
            <li><a href="<?=ROOT?>/AnnouncementController">Announcements</a></li>
            <li><a href="<?=ROOT?>/Admin/feedbacks">Feedbacks</a></li>
            <li><a href="<?=ROOT?>/JoinRequest">Join Requests</a></li>
            <li><a href="<?=ROOT?>/Admin/profile">Settings</a></li>
            <li><a href="<?=ROOT?>/Admin/Reports">Reports</a></li>
        </ul>
        <div class="sidebar-foot" style=" display: flex;">
            <a href="<?=ROOT?>/Admin/adminprofile" class="profile-link">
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
        <div class="header-icons">
            <a class="icon-btn" href="<?= ROOT ?>/notifications" id="notifications-btn">
                <i class="fas fa-bell"></i>
                <span class="badge" id="notifications-badge" style="display: none;">0</span>
            </a>
            <a class="icon-btn" href="<?= ROOT ?>/chat" id="chat-btn">
                <i class="fas fa-comment"></i>
                <span class="badge" id="chat-badge" style="display: none;">0</span>
            </a>
        </div>
        <!-- Statistics Cards Section -->
        <div class="cards">
            <div class="card">
                <div class="box">
                    <h1><?php echo isset($data['totalActiveClients']) ? $data['totalActiveClients'] : 'N/A'; ?></h1>
                    <h3>Total Active Clients:</h3>
                </div>
                <div class="icon-class">
                    <img src="<?= ROOT ?>/assets/images/customer.png" alt="client" width="50px" height="50px">
                </div>
            </div>
            <div class="card">
                <div class="box">
                    <h1><?php echo isset($data['totalActiveTrainers']) ? $data['totalActiveTrainers'] : 'N/A'; ?></h1>
                    <h3>Total Active Trainers</h3>
                </div>
                <div class="icon-class">
                    <img src="<?= ROOT ?>/assets/images/customer.png" alt="Trainer" width="50px" height="50px">
                </div>
            </div>
            <div class="card">
                <div class="box">
                    <h1><?php echo isset($data['totalDietPlans']) ? $data['totalDietPlans'] : 'N/A'; ?></h1>
                    <h3>Total Active Diet Plans</h3>
                </div>

            </div>
            <div class="card">
                <div class="box">
                    <h1><?php echo isset($data['totalWorkoutPlans']) ? $data['totalWorkoutPlans'] : 'N/A'; ?></h1>
                    <h3>Total Active Workout Plans</h3>
                </div>
            </div>
        </div>    

          <div class="table-card">
            <div class="table-header">
              <div class="chart-title">Recent Orders</div>
              <div class="view-all">View All</div>
            </div>
            <table class="table">
              <thead>
                <tr>
                  <th>Client</th>
                  <th>Package</th>
                  <th>Amount</th>
                  <th>Date</th>
                  <th>Status</th>
                </tr>
              </thead>
              <?php if(!empty($data['recentOrders'])):?>
              <tbody>
                <?php foreach($data['recentOrders'] as $order):?>
                <tr>
                  <td><?=htmlspecialchars($order->ClientName)?></td>
                  <td><?=htmlspecialchars($order->PackageName)?></td>
                  <td><?=htmlspecialchars($order->amount)?></td>
                  <td><?=htmlspecialchars($order->created_at)?></td>
                  <td>
                    <span class="status status-completed">Completed</span>
                  </td>
                </tr>
                <?php endforeach?>
              </tbody>
              <?php else:?>
                <tbody>
                    <td>No Recent Orders</td>
                </tbody>
                <?php endif;?>
            </table>
          </div>
          <div class="charts-box">
            <div class="chart-container">
                <canvas id="rolesPieChart"></canvas>
            </div>
            <div class="chart-container">
                <canvas id="stackedBarChart"></canvas>
            </div>
        </div>
        </div>
    </div>


    <script>
    // Pie Chart for Roles Distribution
    const clients = <?= json_encode($data['totalClients']) ?>;
    const trainers = <?= json_encode($data['totalTrainers']) ?>;
    const medicalConsultants = <?= json_encode($data['totalMedicalConsultants']) ?>;

    const paymentMonths = <?= json_encode($data['paymentMonths']) ?>; // Months
    const paymentTotals = <?= json_encode($data['paymentTotals']) ?>;
    const rolesPieChartCtx = document.getElementById('rolesPieChart').getContext('2d');
    const rolesPieChart = new Chart(rolesPieChartCtx, {
        type: 'pie',
        data: {
            labels: ['Clients', 'Trainers', 'Medical Consultants'],
            datasets: [{
                label: 'Role Distribution',
                data: [clients, trainers, medicalConsultants], // Example data (replace with dynamic data)
                backgroundColor: ['#1abc9c', '#3498db', '#e74c3c'], // Green, Blue, Red
                borderColor: ['#16a085', '#2980b9', '#c0392b'],
                borderWidth: 1
            }]
        },
        options: { 
            responsive: true
        }
    });

    // Stacked Bar Chart for Payments over Time
    const stackedBarChartCtx = document.getElementById('stackedBarChart').getContext('2d');
    const stackedBarChart = new Chart(stackedBarChartCtx, {
        type: 'bar',
        data: {
            labels: paymentMonths, // Example months
            datasets: [{
                label: 'Total Payments',
                data: paymentTotals, 
                backgroundColor: '#85d3f2', 
                borderColor: '#6bbde0', 
                borderWidth: 1
            }]
        },
        options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Total Payments (Rs.)'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Months'
                }
            }
        }
    }
    });

    // Function to update notification count
    async function updateNotificationCount() {
        try {
            const response = await fetch('<?= ROOT ?>/notifications/getUnreadCount');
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
            const response = await fetch('<?= ROOT ?>/chat/getUnreadCount');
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