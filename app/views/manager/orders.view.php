<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Manager/nav.css">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Manager/orders.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Orders</title>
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
            <li><a href="<?= ROOT ?>/manager">Dashboard</a></li>
            <li><a href="<?= ROOT ?>/Manager/join_request">Join requests</a></li>
            <li><a href="<?= ROOT ?>/Manager/meeting_request">Meetings</a></li>
            <li><a href="<?= ROOT ?>/Manager/consultation_request">Consultations</a></li>
            <li><a href="<?= ROOT ?>/Manager/orders" class="active">Orders</a></li>
            <li><a href="<?=ROOT?>/Manager/Reports">Reports</a></li>
        </ul>
        <div class="sidebar-foot">
            <a href="<?= ROOT ?>/Manager/managerprofile" class="profile-link">
                <img src="<?= ROOT ?>/assets/images/profile_img.png" alt="profile" class="profile">
                <!-- <h3><?= htmlspecialchars($UserName) ?></h3> -->
            </a>
            <form action="<?= ROOT ?>/Logout" method="POST">
                <button type="submit" style="background: none; border: none; padding: 0;">
                    <img src="<?= ROOT ?>/assets/images/logout.png" alt="logout" class="logout">
                </button>
            </form>
        </div>
    </div>
    <button class="toggle-btn" id="toggle-btn">&#x25C0;</button>

    <!-- content start -->
    <div class="main-content" id="main-content">
        <!-- Flash message -->
        <?php if (!empty($flash_message)): ?>
            <div class="flash-message">
                <?= htmlspecialchars($flash_message) ?> 
            </div>
        <?php endif; ?>

        <main >
        <div class="header">
          <div class="page-title">Orders Management</div>
        </div>

        <div class="filters-bar">
            <form method="GET" action="<?= ROOT ?>/Manager/orders">
                <div class="filter-group">
                    <div class="filter">
                        <label for="start_date">Start Date:</label>
                        <input type="date" name="start_date" id="start_date">
                    </div>
                    <div class="filter">
                        <label for="end_date">End Date:</label>
                        <input type="date" name="end_date" id="end_date">
                    </div>
                    <div class="filter">
                        <label for="package_type">Package Type:</label>
                        <select name="package_type" id="package_type">
                            <?php if(!empty($data['packages'])):?>
                            <option value="">All</option>
                            <?php foreach($data['packages'] as $package):?>
                            <option value="Basic Plan"><?=htmlspecialchars($package->PackageName)?></option>
                            <?php endforeach?>
                            <?php else:?>
                            <option value="Ultimate Plan">Select option</option>
                            <?php endif?>
                        </select>
                    </div>
                    <div class="filter">
                    <button type="submit" class="filter-btn">Apply Filters</button>
                    </div>
                </div>
                
            </form>
        </div>

        <div class="orders-stats">
          <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <div class="stat-value"><?= htmlspecialchars($data['totalOrders']) ?></div>
            <div class="trend <?= $data['totalOrdersChange'] >= 0 ? 'trend-up' : 'trend-down' ?>">
                <span><?= $data['totalOrdersChange'] >= 0 ? '↑' : '↓' ?></span> 
                <?= htmlspecialchars(abs(round($data['totalOrdersChange'], 2))) ?>% from last month
            </div>          
        </div>
          <div class="stat-card">
            <div class="stat-label">Revenue</div>
            <div class="stat-value">Rs. <?= htmlspecialchars(number_format($data['totalRevenue'], 2)) ?></div>
            <div class="trend <?= $data['totalRevenueChange'] >= 0 ? 'trend-up' : 'trend-down' ?>">
            <span><?= $data['totalRevenueChange'] >= 0 ? '↑' : '↓' ?></span> 
            <?= htmlspecialchars(abs(round($data['totalRevenueChange'], 2))) ?>% from last month
        </div>
        </div>
          <div class="stat-card">
            <div class="stat-label">Average Order Value</div>
            <div class="stat-value">Rs. <?= htmlspecialchars(number_format($data['avgOrderValue'], 2)) ?></div>
            <div class="trend trend-down">
              <span>↓</span> 3% from last month
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-label">New Subscriptions</div>
            <div class="stat-value"><?= htmlspecialchars($data['newSubscriptions']) ?></div>
            <div class="trend trend-up"><span>↑</span> 15% from last month</div>
          </div>
        </div>

        <div class="orders-table-container">
          <div class="table-header">
            <div class="table-title">Recent Orders</div>
            <div class="table-actions">
            </div>
          </div>

          <table class="orders-table">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Client</th>
                <th>Package</th>
                <th>Date</th>
                <th>Amount</th>
              </tr>
            </thead>
            <tbody>
                <?php if (!empty($data['orders'])): ?>
                    <?php foreach ($data['orders'] as $order): ?>
                        <tr>
                            <td>#<?= htmlspecialchars($order->order_id) ?></td>
                            <td><?= htmlspecialchars($order->ClientName) ?></td>
                            <td><?= htmlspecialchars($order->PackageName) ?></td>
                            <td><?= htmlspecialchars($order->OrderDate) ?></td>
                            <td>Rs. <?= htmlspecialchars(number_format($order->amount, 2)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No orders found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
          </table>
          <div class="pagination">
            <?php if ($data['currentPage'] > 1): ?>
                <a href="<?= ROOT ?>/Manager/orders?page=<?= $data['currentPage'] - 1 ?>" class="page-btn">←</a>
            <?php endif; ?>

            <span class="current-page">Page <?= $data['currentPage'] ?></span>

            <a href="<?= ROOT ?>/Manager/orders?page=<?= $data['currentPage'] + 1 ?>" class="page-btn">→</a>
        </div>
        
        </div>
      </main>

        
    <script src="<?= ROOT ?>/assets/js/script.js"></script>
</body>

</html>