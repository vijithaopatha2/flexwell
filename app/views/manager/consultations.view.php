<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Manager/nav.css">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Manager/meeting_request.css">
    <title>Document</title>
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
            <li><a href="<?= ROOT ?>//Manager/join_request">Join requests</a></li>
            <li><a href="<?= ROOT ?>/Manager/meeting_request">Meetings</a></li>
            <li><a href="<?= ROOT ?>/Manager/consultation_request" class="active">Consultations</a></li>
            <li><a href="<?= ROOT ?>/Manager/orders">Orders</a></li>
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

    <div class="main-content" id="main-content">
    <h2 style="color:white; margin-left:20px; padding:10px">Upcoming Consultaions</h2>
        <table class="meeting-table">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Consultant</th>
                    <th>Date</th>
                    <th>Time</th>
                </tr>
            </thead>
            <?php if(!empty($data['consultations'])):?>
            <tbody>
                <?php foreach ($data['consultations'] as $consultation): ?>
                    <tr>
                        <td><?= htmlspecialchars($consultation->ClientName) ?></td>
                        <td><?= htmlspecialchars($consultation->ConsultantName) ?></td>
                        <td><?= htmlspecialchars($consultation->Date) ?></td>
                        <td><?= htmlspecialchars($consultation->Time) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <?php else:?>
                <tbody>
                    <tr>
                        <td colspan="4" style="text-align: center;">No consultations found.</td>
                    </tr>
                </tbody>
            <?php endif;?>
        </table>

    </div>
    <script src="<?= ROOT ?>/assets/js/script.js"></script>
</body>

</html>