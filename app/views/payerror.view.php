<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/payment.css">
</head>
<body>
    <?php include 'header.view.php'; ?>
    <div class="error-container">
        <h1>Payment Failed</h1>
        <p><?= $data['error'] ?? 'An error occurred during payment.' ?></p>
        <a href="<?=ROOT?>/ClientPlansController" class="btn">Try Again</a>
    </div>
    <?php include 'footer.view.php'; ?>
</body>
</html>