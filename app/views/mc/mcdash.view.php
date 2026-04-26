<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MC Dashboard</title>
    <style>
        :root {
            --primary: #8b5cf6;
            --primary-light: #a78bfa;
            --primary-dark: #7c3aed;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --bg: #0f172a;
            --card-bg: #1e293b;
            --card-hover: #334155;
            --text: #f8fafc;
            --text-secondary: #94a3b8;
            --border: #334155;
            --sidebar-width: 280px;
            --sidebar-width-small: 80px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --gradient: linear-gradient(to right, var(--primary), var(--primary-light));
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.5;
        }

        h1, h2, h3, h4 {
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 2rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        h2 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary-light);
        }

        svg {
            width: 20px;
            height: 20px;
        }

        /* Sidebar Styles (unchanged from original) */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--card-bg);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: var(--transition);
            box-shadow: var(--shadow);
            border-right: 1px solid var(--border);
        }

        .sidebar.hidden {
            transform: translateX(-100%);
        }

        .sidebar .header {
            padding: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            border-bottom: 1px solid var(--border);
        }

        .sidebar .header img {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
        }

        .sidebar .header .name {
            font-size: 1.5rem;
            font-weight: 700;
            background: var(--gradient);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .navbar {
            list-style: none;
            width: 100%;
            padding: 1.5rem 0;
        }

        .navbar li {
            margin-bottom: 0.5rem;
        }

        .navbar a {
            text-decoration: none;
            color: var(--text);
            display: flex;
            align-items: center;
            width: 100%;
            padding: 0.75rem 2rem;
            transition: var(--transition);
            border-left: 3px solid transparent;
        }

        .navbar a:hover,
        .navbar a.active {
            color: var(--primary-light);
            background: rgba(139, 92, 246, 0.08);
            border-left: 3px solid var(--primary);
        }

        .navbar a span {
            margin-left: 10px;
        }

        .sidebar-foot {
            width: 100%;
            padding: 1.5rem 2rem;
            border-top: 1px solid var(--border);
            margin-top: auto;
        }

        .profile-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            color: var(--text);
            padding: 0.75rem 0;
            margin-bottom: 1rem;
        }

        .profile-link img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
            padding: 0.75rem 1rem;
            background: rgba(139, 92, 246, 0.1);
            color: var(--text);
            border: 1px solid var(--primary-dark);
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
        }

        .logout-btn:hover {
            background: rgba(139, 92, 246, 0.2);
        }

        .container {
            margin-left: var(--sidebar-width);
            transition: var(--transition);
            padding: 2rem;
        }

        .container.full {
            margin-left: 0;
        }

        .toggle-btn {
            position: fixed;
            top: 20px;
            left: calc(var(--sidebar-width) + 20px);
            z-index: 1100;
            background: var(--card-bg);
            color: var(--primary);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px;
            cursor: pointer;
            box-shadow: var(--shadow);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
        }

        .toggle-btn.hidden {
            left: 20px;
        }

        .toggle-btn:hover {
            background: var(--card-hover);
        }

        /* Dashboard Grid Layout */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        /* Widgets */
        .widget {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            transition: var(--transition);
            height: 100%;
        }

        .widget:hover {
            transform: translateY(-5px);
            background: var(--card-hover);
        }

        .widget::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient);
        }

        .widget-sm { grid-column: span 3; }
        .widget-md { grid-column: span 6; }
        .widget-lg { grid-column: span 9; }
        .widget-xl { grid-column: span 12; }

        /* Stats Cards */
        .stats-card {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(139, 92, 246, 0.2);
        }

        .stats-icon svg {
            width: 30px;
            height: 30px;
            color: var(--primary-light);
        }

        .stats-info h3 {
            font-size: 2rem;
            color: var(--text);
            margin-bottom: 0.25rem;
        }

        .stats-info p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { transform: translateX(-20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .animate-fade {
            animation: fadeIn 0.5s ease-out forwards;
            animation-delay: calc(var(--delay) * 0.2s);
            opacity: 0;
        }

        .animate-slide {
            animation: slideIn 0.5s ease-out forwards;
            animation-delay: calc(var(--delay) * 0.1s);
            opacity: 0;
        }

        /* Today's Consultations */
        .consultation-card {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            background: rgba(139, 92, 246, 0.08);
            border: 1px solid var(--border);
            transition: var(--transition);
        }

        .consultation-card:hover {
            background: rgba(139, 92, 246, 0.15);
        }

        .consultation-time {
            width: 80px;
            text-align: center;
            font-weight: 600;
            color: var(--primary-light);
        }

        .consultation-info {
            flex: 1;
            padding: 0 1rem;
        }

        .consultation-info h4 {
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .consultation-status {
            width: 120px;
            text-align: center;
        }

        .status-badge {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.2);
            color: var(--warning);
        }

        .status-completed {
            background: rgba(16, 185, 129, 0.2);
            color: var(--success);
        }

        .consultation-action {
            width: 80px;
            text-align: center;
        }

        .join-btn {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .join-btn:hover {
            background: var(--primary-dark);
        }

        /* Calendar Widget */
        .calendar-widget {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .calendar-nav {
            display: flex;
            gap: 0.5rem;
        }

        .calendar-nav button {
            background: rgba(139, 92, 246, 0.1);
            border: none;
            border-radius: 8px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--primary-light);
            transition: var(--transition);
        }

        .calendar-nav button:hover {
            background: rgba(139, 92, 246, 0.2);
        }

        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 0.5rem;
            flex: 1;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            border-radius: 8px;
            cursor: pointer;
            position: relative;
            transition: var(--transition);
        }

        .calendar-day:hover {
            background: rgba(139, 92, 246, 0.08);
        }

        .calendar-day.active {
            background: rgba(139, 92, 246, 0.15);
            color: var(--primary-light);
            font-weight: 600;
        }

        .calendar-day .event-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--primary);
            margin-top: 4px;
        }

        /* Charts & Graphs */
        .chart-container {
            width: 100%;
            height: 250px;
            position: relative;
        }

        /* Patient List */
        .patient-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            max-height: 400px;
            overflow-y: auto;
            padding-right: 0.5rem;
        }

        .patient-list::-webkit-scrollbar {
            width: 6px;
        }

        .patient-list::-webkit-scrollbar-track {
            background: var(--card-bg);
        }

        .patient-list::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 10px;
        }

        .patient-card {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-radius: 8px;
            background: rgba(139, 92, 246, 0.08);
            border: 1px solid var(--border);
            transition: var(--transition);
        }

        .patient-card:hover {
            background: rgba(139, 92, 246, 0.15);
        }

        .patient-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--card-hover);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-light);
            font-weight: 600;
            font-size: 1.25rem;
            margin-right: 1rem;
        }

        .patient-info {
            flex: 1;
        }

        .patient-actions {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            background: rgba(139, 92, 246, 0.1);
            border: none;
            border-radius: 8px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--primary-light);
            transition: var(--transition);
        }

        .action-btn:hover {
            background: rgba(139, 92, 246, 0.2);
        }

        /* Responsive Design */
        @media (max-width: 1400px) {
            .widget-sm { grid-column: span 4; }
            .widget-md { grid-column: span 6; }
            .widget-lg { grid-column: span 12; }
        }

        @media (max-width: 1200px) {
            .widget-sm { grid-column: span 6; }
            .widget-md { grid-column: span 6; }
        }

        @media (max-width: 1024px) {
            :root { --sidebar-width: var(--sidebar-width-small); }
            .sidebar .header .name, .navbar a span, .sidebar-foot h3, .logout-btn span { display: none; }
            .sidebar .header, .navbar a, .sidebar-foot { justify-content: center; padding: 1.5rem 0; }
            .sidebar-foot { display: flex; flex-direction: column; align-items: center; }
            .profile-link { justify-content: center; padding: 0.5rem 0; }
            .toggle-btn { left: calc(var(--sidebar-width-small) + 20px); }
        }

        @media (max-width: 768px) {
            .container { margin-left: 0; padding: 1.5rem; }
            h1 { font-size: 1.75rem; text-align: center; margin-top: 2rem; }
            .widget-sm, .widget-md, .widget-lg, .widget-xl { grid-column: span 12; }
            .dashboard-grid { gap: 1rem; }
        }

        @media (max-width: 480px) {
            h1 { font-size: 1.5rem; margin-bottom: 1rem; }
            .widget { padding: 1rem; }
            .toggle-btn { top: 10px; left: 10px; }
            .consultation-card { flex-direction: column; align-items: flex-start; gap: 0.5rem; }
            .consultation-time, .consultation-status, .consultation-action { width: 100%; text-align: left; }
        }
    </style>
