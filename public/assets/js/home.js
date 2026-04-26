// Create stars
document.addEventListener("DOMContentLoaded", function() {
    const starsContainer = document.getElementById('stars-container');
    const starCount = 100;
    
    for (let i = 0; i < starCount; i++) {
        const star = document.createElement('div');
        star.className = 'star';
        
        // Random star properties
        const size = Math.random() * 3 + 1; // 1-4px
        const posX = Math.random() * 100; // 0-100%
        const posY = Math.random() * 100; // 0-100%
        const delay = Math.random() * 4; // 0-4s delay
        const duration = 3 + Math.random() * 2; // 3-5s duration
        
        // Apply styles
        star.style.width = `${size}px`;
        star.style.height = `${size}px`;
        star.style.left = `${posX}%`;
        star.style.top = `${posY}%`;
        star.style.animationDelay = `${delay}s`;
        star.style.animationDuration = `${duration}s`;
        
        starsContainer.appendChild(star);
    }
    
    // User login check - we'll get this from a global variable set in the HTML
    // These variables should be set in the HTML before this script runs
    if (typeof isLoggedIn === 'undefined') {
        isLoggedIn = false;
    }
    if (typeof username === 'undefined') {
        username = '';
    }
    
    console.log("Login status:", isLoggedIn);
    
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
    
    // Show appropriate header based on login status
    if (isLoggedIn === true) {
        registeredHeader.style.display = 'flex';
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
        nonRegisteredHeader.style.display = 'flex';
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
        const timestamp = new Date().getTime();
        // Get the root path from a global variable or construct it
        const rootPath = window.rootPath || ''; // This should be set in your HTML
        const response = await fetch(`${rootPath}/notifications/getUnreadCount?_=${timestamp}`);
        if (!response.ok) throw new Error('Network response was not ok');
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

async function updateChatCount() {
    try {
        // Get the root path from a global variable or construct it
        const rootPath = window.rootPath || ''; // This should be set in your HTML
        const response = await fetch(`${rootPath}/chat/getUnreadCount`);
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

// This relies on isLoggedIn being set globally
if (typeof isLoggedIn !== 'undefined' && isLoggedIn) {
    setInterval(() => {
        updateNotificationCount();
        updateChatCount();
    }, 30000);
}