<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href='<?=ROOT?>/assets/css/loginSignup.css'>
</head>
<body>
    <div class="container">
    <?php if (!empty($data['errors'])): ?>
        <div class="modal-overlay" id="errorModal">
        <div class="modal-content">
            <?php foreach ($data['errors'] as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
            <button class="close-btn" onclick="closeModal()">Close</button>
        </div>
    </div>
    <?php endif; ?>
    <div class="left-column">
            <div class="header"> 
                <div class="header-left">
                    <a href="<?=ROOT?>/Trainer/">
                        <img src="<?=ROOT?>/assets/images/logo.png" alt="logo" class="logo">
                    </a>
                    <a href="<?=ROOT?>/Trainer/">
                        <h1 class="name">Flexwell</h1>
                    </a>
                </div>
                <div class="chip">
                    <a href="<?=ROOT?>/Home">Back to website →</a>
                </div>
            </div>
            <img src="<?=ROOT?>/assets/images/login.png" alt="Login Illustration" class="login-image">
            </div>
        <div class = "right-column">
        <form class="form" method="post">
            <h1 style="text-align: center; margin-bottom:40px;">Sign Up</h1>
            <input type="text" name = "UserName"placeholder="Username" required>
            <input type="email" name = "Email" placeholder="Email" required>
            <input type="password" name = "Password" placeholder="Password" required>
            <input type="password" name = "confirm_password" placeholder="Confirm Password" required>
            <button type="submit" class="submit-btn">Sign Up</button>
            <p class="switch-link">Already have an account? <a href="Login">Login</a></p>
        </form>
    </div> 
    </div>
    <script>
        function closeModal() {
            const modal = document.getElementById('errorModal');
            if (modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