</head>
<body>
    <!-- SVG Icons (unchanged from original) -->
    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <!-- Existing icons retained -->
        <symbol id="icon-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </symbol>
        <symbol id="icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </symbol>
        <symbol id="icon-dashboard" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7"></rect>
            <rect x="14" y="3" width="7" height="7"></rect>
            <rect x="14" y="14" width="7" height="7"></rect>
            <rect x="3" y="14" width="7" height="7"></rect>
        </symbol>
        <symbol id="icon-calendar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
        </symbol>
        <symbol id="icon-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
        </symbol>
        <symbol id="icon-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
        </symbol>
        <symbol id="icon-user" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
        </symbol>
        <symbol id="icon-logout" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <polyline points="16 17 21 12 16 7"></polyline>
            <line x1="21" y1="12" x2="9" y2="12"></line>
        </symbol>
        <symbol id="icon-users" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
        </symbol>
        <symbol id="icon-time" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
        </symbol>
        <symbol id="icon-medical" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
        </symbol>
        <symbol id="icon-history" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
        </symbol>
        <symbol id="icon-prescription" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
            <polyline points="10 9 9 9 8 9"></polyline>
        </symbol>
        <symbol id="icon-arrow-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </symbol>
        <symbol id="icon-arrow-right" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
        </symbol>
    </svg>

    <button class="toggle-btn" id="sidebarToggle" aria-label="Toggle sidebar">
        <svg><use href="#icon-menu"></use></svg>
    </button>
    
    <!-- Sidebar (unchanged from original) -->
    <div class="sidebar" id="sidebar">
        <div class="header">
            <img src="<?=ROOT?>/assets/images/logo.png" alt="Flexwell logo">
            <h1 class="name">Flexwell</h1>
        </div>
        
        <ul class="navbar">
            <?php 
            $currentPath = rtrim($_SERVER['REQUEST_URI'], '/');
            $navItems = [
                ['href' => ROOT . '/MedicalConsultant/', 'text' => 'Dashboard', 'icon' => 'dashboard', 'active' => strpos($currentPath, '/MedicalConsultant/') !== false && !strpos($currentPath, '/MedicalConsultant/allConsultations') && !strpos($currentPath, '/MedicalConsultant/completedAppointment') && !strpos($currentPath, '/MedicalConsultant/availability') && !strpos($currentPath, '/MedicalConsultant/profile')],
                ['href' => ROOT . '/MedicalConsultant/allConsultations', 'text' => 'Upcoming Appointments', 'icon' => 'calendar', 'active' => strpos($currentPath, '/MedicalConsultant/allConsultations') !== false],
                ['href' => ROOT . '/MedicalConsultant/completedAppointment', 'text' => 'Completed Appointments', 'icon' => 'check', 'active' => strpos($currentPath, '/MedicalConsultant/completedAppointment') !== false],
                ['href' => ROOT . '/MedicalConsultant/availability', 'text' => 'Availability', 'icon' => 'clock', 'active' => strpos($currentPath, '/MedicalConsultant/availability') !== false],
                ['href' => ROOT . '/MedicalConsultant/profile', 'text' => 'Profile', 'icon' => 'user', 'active' => strpos($currentPath, '/MedicalConsultant/profile') !== false]
            ];
            foreach ($navItems as $item): 
            ?>
                <li>
                    <a href="<?= $item['href'] ?>" class="<?= $item['active'] ? 'active' : '' ?>">
                        <svg><use href="#icon-<?= $item['icon'] ?>"></use></svg>
                        <span><?= $item['text'] ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        
        <div class="sidebar-foot">
            <a href="<?=ROOT?>/MedicalConsultant/profile" class="profile-link">
                <img src="<?=ROOT?>/assets/images/profile_img.png" alt="Profile">
                <h3>Medical Consultant</h3>
            </a>
            <form action="<?=ROOT?>/Logout" method="POST">
                <button type="submit" class="logout-btn">
                    <svg><use href="#icon-logout"></use></svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
    
    <div class="container" id="mainContainer">
        <h1 style="margin-left: 1.8rem;">Medical Consultant Dashboard</h1>
        
        <!-- Stats Row -->
        <div class="dashboard-grid">
            <div class="widget widget-sm animate-fade" style="--delay: 1">
                <div class="stats-card">
                    <div class="stats-icon">
                        <svg><use href="#icon-check"></use></svg>
                    </div>
                    <div class="stats-info">
                        <h3><?php echo $data['today_completed'] ?? 0; ?></h3>
                        <p>Today Completed</p>
                    </div>
                </div>
            </div>
            <div class="widget widget-sm animate-fade" style="--delay: 2">
                <div class="stats-card">
                    <div class="stats-icon">
                        <svg><use href="#icon-clock"></use></svg>
                    </div>
                    <div class="stats-info">
                        <h3><?php echo $data['today_pending'] ?? 0; ?></h3>
                        <p>Today Pending</p>
                    </div>
                </div>
            </div>
            <div class="widget widget-sm animate-fade" style="--delay: 3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <svg><use href="#icon-medical"></use></svg>
                    </div>
                    <div class="stats-info">
                        <h3><?php echo $data['total_meetings'] ?? 0; ?></h3>
                        <p>Total Meetings</p>
                    </div>
                </div>
            </div>
            <div class="widget widget-sm animate-fade" style="--delay: 4">
                <div class="stats-card">
                    <div class="stats-icon">
                        <svg><use href="#icon-users"></use></svg>
                    </div>
                    <div class="stats-info">
                        <h3><?php echo $data['unique_clients'] ?? 0; ?></h3>
                        <p>Total Patients</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="dashboard-grid">
            <!-- Today's Consultations -->
            <div class="widget widget-md animate-fade" style="--delay: 5">
                <h2>Today's Consultations</h2>
                <div id="todayConsultations">
                    <?php if (empty($data['today_consultations'])): ?>
                        <p>No consultations today.</p>
                    <?php else: ?>
                        <?php foreach ($data['today_consultations'] as $index => $consultation): ?>
                            <div class="consultation-card animate-slide" style="--delay: <?php echo $index + 1; ?>">
                                <div class="consultation-time"><?php echo htmlspecialchars($consultation->time); ?></div>
                                <div class="consultation-info">
                                    <h4><?php echo htmlspecialchars($consultation->client_name); ?></h4>
                                    <p>Video Consultation</p>
                                </div>
                                <div class="consultation-status">
                                    <span class="status-badge status-<?php echo $consultation->status; ?>">
                                        <?php echo ucfirst($consultation->status); ?>
                                    </span>
                                </div>
                                <div class="consultation-action">
                                    <?php if ($consultation->status == 'pending'): ?>
                                        <button class="join-btn" onclick="joinMeeting('<?php echo $consultation->meeting_id; ?>')">Join</button>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Mini Calendar -->
            <div class="widget widget-md animate-fade" style="--delay: 6">
                <div class="calendar-widget">
                    <div class="calendar-header">
                        <h2 id="currentMonth"></h2>
                        <div class="calendar-nav">
                            <button id="prevMonth"><svg><use href="#icon-arrow-left"></use></svg></button>
                            <button id="nextMonth"><svg><use href="#icon-arrow-right"></use></svg></button>
                        </div>
                    </div>
                    <div class="calendar-weekdays">
                        <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                    </div>
                    <div class="calendar-days" id="calendarDays"></div>
                </div>
            </div>
            
            <!-- Consultation Analytics -->
            <div class="widget widget-md animate-fade" style="--delay: 7">
                <h2>Weekly Consultations</h2>
                <div class="chart-container">
                    <canvas id="consultationChart"></canvas>
                </div>
            </div>
            
            <!-- Availability Slots -->
            <div class="widget widget-md animate-fade" style="--delay: 8">
                <h2>Availability Next 7 Days</h2>
                <div class="chart-container">
                    <canvas id="availabilityChart"></canvas>
                </div>
            </div>
            
            <!-- Recent Patients -->
            <div class="widget widget-md animate-fade" style="--delay: 9">
                <h2>Recent Patients</h2>
                <div class="patient-list">
                    <?php if (empty($data['recent_patients'])): ?>
                        <p>No recent patients.</p>
                    <?php else: ?>
                        <?php foreach ($data['recent_patients'] as $index => $patient): ?>
                            <div class="patient-card animate-slide" style="--delay: <?php echo $index + 1; ?>">
                                <div class="patient-avatar"><?php echo htmlspecialchars(substr($patient->client_name, 0, 2)); ?></div>
                                <div class="patient-info">
                                    <h4><?php echo htmlspecialchars($patient->client_name); ?></h4>
                                    <p><?php echo htmlspecialchars(date('M d, Y', strtotime($patient->Date))); ?></p>
                                </div>
                                <div class="patient-actions">
                                    <button class="action-btn" title="View History"><svg><use href="#icon-history"></use></svg></button>
                                    <button class="action-btn" title="View Prescription"><svg><use href="#icon-prescription"></use></svg></button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Sidebar Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const container = document.getElementById('mainContainer');
            const toggleBtn = document.getElementById('sidebarToggle');
            
            function toggleSidebar() {
                sidebar.classList.toggle('hidden');
                container.classList.toggle('full');
                toggleBtn.classList.toggle('hidden');
                toggleBtn.innerHTML = sidebar.classList.contains('hidden') ? 
                    '<svg><use href="#icon-menu"></use></svg>' : 
                    '<svg><use href="#icon-close"></use></svg>';
            }
            
            toggleBtn.addEventListener('click', toggleSidebar);
            if (window.innerWidth <= 768) toggleSidebar();
            window.addEventListener('resize', function() {
                if (window.innerWidth <= 768 && !sidebar.classList.contains('hidden')) toggleSidebar();
            });

            // Join Meeting Function (placeholder)
            window.joinMeeting = function(meetingId) {
                alert('Joining meeting: ' + meetingId);
                // Implement actual meeting join logic here
            };

            // Calendar Functionality
            const calendarDays = document.getElementById('calendarDays');
            const currentMonthElement = document.getElementById('currentMonth');
            const prevMonthButton = document.getElementById('prevMonth');
            const nextMonthButton = document.getElementById('nextMonth');
            let currentDate = new Date();
            let currentMonth = currentDate.getMonth();
            let currentYear = currentDate.getFullYear();
            
            const consultationDates = <?php echo json_encode($data['consultation_dates'] ?? []); ?>.map(date => new Date(date));
            
            function updateCalendar() {
                const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                currentMonthElement.textContent = `${monthNames[currentMonth]} ${currentYear}`;
                calendarDays.innerHTML = '';
                
                const firstDay = new Date(currentYear, currentMonth, 1);
                const lastDay = new Date(currentYear, currentMonth + 1, 0);
                const daysInMonth = lastDay.getDate();
                const startingDay = firstDay.getDay();
                
                for (let i = 0; i < startingDay; i++) {
                    const emptyDay = document.createElement('div');
                    emptyDay.className = 'calendar-day';
                    calendarDays.appendChild(emptyDay);
                }
                
                for (let day = 1; day <= daysInMonth; day++) {
                    const dayElement = document.createElement('div');
                    dayElement.className = 'calendar-day';
                    if (currentMonth === new Date().getMonth() && currentYear === new Date().getFullYear() && day === new Date().getDate()) {
                        dayElement.classList.add('active');
                    }
                    dayElement.innerHTML = `<div class="day-number">${day}</div>`;
                    
                    const hasConsultation = consultationDates.some(date => 
                        date.getDate() === day && date.getMonth() === currentMonth && date.getFullYear() === currentYear
                    );
                    if (hasConsultation) {
                        const eventDot = document.createElement('div');
                        eventDot.className = 'event-dot';
                        dayElement.appendChild(eventDot);
                    }
                    
                    calendarDays.appendChild(dayElement);
                }
            }
            
            prevMonthButton.addEventListener('click', () => {
                currentMonth--;
                if (currentMonth < 0) { currentMonth = 11; currentYear--; }
                updateCalendar();
            });
            
            nextMonthButton.addEventListener('click', () => {
                currentMonth++;
                if (currentMonth > 11) { currentMonth = 0; currentYear++; }
                updateCalendar();
            });
            
            updateCalendar();

            // Charts
            const weeklyConsultations = <?php echo json_encode($data['weekly_consultations'] ?? []); ?>;
            const availabilityPerDay = <?php echo json_encode($data['availability_per_day'] ?? []); ?>;
            
            const consultationCtx = document.getElementById('consultationChart').getContext('2d');
            new Chart(consultationCtx, {
                type: 'bar',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Weekly Consultations',
                        data: weeklyConsultations,
                        backgroundColor: '#a78bfa',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.1)' }, ticks: { color: '#94a3b8' } },
                        x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
                    },
                    animation: { duration: 2000, easing: 'easeOutQuart' }
                }
            });

            const availabilityCtx = document.getElementById('availabilityChart').getContext('2d');
            new Chart(availabilityCtx, {
                type: 'bar',
                data: {
                    labels: ['Today', 'Tomorrow', '+2d', '+3d', '+4d', '+5d', '+6d'],
                    datasets: [{
                        label: 'Available Slots',
                        data: availabilityPerDay,
                        backgroundColor: '#a78bfa',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.1)' }, ticks: { color: '#94a3b8' } },
                        x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
                    },
                    animation: { duration: 2000, easing: 'easeOutQuart' }
                }
            });
        });
    </script>
</body>
</html>