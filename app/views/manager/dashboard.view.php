<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Manager/nav.css">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Manager/manager_dashboard.css">
    <title>Dashboard | Manager</title>
</head>

<body>
    <div class="sidebar" id="sidebar">
        <div class="header">
            <a href="<?= ROOT ?>">
                <img src="<?= ROOT ?>/assets/images/logo.png" alt="logo" class="logo">
            </a>
            <a href="<?= ROOT ?>">
                <h1 class="name">Flexwell</h1>
            </a>
        </div>
        <br> 
        <ul class="navbar">
            <li><a href="<?= ROOT ?>/manager" class="active">Dashboard</a></li>
            <li><a href="<?= ROOT ?>/Manager/join_request">Join requests</a></li>
            <li><a href="<?= ROOT ?>/Manager/meeting_request">Meetings</a></li>
            <li><a href="<?= ROOT ?>/Manager/consultation_request">Consultations</a></li>
            <li><a href="<?= ROOT ?>/Manager/orders">Orders</a></li>
            <li><a href="<?=ROOT?>/Manager/Reports">Reports</a></li>
        </ul>
        <div class="sidebar-foot">
            <a href="<?= ROOT ?>/Manager/managerprofile" class="profile-link">
                <img src="<?= ROOT ?>/assets/images/profile_img.png" alt="profile" class="profile">
                <h3><?= htmlspecialchars($UserName) ?></h3>
            </a>
            <form action="<?= ROOT ?>/Logout" method="POST">
                <button type="submit" style="background: none; border: none; padding: 0;">
                    <img src="<?= ROOT ?>/assets/images/logout.png" alt="logout" class="logout">
                </button>
            </form>
        </div>
    </div>
    <button class="toggle-btn" id="toggle-btn">&#x25C0;</button>

    <main class="main-content">
        <div class="header-main">
          <div>
            <div class="greeting">Welcome back, <?=htmlspecialchars($data['UserName'])?></div>
            <div class="date"><?= date('F j, Y | l') ?></div>
            </div>
        </div>

        <div class="widgets">
          <div class="widget">
            <div class="widget-label">Total Clients</div>
            <div class="widget-value"><?= htmlspecialchars($data['totalClients']) ?></div>
            <div class="widget-trend trend-up">
              <span class="trend-icon">↑</span> 12% this month
            </div>
          </div>

          <div class="widget">
            <div class="widget-label">Monthly Revenue</div>
            <div class="widget-value">Rs. <?=htmlspecialchars(number_format($data['revenue']))?></div>
            <div class="widget-trend trend-up">
              <span class="trend-icon">↑</span> 8% vs last month
            </div>
          </div>

          <div class="widget">
            <div class="widget-label">Active Subscriptions</div>
            <div class="widget-value"><?= htmlspecialchars($data['activeSubscriptions']) ?></div>
            <div class="widget-trend trend-up">
              <span class="trend-icon">↑</span> 5% this month
            </div>
          </div>

          <div class="widget">
            <div class="widget-label">Trainer Utilization</div>
            <div class="widget-value"><?= htmlspecialchars($data['trainerUtilization']) ?>%</div>
            <div class="widget-trend <?= $data['trainerUtilization'] >= 50 ? 'trend-up' : 'trend-down' ?>">
                <span class="trend-icon"><?= $data['trainerUtilization'] >= 50 ? '↑' : '↓' ?></span> 
                <?= $data['trainerUtilization'] >= 50 ? 'Good' : 'Needs Improvement' ?>
            </div>
          </div>
        </div>
        <div class="tables-row">
          <div class="table-card">
            <div class="table-header">
              <div class="chart-title">Upcoming Consultations</div>
              <div class="view-all">View All</div>
            </div>
            <table class="table">
              <thead>
                <tr>
                  <th>Client</th>
                  <th>Trainer/Consultant</th>
                  <th>Type</th>
                  <th>Date</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php if(!empty($data['meeting'])):?>
                <?php foreach($data['meeting'] as $meeting):?>
                <tr>
                  <td><?=htmlspecialchars($meeting->ClientName)?></td>
                  <td><?=htmlspecialchars($meeting->ConsultantName)?></td>
                  <td><?=htmlspecialchars($meeting->Type)?></td>
                  <td>Apr 28, 10:00 AM</td>
                  <td><span class="status status-upcoming">Upcoming</span></td>
                </tr>
                <?php endforeach?>
                <?php else:?>
                    <tr>No upcoming consultation</tr>
                <?php endif;?>
                <?php if(!empty($data['tmeetings'])):?>
                <?php foreach($data['tmeetings'] as $meeting):?>
                <tr>
                  <td><?=htmlspecialchars($meeting->ClientName)?></td>
                  <td><?=htmlspecialchars($meeting->TrainerName)?></td>
                  <td><?=htmlspecialchars($meeting->Type)?></td>
                  <td>Apr 28, 10:00 AM</td>
                  <td><span class="status status-upcoming">Upcoming</span></td>
                </tr>
                <?php endforeach?>
                <?php else:?>
                    <tr>No upcoming meetings</tr>
                <?php endif;?>
              </tbody>
            </table>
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
        </div>
      </main>
    <script src="<?= ROOT ?>/assets/js/script.js"></script>
</body>

</html>