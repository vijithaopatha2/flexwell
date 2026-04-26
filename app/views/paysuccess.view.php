<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/payment.css">
</head>
<body>
    <?php include 'header.view.php'; ?>
    <div class="success-container">
        <h1>Payment Successful!</h1>
        <p>Your subscription has been activated.</p>
        <a href="<?=ROOT?>/home" class="btn">Go to Dashboard</a>
    </div>
    <?php include 'footer.view.php'; ?>
</body>
</html>