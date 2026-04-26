<!-- manager -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Manager/nav.css">
<!--     <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Manager/request_style.css">
 --> 
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Admin/Package.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
    <title>Manager Join Requests</title>
    <style>
        /* Dark theme variables for main content only */
        :root {
            --primary-bg: #121212;
            --secondary-bg: #1e1e1e;
            --card-bg: #252525;
            --accent-color: #6c5ce7;
            --accent-hover: #5649c0;
            --text-primary: #ffffff;
            --text-secondary: #b3b3b3;
            --success-color: #00b894;
            --danger-color: #ff7675;
            --border-radius: 12px;
            --box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            --transition: all 0.3s ease;
        }

        /* Main content styling */
        .main-content {
            margin-left: 270px;
            padding: 30px;
            transition: var(--transition);
            background-color: var(--primary-bg);
            min-height: 100vh;
            color: var(--text-primary);
            font-family: 'Poppins', sans-serif;
        }

        .main-content h2 {
            font-size: 2rem;
            margin-left: 30px;
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
            color: var(--text-primary);
        }

        .main-content h2:after {
            content: '';
            position: absolute;
            width: 50%;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-color), transparent);
            bottom: 0;
            left: 0;
            border-radius: 10px;
        }

        /* Tab Bar Styling */
        .tab-container {
            margin: 30px 0;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            position: relative;
        }

        .tab-container:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
        }

        .tab {
            padding: 12px 25px;
            background-color: var(--card-bg);
            color: var(--text-secondary);
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tab:hover {
            background-color: #2d2d2d;
            color: var(--text-primary);
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .tab.active {
            background-color: var(--accent-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(108, 92, 231, 0.4);
        }

        .tab.active:after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 8px;
            height: 8px;
            background: var(--accent-color);
            border-radius: 50%;
        }

        .tab-count {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 2px 8px;
            font-size: 0.8rem;
            min-width: 24px;
            text-align: center;
        }

        /* Card Layout */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 25px;
            margin-top: 30px;
            min-height: 200px;
        }

        .request-card {
            background-color: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 25px;
            transition: var(--transition);
            animation: fadeIn 0.5s ease-in-out;
            position: relative;
            overflow: hidden;
        }

        .request-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            background-color: #2d2d2d;
        }

        .request-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--accent-color);
            border-radius: var(--border-radius) 0 0 var(--border-radius);
        }

        .request-card.needs-approval::before {
            background: var(--danger-color);
        }

        .request-card.approved::before {
            background: var(--success-color);
        }

        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: var(--accent-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-right: 15px;
            box-shadow: 0 4px 10px rgba(108, 92, 231, 0.3);
        }

        .user-info {
            flex: 1;
        }

        .user-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
            color: var(--text-primary);
        }

        .user-profession {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin: 5px 0 0;
        }

        .card-detail {
            display: flex;
            margin-bottom: 12px;
            align-items: center;
        }

        .detail-label {
            min-width: 80px;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .detail-value {
            color: var(--text-primary);
            font-weight: 500;
            word-break: break-word;
        }

        .card-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Button styling */
        .view-btn {
            display: inline-block;
            padding: 8px 15px;
            background-color: rgba(108, 92, 231, 0.2);
            color: var(--accent-color);
            text-decoration: none;
            border-radius: var(--border-radius);
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .view-btn:hover {
            background-color: var(--accent-color);
            color: white;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(108, 92, 231, 0.4);
        }

        .approve-btn {
            padding: 8px 15px;
            background-color: var(--success-color);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
        }

        .approve-btn:hover {
            background-color: #00a884;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 184, 148, 0.4);
        }

        .approved-text {
            color: var(--success-color);
            font-weight: 500;
            position: relative;
            padding: 8px 15px 8px 35px;
            background-color: rgba(0, 184, 148, 0.1);
            border-radius: var(--border-radius);
            display: inline-flex;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 184, 148, 0.2);
            transition: var(--transition);
            border-left: 3px solid var(--success-color);
        }

        .approved-text:before {
            content: '✓';
            position: absolute;
            left: 15px;
            font-weight: bold;
            font-size: 1.1rem;
            color: var(--success-color);
            animation: pulse-check 2s infinite;
        }

        @keyframes pulse-check {
            0% { opacity: 0.8; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.1); }
            100% { opacity: 0.8; transform: scale(1); }
        }

        .approved-text:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 184, 148, 0.3);
            background-color: rgba(0, 184, 148, 0.15);
        }

        /* Add a subtle glow effect */
        .approved-text::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: var(--border-radius);
            box-shadow: 0 0 8px rgba(0, 184, 148, 0.3);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .approved-text:hover::after {
            opacity: 1;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        /* Loading animation */
        .loader {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
        }

        .loader-circle {
            width: 15px;
            height: 15px;
            background-color: var(--accent-color);
            border-radius: 50%;
            margin: 0 5px;
            animation: bounce 1.5s infinite ease-in-out;
        }

        .loader-circle:nth-child(1) { animation-delay: 0s; }
        .loader-circle:nth-child(2) { animation-delay: 0.2s; }
        .loader-circle:nth-child(3) { animation-delay: 0.4s; }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 50px 0;
            color: var(--text-secondary);
        }

        .empty-state-icon {
            font-size: 5rem;
            margin-bottom: 20px;
            color: var(--accent-color);
            opacity: 0.5;
        }

        /* Keep the toggle button styling */
        .toggle-btn {
            background: none;
            background-color: #1c1e24;
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
            width: 30px;
            height: 40px;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            position: absolute;
            left: 220px;
            top: 17px;
            transform: translateX(-20%);
            transition: left 0.3s ease; 
            z-index: 1000;
        }

        /* For filtering */
        .sidebar.hidden + .toggle-btn {
            left: 10px; 
        }
    </style>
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
            <li><a href="<?= ROOT ?>/Manager/join_request" class="active">Join requests</a></li>
            <li><a href="<?= ROOT ?>/Manager/meeting_request">Meetings</a></li>
            <li><a href="<?= ROOT ?>/Manager/consultation_request">Consultations</a></li>
            <li><a href="<?= ROOT ?>/Manager/orders">Orders</a></li>
            <li><a href="<?=ROOT?>/Manager/Reports">Reports</a></li>
        </ul>
        <div class="sidebar-foot">
            <a href="<?= ROOT ?>/Manager/managerprofile" class="profile-link">
                <img src="<?= ROOT ?>/assets/images/profile_img.png" alt="profile" class="profile">
                <h3><?=htmlspecialchars($username) ?></h3>
            </a>
            <form action="<?= ROOT ?>/Logout" method="POST">
                <button type="submit" style="background: none; border: none; padding: 0;">
                    <img src="<?= ROOT ?>/assets/images/logout.png" alt="logout" class="logout">
                </button>
            </form>
        </div>
    </div>
    <button class="toggle-btn" id="toggle-btn">&#x25C0;</button>

    <div class="main-content animate__animated animate__fadeIn" id="main-content">
        <h2 data-aos="fade-right" data-aos-duration="800">Join Requests</h2>
        
        <div class="tab-container" data-aos="fade-up" data-aos-duration="800">
            <button class="tab active" data-filter="all">
                All Requests <span class="tab-count" id="all-count">0</span>
            </button>
            <button class="tab" data-filter="needs-approval">
                Needs Approval <span class="tab-count" id="needs-approval-count">0</span>
            </button>
            <button class="tab" data-filter="approved">
                Approved <span class="tab-count" id="approved-count">0</span>
            </button>
        </div>
        
        <div id="loading" class="loader">
            <div class="loader-circle"></div>
            <div class="loader-circle"></div>
            <div class="loader-circle"></div>
        </div>
        
        <div id="empty-state" class="empty-state" style="display: none;">
            <div class="empty-state-icon">📭</div>
            <h3>No Join Requests</h3>
            <p>There are currently no join requests matching your filter.</p>
        </div>
        
        <div class="cards-container" id="requests-container" style="display: none;">
            <!-- Cards will be added here dynamically -->
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        // Initialize AOS animation library
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        document.addEventListener("DOMContentLoaded", () => {
            // Show loading animation
            document.getElementById('loading').style.display = 'flex';
            
            // Load users with a slight delay to show the animation
            setTimeout(() => {
                loadUsers();
            }, 1000);
            
            // Setup tab filtering
            setupTabs();
        });
        
        function setupTabs() {
            const tabs = document.querySelectorAll('.tab');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    // Remove active class from all tabs
                    tabs.forEach(t => t.classList.remove('active'));
                    
                    // Add active class to clicked tab
                    tab.classList.add('active');
                    
                    // Get filter value
                    const filter = tab.getAttribute('data-filter');
                    
                    // Filter cards
                    filterCards(filter);
                });
            });
        }
        
        function filterCards(filter) {
            const cards = document.querySelectorAll('.request-card');
            let visibleCards = 0;
            
            cards.forEach(card => {
                if (filter === 'all') {
                    card.classList.remove('hidden');
                    visibleCards++;
                } else if (card.classList.contains(filter)) {
                    card.classList.remove('hidden');
                    visibleCards++;
                } else {
                    card.classList.add('hidden');
                }
            });
            
            // Show empty state if no cards are visible
            if (visibleCards === 0 && cards.length > 0) {
                document.getElementById('empty-state').style.display = 'block';
                document.getElementById('empty-state').querySelector('p').textContent = 
                    `There are currently no join requests matching your "${filter}" filter.`;
            } else {
                document.getElementById('empty-state').style.display = 'none';
            }
        }
        
        function updateCounts(users) {
            // Count users in each category
            let needsApproval = 0;
            let approved = 0;
            
            users.forEach(user => {
                if (user.Approval == 0) {
                    needsApproval++;
                } else if (user.Approval == 1) {
                    approved++;
                }
            });
            
            // Update count displays
            document.getElementById('all-count').textContent = users.length;
            document.getElementById('needs-approval-count').textContent = needsApproval;
            document.getElementById('approved-count').textContent = approved;
        }

        function loadUsers() {
            fetch("<?= ROOT ?>/Manager/fetch_users")
                .then(response => response.json())
                .then(users => {
                    // Hide loading animation
                    document.getElementById('loading').style.display = 'none';
                    
                    const cardsContainer = document.getElementById("requests-container");
                    cardsContainer.innerHTML = "";
                    
                    // Update tab counts
                    updateCounts(users);
                    
                    if (users.length === 0) {
                        // Show empty state if no users
                        document.getElementById('empty-state').style.display = 'block';
                        document.getElementById('requests-container').style.display = 'none';
                    } else {
                        // Show cards container and hide empty state
                        document.getElementById('empty-state').style.display = 'none';
                        document.getElementById('requests-container').style.display = 'grid';
                        
                        // Add users with staggered animation delay
                        users.forEach((user, index) => {
                            setTimeout(() => {
                                const card = document.createElement("div");
                                
                                // Set appropriate class for filtering
                                let statusClass = user.Approval == 0 ? 'needs-approval' : 'approved';
                                
                                card.className = `request-card ${statusClass} animate__animated animate__fadeInUp`;
                                card.style.animationDelay = `${index * 0.1}s`;
                                
                                // Get initials for avatar
                                const initials = (user.FirstName[0] + user.LastName[0]).toUpperCase();
                                
                                card.innerHTML = `
                                    <div class="card-header">
                                        <div class="user-avatar">${initials}</div>
                                        <div class="user-info">
                                            <h3 class="user-name">${user.FirstName} ${user.LastName}</h3>
                                            <p class="user-profession">${user.Profession}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="card-detail">
                                        <span class="detail-label">Email:</span>
                                        <span class="detail-value">${user.Email}</span>
                                    </div>
                                    
                                    <div class="card-actions">
                                        <a href="${user.Document}" target="_blank" class="view-btn">View Document</a>
                                        
                                        ${user.Approval == 1 
                                            ? "<span class='approved-text animate__animated animate__fadeIn'><span class='checkmark-icon'></span>Approved</span>" 
                                            : `<form action="<?= ROOT ?>/Manager/approve/${user.Email}" method="POST">
                                                <button type="submit" class="approve-btn">Approve</button>
                                              </form>`}
                                    </div>
                                `;

                                cardsContainer.appendChild(card);
                            }, index * 100);
                        });

                        // Add event listeners for buttons
                        setTimeout(() => {
                            document.querySelectorAll(".approve-btn").forEach(button => {
                                button.addEventListener("click", function(e) {
                                    // Add click animation
                                    this.classList.add('animate__animated', 'animate__pulse');
                                    
                                    // Show loading state
                                    const originalText = this.textContent;
                                    this.innerHTML = '<span class="loading-dots">Processing...</span>';
                                    
                                    // We're not preventing default here to allow the form to submit
                                });
                            });
                            
                            // Add hover effects to cards
                            document.querySelectorAll(".request-card").forEach(card => {
                                card.addEventListener("mouseenter", function() {
                                    this.style.transform = "translateY(-5px)";
                                    this.style.boxShadow = "0 15px 30px rgba(0, 0, 0, 0.3)";
                                });
                                
                                card.addEventListener("mouseleave", function() {
                                    this.style.transform = "";
                                    this.style.boxShadow = "";
                                });
                            });
                        }, users.length * 100 + 100);
                    }
                })
                .catch(error => {
                    console.error("Error fetching data:", error);
                    document.getElementById('loading').style.display = 'none';
                    
                    // Show error state
                    const mainContent = document.querySelector('.main-content');
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'empty-state animate__animated animate__fadeIn';
                    errorDiv.innerHTML = `
                        <div class="empty-state-icon">⚠️</div>
                        <h3>Error Loading Data</h3>
                        <p>There was a problem loading the join requests. Please try again later.</p>
                        <button onclick="loadUsers()" class="approve-btn">Try Again</button>
                    `;
                    mainContent.appendChild(errorDiv);
                });
        }
    </script>

    <script src="<?= ROOT ?>/assets/js/script.js"></script>
    <script src="<?= ROOT ?>/assets/js/Manager/manager_script.js"></script>
</body>

</html>