<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Clients</title>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/clients.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <script src="<?=ROOT?>/assets/js/Trainer/clients.js"></script>
</head>
<body>
    <?php include 'sidebar.view.php'; ?>
    <div class="main-content" id="main-content">
        <div class="header-container">
            <h1 style="color: white;">My Clients</h1>
            <div class="search-container">
                <input type="text" id="search-input" placeholder="Clients...">
                <button id="search-button">Search</button>
            </div>
        </div>
        <br>
        <div class="cli_table_bg">
            <table class="cli_table">
               
                    <tr>
                        <th>Client Name</th>
                        <th>Client Email</th>
                        <th>Client Phone</th>
                        <th>Client DOB</th>
                    </tr>

                    <?php if(!empty($data['myClients'])): ?>
                        <?php foreach ($data['myClients'] as $client): ?>
                            <tr data-href="<?=ROOT?>/TrainerController/clientprofile/<?= $client['clientID'] ?>">
                                <td style="display: flex; align-items: center;"><img src="<?=ROOT?>/assets/images/profile_img.png" style="padding: 0 10px 0 0;"><?= htmlspecialchars($client['name']) ?></td>
                                <td><?= htmlspecialchars($client['email']) ?></td>
                                <td><?= htmlspecialchars($client['phone']) ?></td>
                                <td><?= htmlspecialchars($client['dob']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">No clients found.</td>
                        </tr>
                    <?php endif; ?>
            </table>
        </div>
    </div>
</body>
</html>