<?php
// Check if the user is logged in
$is_logged_in = isset($_SESSION['USER']) && !empty($_SESSION['USER']); // Check for the 'USER' session variable
$username = $is_logged_in ? $_SESSION['USER']->UserName : ''; // Use the UserName from the USER session

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?=ROOT?>/assets/css/header.css" />
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
  <style>
    /* Additional header styles */
    .mobile-menu-btn {
      display: none;
    }
   

    @media (max-width: 768px) {
      .mobile-menu-btn {
        display: block;
        position: absolute;
        right: 20px;
        top: 20px;
        background: none;
        border: none;
        cursor: pointer;
        z-index: 1000;
      }
      
      .mobile-menu-btn span {
        display: block;
        width: 33px;
        height: 4px;
        margin: 5px 0;
        background-color: white;
        border-radius: 3px;
      }
      
      .nav-bar {
        height: auto;
        flex-direction: column;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        padding: 0;
      }
      
      .nav-bar.active {
        max-height: 500px;
        padding: 10px 0;
      }
      
      .nav-button {
        margin: 5px 0;
        width: 90%;
        text-align: center;
      }
      
      /* Hide header icons on mobile */
      .header-icons {
        display: none;
      }
      
      /* Mobile menu user actions */
      .mobile-user-actions {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        padding: 10px 0;
        border-top: 1px solid rgba(255, 255, 255, 0.2);
        margin-top: 10px;
      }
      
      .mobile-user-actions .mobile-buttons {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 10px;
      }
      
      .mobile-user-actions .icon-btn {
        font-size: 1.4rem;
        padding: 8px;
      }
      
      .mobile-user-actions .mobile-profile {
        margin-top: 5px;
      }
    }
    
    /* Adjustments for very small screens */
    @media (max-width: 480px) {
      .logo-image {
        width: 50px;
        height: 50px;
      }
      
      .auth-link {
        padding: 8px 12px;
        font-size: 14px;
      }
    }
    
    /* Desktop styles overrides */
    @media (min-width: 769px) {
      .mobile-menu-btn {
        display: none;
      }
      
      .nav-bar {
        display: flex;
        flex-direction: row;
      }
      
      .mobile-user-actions {
        display: none;
      }
    }
    
    /* Common responsive styles */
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
    
    .icon-btn {
      position: relative;
      text-decoration: none;
      font-size: 1.2rem;
      color: white;
      padding: 5px;
      transition: transform 0.2s;
    }
    
    .icon-btn:hover {
      transform: scale(1.1);
    }
  </style>
</head>
<body>
  <!-- Pass PHP variable to JavaScript -->
  <script>
    const isLoggedIn = <?= json_encode($is_logged_in) ?>;
    const username = <?= json_encode($username) ?>;
  </script>

