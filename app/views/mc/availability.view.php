<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MC Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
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
        --success-color: #059669;
        --danger-color: #dc2626;
        --border-radius: 12px;
        --padding-standard: 12px;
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
        color: var(--primary);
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

    .main-content {
        margin-top: 30px;
        margin-left: var(--sidebar-width);
        padding: 2rem;
        transition: var(--transition);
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

    /* Calendar Styles */
    .calendar-container {
        background: var(--card-bg);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        border: 1px solid var(--border);
        padding: 1rem;
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .calendar-nav {
        display: flex;
        gap: 0.75rem;
    }

    .calendar-nav button {
        background: var(--primary);
        color: var(--text);
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 500;
        transition: var(--transition);
    }

    .calendar-nav button:hover {
        background: var(--primary-dark);
    }

    .calendar-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text);
    }

    .calendar-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 4px;
    }

    .calendar-table th,
    .calendar-table td {
        background: var(--bg);
        border-radius: 8px;
        text-align: center;
        padding: 0.5rem;
    }

    .calendar-table th {
        color: var(--text-secondary);
        font-weight: 500;
    }

    .calendar-table td {
        height: 100px;
        vertical-align: top;
        transition: var(--transition);
    }

    .calendar-table td.inactive,
    .calendar-table td.past-date {
        background: var(--bg);
        color: var(--text-secondary);
        opacity: 0.5;
    }

    .calendar-table td.past-date {
        cursor: not-allowed;
    }

    .calendar-table td.today {
        background: var(--primary);
        color: var(--text);
    }

    .calendar-date {
        font-weight: 500;
        margin-bottom: 0.5rem;
        display: block;
        color: var(--text-secondary);
    }

    .calendar-table td:hover:not(.past-date):not(.inactive) {
        background: var(--primary-light);
        cursor: pointer;
    }

    .event {
        font-size: 0.75rem;
        background: var(--primary);
        color: var(--text);
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        margin-bottom: 0.25rem;
        cursor: pointer;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        transition: var(--transition);
    }

    .event.booked {
        background: var(--success-color);
    }

    /* Availability Styles */
    .availability-container {
        background: var(--card-bg);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        border: 1px solid var(--border);
        margin-top: 2rem;
    }

    .availability-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border);
        background: var(--bg);
        border-radius: var(--border-radius) var(--border-radius) 0 0;
        color: var(--text);
        font-weight: 600;
    }

    .availability-list {
        padding: 1.5rem;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1rem;
    }

    .time-slot-card {
        border: 1px solid var(--border);
        border-left: 4px solid var(--primary);
        border-radius: 8px;
        padding: 1rem;
        background: var(--bg);
        position: relative;
        transition: var(--transition);
    }

    .time-slot-card:hover {
        transform: translateX(4px);
    }

    .time-info {
        color: var(--text-secondary);
    }

    .date {
        font-weight: 600;
        color: var(--text);
        font-size: 1.1em;
    }

    .delete-btn {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: transparent;
        border: 1px solid var(--danger-color);
        color: var(--danger-color);
        border-radius: 6px;
        padding: 0.375rem 0.75rem;
        cursor: pointer;
        font-size: 0.75rem;
        transition: var(--transition);
    }

    .delete-btn:hover {
        background: var(--danger-color);
        color: var(--text);
    }

    /* Modal Styles */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        z-index: 1000;
        display: none;
    }

    .modal {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: var(--card-bg);
        padding: 1.5rem;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        z-index: 1001;
        width: 400px;
        border: 1px solid var(--border);
        display: none;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
    }

    .modal-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text);
    }

    .close-modal {
        background: transparent;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: var(--text-secondary);
        transition: var(--transition);
    }

    .close-modal:hover {
        color: var(--text);
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: var(--bg);
        color: var(--text);
        transition: var(--transition);
    }

    .form-control:focus {
        border-color: var(--primary);
        outline: none;
    }

    .error-message {
        color: var(--danger-color);
        background: rgba(220, 38, 38, 0.1);
        border: 1px solid var(--danger-color);
        padding: 0.75rem;
        border-radius: 8px;
        margin-top: 0.75rem;
        display: none;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        padding-top: 1.25rem;
        border-top: 1px solid var(--border);
    }

    .btn {
        padding: 0.625rem 1.25rem;
        border-radius: 8px;
        cursor: pointer;
        border: none;
        font-weight: 500;
        transition: var(--transition);
    }

    .btn-primary {
        background: var(--primary);
        color: var(--text);
    }

    .btn-primary:hover {
        background: var(--primary-dark);
    }

    .btn-secondary {
        background: var(--bg);
        color: var(--text);
        border: 1px solid var(--border);
    }

    .btn-secondary:hover {
        background: var(--card-bg);
    }

    .time-picker-container {
        position: relative;
    }

    .time-picker-dropdown {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 8px;
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        box-shadow: var(--shadow);
    }

    .time-option {
        padding: 0.625rem 1rem;
        cursor: pointer;
        color: var(--text-secondary);
        transition: var(--transition);
    }

    .time-option:hover {
        background: var(--primary);
        color: var(--text);
    }

    .server-error {
        margin-top: 0.9375rem;
        padding: 0.9375rem;
        background: rgba(220, 38, 38, 0.1);
        border: 1px solid var(--danger-color);
        color: var(--danger-color);
        border-radius: 8px;
        display: none;
    }

    /* Media Queries */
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
        .navbar a,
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

        .main-content {
            margin-left: var(--sidebar-width-small);
        }
    }

    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            padding: 1.5rem;
        }

        h1 {
            font-size: 1.75rem;
            text-align: center;
        }
    }

    @media (max-width: 640px) {
        .availability-list {
            grid-template-columns: 1fr;
        }
    }
