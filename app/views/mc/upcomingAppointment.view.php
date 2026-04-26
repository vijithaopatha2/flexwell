<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Meetings</title>
    <style>
        :root {
            --primary: #8b5cf6;
            --primary-light: #a78bfa;
            --primary-dark: #7c3aed;
            --bg: #0f172a;
            --card-bg: #1e293b;
            --card-hover: #2d3748;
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

        h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.025em;
        }

        svg {
            width: 20px;
            height: 20px;
        }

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

        .meetings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            padding: 1rem 0;
        }

        .meeting-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid var(--border);
        }

        .meeting-card:hover {
            transform: translateY(-5px);
            background: var(--card-hover);
            box-shadow: 0 10px 25px -5px rgba(124, 58, 237, 0.3);
        }

        .meeting-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient);
        }

        .client-name {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .meeting-info {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
            color: var(--text-secondary);
        }

        .meeting-info svg {
            margin-right: 0.5rem;
        }

        .meeting-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
        }

        .status {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status.upcoming { 
            background: rgba(124, 58, 237, 0.2); 
            color: var(--primary-light);
            border: 1px solid var(--primary-dark);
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
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .join-btn:hover {
            background: var(--primary-dark);
            color: white;
        }

        .cancel-btn {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--text-secondary);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
            text-align: center;
            margin-right: 0.5rem;
        }

        .cancel-btn:hover {
            background: rgba(255, 59, 48, 0.1);
            color: #ff3b30;
            border-color: #ff3b30;
        }

        .meeting-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .empty-state {
            text-align: center;
            grid-column: 1/-1;
            padding: 3rem;
            background: var(--card-bg);
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            margin-bottom: 1.5rem;
            color: var(--text-secondary);
        }

        .empty-state h3 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text-secondary);
        }

        @media (max-width: 1024px) {
            :root {
                --sidebar-width: var(--sidebar-width-small);
            }

            .sidebar .header .name,
            .navbar a span,
            .sidebar-foot h3,
            .logout-btn span {
                display: none;
            }

            .sidebar .header,
            .sidebar .navbar a,
            .sidebar-foot {
                justify-content: center;
                padding: 1.5rem 0;
            }

            .sidebar-foot {
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .profile-link {
                justify-content: center;
                padding: 0.5rem 0;
            }

            .toggle-btn {
                left: calc(var(--sidebar-width-small) + 20px);
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 1.5rem;
            }
            
            h1 {
                font-size: 1.75rem;
                text-align: center;
            }
        }

        @media (max-width: 640px) {
            .meetings-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Mobile responsiveness enhancements */
        @media (max-width: 768px) {
            .container {
                margin-left: 0;
                padding: 1rem;
            }
            .meeting-card {
                padding: 1rem;
            }
            .meeting-info {
                flex-direction: column;
                align-items: flex-start;
            }
            .meeting-info svg {
                margin-bottom: 0.25rem;
            }
            .meeting-actions {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            .join-btn {
                width: 100%;
                padding: 0.75rem;
            }
            .client-name {
                font-size: 1.1rem;
            }
        }
        @media (max-width: 480px) {
            .meetings-grid {
                gap: 1rem;
            }
            h1 {
                font-size: 1.5rem;
                margin-bottom: 1rem;
            }
            .toggle-btn {
                top: 10px;
                left: 10px;
            }
        }
    </style>
</head>
<body>
    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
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
        <symbol id="icon-message" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
        </symbol>
        <symbol id="icon-alert" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </symbol>
    </svg>

    <button class="toggle-btn" id="sidebarToggle" aria-label="Toggle sidebar">
        <svg><use href="#icon-menu"></use></svg>
    </button>
    
    <div class="sidebar" id="sidebar">
        <div class="header">
            <img src="<?=ROOT?>/assets/images/logo.png" alt="Flexwell logo">
            <h1 class="name">Flexwell</h1>
        </div>
        
        <ul class="navbar">
            <?php 
            $currentPath = rtrim($_SERVER['REQUEST_URI'], '/');
            
            $navItems = [
                ['href' => ROOT . '/MedicalConsultant/', 
                'text' => 'Dashboard',
                'icon' => 'dashboard',
                'active' => strpos($currentPath, '/MedicalConsultant/') !== false && 
                          !strpos($currentPath, '/MedicalConsultant/allConsultations') && 
                          !strpos($currentPath, '/MedicalConsultant/completedAppointment') && 
                          !strpos($currentPath, '/MedicalConsultant/availability') && 
                          !strpos($currentPath, '/MedicalConsultant/profile')],
                ['href' => ROOT . '/MedicalConsultant/allConsultations', 
                'text' => 'Upcoming Appointments',
                'icon' => 'calendar',
                'active' => strpos($currentPath, '/MedicalConsultant/allConsultations') !== false],
                ['href' => ROOT . '/MedicalConsultant/completedAppointment', 
                'text' => 'Completed Appointments',
                'icon' => 'check',
                'active' => strpos($currentPath, '/MedicalConsultant/completedAppointment') !== false],
                ['href' => ROOT . '/MedicalConsultant/availability', 
                'text' => 'Availability',
                'icon' => 'clock',
                'active' => strpos($currentPath, '/MedicalConsultant/availability') !== false],
                ['href' => ROOT . '/MedicalConsultant/profile', 
                'text' => 'Profile',
                'icon' => 'user',
                'active' => strpos($currentPath, '/MedicalConsultant/profile') !== false]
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
        <h1 style="margin-left:5%;">Client Meetings</h1>
        
        <?php if (isset($data['message'])): ?>
        <div class="alert alert-success" style="background: rgba(22, 163, 74, 0.2); color: #16a34a; border: 1px solid #16a34a; padding: 1rem; border-radius: 8px; margin: 0 5% 1rem 5%;">
            <?= htmlspecialchars($data['message']) ?>
        </div>
        <?php endif; ?>
        
        <?php if (isset($data['error'])): ?>
        <div class="alert alert-error" style="background: rgba(220, 38, 38, 0.2); color: #dc2626; border: 1px solid #dc2626; padding: 1rem; border-radius: 8px; margin: 0 5% 1rem 5%;">
            <?= htmlspecialchars($data['error']) ?>
        </div>
        <?php endif; ?>
        
        <div class="meetings-grid">
            <?php
            $emptyState = '
                <div class="empty-state">
                    <svg><use href="#icon-alert"></use></svg>
                    <h3>No meetings found</h3>
                    <p>You don\'t have any upcoming meetings scheduled at the moment.</p>
                </div>
            ';

            $hasMeetings = false;
            
            if (!empty($data['meeting']) && is_array($data['meeting'])) {
                foreach ($data['meeting'] as $m) {
                    if ($m->Role == 'Medical Practitioner' && $m->Approval == 1) {
                        $hasMeetings = true;
                        echo '
                            <div class="meeting-card" tabindex="0">
                                <div class="client-name">' . htmlspecialchars($m->UserName ?? 'Unknown Client') . '</div>
                                <div class="meeting-info">
                                    <svg><use href="#icon-calendar"></use></svg>
                                    ' . htmlspecialchars($m->Date ?? '') . '
                                </div>
                                <div class="meeting-info">
                                    <svg><use href="#icon-clock"></use></svg>
                                    ' . htmlspecialchars($m->Time ?? '') . '
                                </div>
                                <div class="meeting-info">
                                    <svg><use href="#icon-message"></use></svg>
                                    ID: ' . htmlspecialchars($m->MeetingId ?? 'Meeting') . '
                                </div>
                                <div class="meeting-actions">
                                    <span class="status upcoming">Upcoming</span>
                                    <div class="meeting-buttons">
                                        <a href="' . ROOT . '/MedicalConsultant/cancelMeeting/' . htmlspecialchars($m->MeetingId ?? '') . '" class="cancel-btn" onclick="return confirm(\'Are you sure you want to cancel this meeting?\')">Cancel</a>
                                        <a href="' . htmlspecialchars($m->MeetingLink ?? '#') . '" target="_blank" class="join-btn">Join Meeting</a>
                                    </div>
                                </div>
                            </div>
                        ';
                    }
                }
            }
            
            if (!$hasMeetings) {
                echo $emptyState;
            }
            ?>
        </div>
    </div>
    
    <script>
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
            
            if (window.innerWidth <= 768) {
                toggleSidebar();
            }
            
            window.addEventListener('resize', function() {
                if (window.innerWidth <= 768 && !sidebar.classList.contains('hidden')) {
                    toggleSidebar();
                }
            });
        });
    </script>
</body>
</html>