<header id="non-registered-header" class="header-common" style="display: flex;">
        <button class="mobile-menu-btn" id="non-reg-menu-btn">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="header-top">
            <div class="logo-container">
                <img src="<?=ROOT?>/assets/images/logo.png" alt="logo" class="logo-image">
                <div class="logo-text">FLEXWELL</div>
            </div>
            <div class="auth-buttons">
                <a href="<?=ROOT?>/Signup" class="auth-link">Sign up</a>
                <a href="<?=ROOT?>/Login" class="auth-link login">Log in</a>
            </div>
        </div>
        <nav class="nav-bar" id="non-reg-nav">
            <a href="<?=ROOT?>/home" class="nav-button">HOME</a>
            <a href="<?=ROOT?>/Login" class="nav-button">MEETINGS</a>
            <a href="<?=ROOT?>/WorkoutAndDietPlans" class="nav-button">WORKOUT AND DIET PLANS</a>
            <a href="<?=ROOT?>/resource" class="nav-button">RESOURCES</a>
            <a href="<?=ROOT?>/joinus" class="nav-button">JOIN US</a>
        </nav>
    </header>

    <header id="registered-header" class="header-common" style="display: none;">
        <button class="mobile-menu-btn" id="reg-menu-btn">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="header-top">
            <div class="logo-container">
                <img src="<?=ROOT?>/assets/images/logo.png" alt="logo" class="logo-image">
                <div class="logo-text">FLEXWELL</div>
            </div>
            <div class="header-icons">
                <a class="icon-btn" href="<?=ROOT?>/notifications" id="notifications-btn">
                    🔔
                    <span class="badge" id="notifications-badge">0</span>
                </a>
                <a class="icon-btn" href="<?=ROOT?>/chat" id="chat-btn">
                    💬
                    <span class="badge" id="chat-badge">0</span>
                </a>
                <div class="auth-buttons">
                    <a href="<?=ROOT?>/clientprofile" class="auth-link login" id="username-link"></a>
                </div>
            </div>
        </div>
        <nav class="nav-bar" id="reg-nav">
            <a href="<?=ROOT?>/home" class="nav-button">HOME</a>
            <a href="<?=ROOT?>/myplans" class="nav-button">MY PLANS</a>
            <a href="<?=ROOT?>/Meeting" class="nav-button">MEETINGS</a>
            <a href="<?=ROOT?>/WorkoutAndDietPlans" class="nav-button">WORKOUT AND DIET PLANS</a>
            <a href="<?=ROOT?>/resource" class="nav-button">RESOURCES</a>
            
            <!-- Mobile User Actions (displayed only in mobile menu) -->
            <div class="mobile-user-actions">
                <div class="mobile-buttons">
                    <a class="icon-btn" href="<?=ROOT?>/notifications">
                        🔔
                        <span class="badge" id="mobile-notifications-badge">0</span>
                    </a>
                    <a class="icon-btn" href="<?=ROOT?>/chat">
                        💬
                        <span class="badge" id="mobile-chat-badge">0</span>
                    </a>
                </div>
                <div class="mobile-profile">
                    <a href="<?=ROOT?>/clientprofile" class="auth-link login" id="mobile-username-link"></a>
                </div>
            </div>
        </nav>
    </header>

  <script>
    // JavaScript to toggle headers
    document.addEventListener("DOMContentLoaded", function() {
      // Get header elements
      const nonRegisteredHeader = document.getElementById('non-registered-header');
      const registeredHeader = document.getElementById('registered-header');
      const usernameLink = document.getElementById('username-link');
      const mobileUsernameLink = document.getElementById('mobile-username-link');
      
      // Get mobile menu elements
      const nonRegMenuBtn = document.getElementById('non-reg-menu-btn');
      const regMenuBtn = document.getElementById('reg-menu-btn');
      const nonRegNav = document.getElementById('non-reg-nav');
      const regNav = document.getElementById('reg-nav');
      
      console.log("Login status:", isLoggedIn);
      
      // Show appropriate header based on login status
      if (isLoggedIn) {
        registeredHeader.style.display = 'block';
        nonRegisteredHeader.style.display = 'none';
        
        if (usernameLink) {
          usernameLink.textContent = username;
        }
        
        if (mobileUsernameLink) {
          mobileUsernameLink.textContent = username;
        }
        
        // Initialize notification and chat counters
        updateNotificationCount();
        updateChatCount();
        
        // Setup mobile menu toggle for registered users
        if (regMenuBtn && regNav) {
          regMenuBtn.addEventListener('click', function() {
            regNav.classList.toggle('active');
          });
        }
      } else {
        nonRegisteredHeader.style.display = 'block';
        registeredHeader.style.display = 'none';
        
        // Setup mobile menu toggle for non-registered users
        if (nonRegMenuBtn && nonRegNav) {
          nonRegMenuBtn.addEventListener('click', function() {
            nonRegNav.classList.toggle('active');
          });
        }
      }
      
      // Close mobile menu when clicking on a nav item
      document.querySelectorAll('.nav-button').forEach(function(button) {
        button.addEventListener('click', function() {
          if (nonRegNav) nonRegNav.classList.remove('active');
          if (regNav) regNav.classList.remove('active');
        });
      });
      
      // Close mobile menu when window is resized to desktop
      window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
          if (nonRegNav) nonRegNav.classList.remove('active');
          if (regNav) regNav.classList.remove('active');
        }
      });
    });

    // Function to update notification count
    async function updateNotificationCount() {
      try {
        // Add a cache-busting parameter to prevent caching issues
        const timestamp = new Date().getTime();
        const response = await fetch(`<?=ROOT?>/notifications/getUnreadCount?_=${timestamp}`);
        
        // Check if the response is OK
        if (!response.ok) {
          console.error('Server returned an error:', response.status, response.statusText);
          return;
        }
        
        // Get the response text first to check if it's valid JSON
        const text = await response.text();
        
        // Try to parse the JSON
        let data;
        try {
          data = JSON.parse(text);
        } catch (parseError) {
          console.error('Invalid JSON response:', text.substring(0, 100) + '...');
          return;
        }
        
        if (data.success) {
          // Update both desktop and mobile notification badges
          const badges = [
            document.getElementById('notifications-badge'),
            document.getElementById('mobile-notifications-badge')
          ];
          
          badges.forEach(badge => {
            if (badge) {
              badge.textContent = data.count;
              badge.style.display = data.count > 0 ? 'block' : 'none';
            }
          });
        } else {
          console.warn('API returned success: false', data.message || 'No error message');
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
          // Update both desktop and mobile chat badges
          const badges = [
            document.getElementById('chat-badge'),
            document.getElementById('mobile-chat-badge')
          ];
          
          badges.forEach(badge => {
            if (badge) {
              badge.textContent = data.count;
              badge.style.display = data.count > 0 ? 'block' : 'none';
            }
          });
        }
      } catch (error) {
        console.error('Error fetching chat count:', error);
      }
    }

    // Update counts every 30 seconds
    if (isLoggedIn) {
      setInterval(() => {
        updateNotificationCount();
        updateChatCount();
      }, 30000);
    }
  </script>
</body>
</html>