</style>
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

    <div class="main-content">
            <div class="calendar-container">
                <div id="calendar" class="calendar">
                    <div class="calendar-header">
                        <div class="calendar-nav">
                            <button id="prev-month">Previous</button>
                            <button id="today">Today</button>
                            <button id="next-month">Next</button>
                        </div>
                        <div class="calendar-title" id="calendar-title"></div>
                    </div>
                    <table class="calendar-table" id="calendar-table">
                        <thead>
                            <tr>
                                <th>Sun</th>
                                <th>Mon</th>
                                <th>Tue</th>
                                <th>Wed</th>
                                <th>Thu</th>
                                <th>Fri</th>
                                <th>Sat</th>
                            </tr>
                        </thead>
                        <tbody id="calendar-body"></tbody>
                    </table>
                    <div class="server-error" id="calendar-error"></div>
                </div>
            </div>
            
            <div class="availability-container">
                <div class="availability-header">
                    Your Available Time Slots
                </div>
                <div class="availability-list" id="availability-list">
                    <?php if (empty($availabilities)): ?>
                        <p class="empty-message">You haven't added any available time slots yet.</p>
                    <?php else: ?>
                        <?php foreach ($availabilities as $availability): ?>
                            <div class="time-slot-card" data-id="<?= $availability->id ?>">
                                <div class="time-info">
                                    <span class="date"><?= date('M d, Y', strtotime($availability->date)) ?></span><br>
                                    <?= date('h:i A', strtotime($availability->start_time)) ?> - 
                                    <?= date('h:i A', strtotime($availability->end_time)) ?>
                                </div>
                                <button class="delete-btn" data-id="<?= $availability->id ?>">
                                    Remove
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    
    
    <div class="modal-overlay" id="modal-overlay"></div>
    <div class="modal" id="add-availability-modal">
        <div class="modal-header">
            <h5 class="modal-title">Add Available Time Slot</h5>
            <button type="button" class="close-modal" id="close-modal">×</button>
        </div>
        <div class="modal-body">
            <form id="availability-form">
                <input type="hidden" id="selected-date" name="date">
                
                <div class="form-group">
                    <label for="start-time">Start Time</label>
                    <div class="time-picker-container">
                        <input type="text" class="form-control time-picker" id="start-time" name="start_time" readonly required>
                        <div class="time-picker-dropdown" id="start-time-dropdown"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="end-time">End Time</label>
                    <div class="time-picker-container">
                        <input type="text" class="form-control time-picker" id="end-time" name="end_time" readonly required>
                        <div class="time-picker-dropdown" id="end-time-dropdown"></div>
                    </div>
                </div>
                
                <div class="error-message" id="error-message"></div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" id="cancel-btn">Cancel</button>
            <button type="button" class="btn btn-primary" id="save-availability">Save</button>
        </div>
    </div>

    <script>
        // Global variables
        let currentDate = new Date();
        let selectedDate = null;
        let availabilities = [];
        
        // DOM elements
        const calendarTitle = document.getElementById('calendar-title');
        const calendarBody = document.getElementById('calendar-body');
        const availabilityList = document.getElementById('availability-list');
        const modalOverlay = document.getElementById('modal-overlay');
        const addAvailabilityModal = document.getElementById('add-availability-modal');
        const closeModalBtn = document.getElementById('close-modal');
        const cancelBtn = document.getElementById('cancel-btn');
        const selectedDateInput = document.getElementById('selected-date');
        const startTimeInput = document.getElementById('start-time');
        const endTimeInput = document.getElementById('end-time');
        const startTimeDropdown = document.getElementById('start-time-dropdown');
        const endTimeDropdown = document.getElementById('end-time-dropdown');
        const errorMessage = document.getElementById('error-message');
        const calendarError = document.getElementById('calendar-error');
        
        // Initialization
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('prev-month').addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar();
            });
            
            document.getElementById('next-month').addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar();
            });
            
            document.getElementById('today').addEventListener('click', () => {
                currentDate = new Date();
                renderCalendar();
            });
            
            initializeTimePicker(startTimeInput, startTimeDropdown);
            initializeTimePicker(endTimeInput, endTimeDropdown);
            
            modalOverlay.addEventListener('click', closeModal);
            closeModalBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);
            
            document.getElementById('save-availability').addEventListener('click', saveAvailability);
            
            document.addEventListener('click', (e) => {
                if (e.target.classList.contains('delete-btn')) {
                    if (confirm('Are you sure you want to delete this availability?')) {
                        deleteAvailability(e.target.getAttribute('data-id'));
                    }
                }
            });
            
            renderCalendar();
            loadAvailabilities();
        });
        
        // Refactored renderCalendar function
        function renderCalendar() {
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            calendarTitle.textContent = `${monthNames[currentDate.getMonth()]} ${currentDate.getFullYear()}`;
            
            const firstDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
            const lastDay = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0);
            const totalDays = lastDay.getDate();
            const startingDay = firstDay.getDay();
            calendarBody.innerHTML = '';
            let date = 1;
            
            // Get today's date for comparison
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const currentYear = today.getFullYear();
            const currentMonth = today.getMonth();
            const currentDay = today.getDate();
            
            for (let i = 0; i < 6; i++) {
                const row = document.createElement('tr');
                for (let j = 0; j < 7; j++) {
                    const cell = document.createElement('td');
                    if (i === 0 && j < startingDay) {
                        const prevMonthLastDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 0).getDate();
                        const prevMonthDay = prevMonthLastDay - (startingDay - j - 1);
                        cell.innerHTML = `<span class="calendar-date">${prevMonthDay}</span>`;
                        cell.classList.add('inactive');
                    } else if (date > totalDays) {
                        const nextMonthDay = date - totalDays;
                        cell.innerHTML = `<span class="calendar-date">${nextMonthDay}</span>`;
                        cell.classList.add('inactive');
                        date++;
                    } else {
                        cell.innerHTML = `<span class="calendar-date">${date}</span>`;
                        
                        // Check if this date is today
                        if (date === currentDay && 
                            currentDate.getMonth() === currentMonth && 
                            currentDate.getFullYear() === currentYear) {
                            cell.classList.add('today');
                        }
                        
                        // Check if this date is in the past
                        const cellDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), date);
                        if (cellDate < today) {
                            cell.classList.add('past-date');
                        } else {
                            // Only add click event for current and future dates
                            cell.addEventListener('click', (e) => {
                                const clickedDay = parseInt(e.currentTarget.querySelector('.calendar-date').textContent, 10);
                                const year = currentDate.getFullYear();
                                const month = currentDate.getMonth();
                                const clickedDate = new Date(year, month, clickedDay);
                                
                                selectedDate = clickedDate;
                                const formattedDate = formatDateForDatabase(clickedDate);
                                selectedDateInput.value = formattedDate;
                                modalOverlay.style.display = 'block';
                                addAvailabilityModal.style.display = 'block';
                            });
                        }
                        date++;
                    }
                    row.appendChild(cell);
                }
                calendarBody.appendChild(row);
                if (date > totalDays) break;
            }
        }
        
        // Time picker initialization
        function initializeTimePicker(inputEl, dropdownEl) {
            if (!(dropdownEl == endTimeDropdown)) {
                generateTimeOptions(dropdownEl);
            }
            inputEl.addEventListener('click', () => {
                closeAllTimeDropdowns();
                dropdownEl.style.display = 'block';
            });
            dropdownEl.addEventListener('click', (e) => {
                if (e.target.classList.contains('time-option')) {
                    inputEl.value = e.target.textContent;
                    dropdownEl.style.display = 'none';

                    // If this is the start time picker, update end time
                    if (endTimeInput) {
                        const startTime = e.target.textContent; // e.g., "09:15"
                        const [hours, minutes] = startTime.split(':').map(Number);
                        const totalMinutes = hours * 60 + minutes + 30; // Add 30 minutes
                        const newHours = Math.floor(totalMinutes / 60) % 24; // Handle overflow
                        const newMinutes = totalMinutes % 60;
                        const newTime = `${newHours.toString().padStart(2, '0')}:${newMinutes.toString().padStart(2, '0')}`;
                        endTimeInput.value = newTime;
                    }
                }
            });
            document.addEventListener('click', (e) => {
                if (e.target !== inputEl && !dropdownEl.contains(e.target)) {
                    dropdownEl.style.display = 'none';
                }
            });
        }
        
        function generateTimeOptions(dropdownEl) {
            dropdownEl.innerHTML = '';
            for (let hour = 6; hour <= 22; hour++) {
                for (let minute = 0; minute < 60; minute += 15) {
                    const time = `${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}`;
                    const option = document.createElement('div');
                    option.classList.add('time-option');
                    option.textContent = time;
                    dropdownEl.appendChild(option);
                }
            }
        }
        
        function closeAllTimeDropdowns() {
            document.querySelectorAll('.time-picker-dropdown').forEach(dropdown => {
                dropdown.style.display = 'none';
            });
        }
        
        function closeModal() {
            modalOverlay.style.display = 'none';
            addAvailabilityModal.style.display = 'none';
            errorMessage.style.display = 'none';
            errorMessage.textContent = '';
            document.getElementById('availability-form').reset();
        }
        
        function saveAvailability() {
            const startTime = startTimeInput.value;
            const endTime = endTimeInput.value;
            const submittedDate = selectedDateInput.value;
            
            if (!submittedDate || !startTime || !endTime) {
                errorMessage.textContent = 'Please select a date and both start and end times.';
                errorMessage.style.display = 'block';
                return;
            }
            
            if (startTime >= endTime) {
                errorMessage.textContent = 'End time must be after start time.';
                errorMessage.style.display = 'block';
                return;
            }
            
            const formData = new FormData();
            formData.append('date', submittedDate);
            formData.append('start_time', startTime);
            formData.append('end_time', endTime);
            
            fetch('<?= ROOT ?>/McAvailability/add', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    closeModal();
                    const newAvailability = {
                        id: result.id || Date.now(),
                        date: submittedDate,
                        start_time: startTime,
                        end_time: endTime,
                        is_booked: 0
                    };
                    availabilities.push(newAvailability);
                    renderCalendar();
                    addToAvailabilityList(newAvailability);
                } else {
                    errorMessage.textContent = result.message || 'Failed to save availability.';
                    errorMessage.style.display = 'block';
                }
            })
            .catch(error => {
                errorMessage.textContent = 'Error saving availability. Please try again.';
                errorMessage.style.display = 'block';
                console.error('Save error:', error);
            });
        }
        
        function deleteAvailability(id) {
            const formData = new FormData();
            formData.append('id', id);
            
            fetch('<?= ROOT ?>/McAvailability/delete', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    availabilities = availabilities.filter(a => a.id != id);
                    const card = document.querySelector(`.time-slot-card[data-id="${id}"]`);
                    if (card) card.remove();
                    if (availabilityList.children.length === 0) {
                        availabilityList.innerHTML = '<p class="empty-message">You haven\'t added any available time slots yet.</p>';
                    }
                    renderCalendar();
                } else {
                    alert(result.message || 'Failed to delete availability.');
                }
            })
            .catch(error => {
                alert('Error deleting availability. Please try again.');
                console.error('Delete error:', error);
            });
        }
        
        function loadAvailabilities() {
            const startDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
            const endDate = new Date(currentDate.getFullYear(), currentDate.getMonth() + 2, 0);
            const start = formatDateForDatabase(startDate);
            const end = formatDateForDatabase(endDate);
            
            fetch(`<?= ROOT ?>/McAvailability/getForRange?start_date=${start}&end_date=${end}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(result => {
                    if (result.success && result.data && Array.isArray(result.data)) {
                        // Clear the availability list
                        availabilityList.innerHTML = '';
                        
                        // Store data globally
                        availabilities = result.data;
                        
                        // Check if there are availabilities to display
                        if (availabilities.length === 0) {
                            availabilityList.innerHTML = '<p class="empty-message">You haven\'t added any available time slots yet.</p>';
                        } else {
                            // Add each availability to the list
                            availabilities.forEach(availability => {
                                addToAvailabilityList(availability);
                            });
                        }
                        
                        // Update the calendar
                        renderCalendar();
                    } else {
                        console.warn('Unexpected response format:', result);
                        if (result.message) {
                            calendarError.textContent = result.message;
                            calendarError.style.display = 'block';
                        }
                    }
                })
                .catch(error => {
                    calendarError.textContent = 'Failed to load availabilities. Please refresh the page to try again.';
                    calendarError.style.display = 'block';
                    console.error('Load error:', error, error.stack);
                });
        }
        
        function addToAvailabilityList(availability) {
            console.log('Adding availability:', availability);
            
            try {
                // Make sure we're working with an object
                if (typeof availability === 'object' && availability !== null) {
                    // Handle both array and object formats
                    const idValue = availability.id || availability['id'] || Date.now();
                    const dateValue = availability.date || availability['date'] || '';
                    const startTimeValue = availability.start_time || availability['start_time'] || '';
                    const endTimeValue = availability.end_time || availability['end_time'] || '';
                    
                    console.log(`Processing: ID=${idValue}, Date=${dateValue}, Start=${startTimeValue}, End=${endTimeValue}`);
                    
                    if (!dateValue) {
                        console.error('Missing date value in availability:', availability);
                        return;
                    }
                    
                    try {
                        const date = new Date(dateValue);
                        if (isNaN(date.getTime())) {
                            console.error('Invalid date:', dateValue);
                            return;
                        }
                        
                        const displayDate = formatDateDisplay(date);
                        const startTime = formatTimeDisplay(startTimeValue);
                        const endTime = formatTimeDisplay(endTimeValue);
                        
                        const card = document.createElement('div');
                        card.className = 'time-slot-card';
                        card.setAttribute('data-id', idValue);
                        card.innerHTML = `
                            <div class="time-info">
                                <span class="date">${displayDate}</span><br>
                                ${startTime} - ${endTime}
                            </div>
                            <button class="delete-btn" data-id="${idValue}">Remove</button>
                        `;
                        
                        const emptyMessage = availabilityList.querySelector('.empty-message');
                        if (emptyMessage) availabilityList.innerHTML = '';
                        availabilityList.prepend(card);
                    } catch (dateErr) {
                        console.error('Error processing date/time:', dateErr, availability);
                    }
                } else {
                    console.error('Invalid availability data (not an object):', availability);
                }
            } catch (err) {
                console.error('Unexpected error in addToAvailabilityList:', err, availability);
            }
        }
        
        function formatDateForDatabase(date) {
            const year = date.getFullYear();
            const month = (date.getMonth() + 1).toString().padStart(2, '0');
            const day = date.getDate().toString().padStart(2, '0');
            return `${year}-${month}-${day}`;
        }
        
        function formatDateDisplay(date) {
            try {
                // Check for valid date
                if (!(date instanceof Date) || isNaN(date.getTime())) {
                    console.error('Invalid date:', date);
                    return 'Invalid date';
                }
                return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            } catch (err) {
                console.error('Error formatting date:', err, date);
                return 'Date error';
            }
        }
        
        function formatTimeDisplay(time) {
            try {
                if (!time || typeof time !== 'string') {
                    console.error('Invalid time format:', time);
                    return 'N/A';
                }
                
                const [hour, minute] = time.split(':');
                const hourNum = parseInt(hour);
                if (isNaN(hourNum) || !minute) {
                    console.warn('Unable to parse time:', time);
                    return time; // Return original if parsing fails
                }
                
                const ampm = hourNum >= 12 ? 'PM' : 'AM';
                const hour12 = hourNum % 12 || 12;
                return `${hour12}:${minute} ${ampm}`;
            } catch (err) {
                console.error('Error formatting time:', err, time);
                return time; // Return original as fallback
            }
        } 

        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            const mainContent = document.querySelector('.main-content');
            
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('hidden');
                toggleBtn.classList.toggle('hidden');
                
                if (sidebar.classList.contains('hidden')) {
                    mainContent.style.marginLeft = '0';
                } else {
                    mainContent.style.marginLeft = '';
                }
            });
        });
    </script>
</body>
</html>
