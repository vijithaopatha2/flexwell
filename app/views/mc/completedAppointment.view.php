<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed Appointments</title>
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
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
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

        /* Layout elements */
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

        /* Common button styles */
        .btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
        }

        /* Combined button classes */
        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            justify-content: center;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: rgba(139, 92, 246, 0.1);
            border: 1px solid var(--primary-dark);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: rgba(139, 92, 246, 0.2);
        }

        .btn-success {
            background: var(--success);
            color: white;
            border: none;
            width: 100%;
            justify-content: center;
        }

        .btn-success:hover {
            background: var(--success);
            filter: brightness(0.9);
            transform: translateY(-2px);
        }

        /* Cards and containers */
        .card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid var(--border);
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .appointments-card {
            position: relative;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .appointments-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient);
        }

        .appointments-card h2 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary-light);
        }

        .user-card {
            background: rgba(139, 92, 246, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }

        .user-card:hover {
            transform: translateY(-5px);
            background: rgba(139, 92, 246, 0.1);
        }

        .consultation-card {
            display: flex;
            flex-direction: column;
            min-height: 250px;
            justify-content: space-between;
        }

        .consultation-card:hover {
            transform: translateY(-3px);
        }

        /* Overlay and Popup */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1200;
            display: none;
        }

        .popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1300;
            width: 80%;
            max-width: 700px;
            max-height: 90vh;
            overflow-y: auto;
            display: none;
        }

        .popup h2 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary-light);
            position: relative;
        }

        .popup h2::after {
            content: '';
            position: absolute;
            bottom: -0.5rem;
            left: 0;
            width: 3rem;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
        }

        .popup h3 {
            font-size: 1.25rem;
            margin: 1.5rem 0 1rem;
            color: var(--text);
        }

        .popup form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .popup form label {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            color: var(--text-secondary);
        }

        .popup form input, 
        .popup form textarea {
            width: 100%;
            padding: 0.75rem;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--card-hover);
            color: var(--text);
            transition: var(--transition);
        }

        .popup form input:focus,
        .popup form textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.2);
        }

        .popup form textarea {
            height: 100px;
            resize: vertical;
        }

        .popup form #medication-table {
            grid-column: span 2;
            margin: 1rem 0;
        }

        /* Tables */
            table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        table th {
            font-weight: 600;
            color: var(--text-secondary);
        }

        /* User cards grid */
        .user-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 600;
        }
        
        .user-details h3 {
            font-size: 18px;
            margin-bottom: 5px;
            color: var(--text);
        }
        
        .user-details p {
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 5px;
        }
        
        .consultation-count {
            background: rgba(139, 92, 246, 0.2);
            color: var(--primary-light);
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 12px;
            display: inline-block;
        }
        
        .view-history {
            color: var(--primary-light);
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
        }
        
        /* Consultation cards */
        .consultation-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        #selectedUserName {
            font-size: 22px;
            margin-bottom: 20px;
            color: var(--text);
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary);
            display: inline-block;
        }
        
        .consultation-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .consultation-date {
            font-size: 18px;
            font-weight: 600;
            color: var(--text);
        }
        
        .consultation-time {
            font-size: 14px;
            color: var(--text-secondary);
            margin-top: 5px;
        }
        
        .consultation-status {
            background: var(--success);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .consultation-detail {
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--text-secondary);
        }
        
        .consultation-buttons {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        /* Prescription styles */
        .prescription-view {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 0;
            max-width: 750px;
            margin: 0 auto;
            overflow: hidden;
            border: 1px solid var(--border);
        }
        
        .prescription-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem;
            border-bottom: 1px solid var(--border);
            background: rgba(139, 92, 246, 0.05);
        }
        
        .prescription-title {
            display: flex;
            align-items: baseline;
            gap: 1rem;
        }
        
        .prescription-title h3 {
            margin: 0;
            font-size: 1.5rem;
            color: var(--text);
        }
        
        .prescription-id {
            color: var(--primary-light);
            font-size: 0.9rem;
        }
        
        .prescription-actions {
            display: flex;
            gap: 0.75rem;
        }
        
        .prescription-content {
            padding: 1.5rem;
        }
        
        .prescription-section {
            margin-bottom: 1.5rem;
        }
        
        .prescription-section h4 {
            font-size: 1.1rem;
            color: var(--primary-light);
            margin-bottom: 0.75rem;
            border-bottom: 1px solid rgba(139, 92, 246, 0.2);
            padding-bottom: 0.5rem;
        }
        
        .prescription-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .prescription-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .full-width {
            grid-column: span 2;
        }
        
        .prescription-item label, .medication-detail label {
            color: var(--text-secondary);
            font-size: 0.85rem;
        }
        
        .prescription-item span, .medication-detail span {
            color: var(--text);
            font-size: 1rem;
        }
        
        .medication-card {
            background: rgba(139, 92, 246, 0.05);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: 8px;
            padding: 1rem;
        }
        
        .medication-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 0.75rem;
        }
        
        .medication-details {
            display: flex;
            gap: 1.5rem;
        }
        
        .medication-detail {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .prescription-instructions {
            background: var(--card-hover);
            border-radius: 8px;
            padding: 1rem;
            color: var(--text);
            font-size: 0.95rem;
            line-height: 1.6;
            min-height: 80px;
            white-space: pre-line;
        }

        /* Prescription list styles */
        .prescriptions-list {
            padding: 1.5rem;
            max-width: 750px;
            margin: 0 auto;
        }
        
        .prescriptions-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .prescriptions-header h3 {
            margin: 0;
            color: var(--text);
            font-size: 1.25rem;
        }
        
        .prescriptions-items {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .prescription-list-item {
            background: var(--card-hover);
            border-radius: 8px;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid var(--border);
            transition: var(--transition);
        }
        
        .prescription-list-item:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* Flash Messages */
        .flash-message {
            max-width: 1050px;
            margin: 0 auto 20px;
            padding: 15px 20px;
            border-radius: 12px;
            font-weight: 500;
            position: relative;
            animation: fadeInDown 0.5s forwards;
        }

        .flash-message.success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid var(--success);
            color: var(--success);
        }

        .flash-message.error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid var(--danger);
            color: var(--danger);
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Print styles */
        @media print {
            body * {
                visibility: hidden;
            }
            .prescription-view, .prescription-view * {
                visibility: visible;
            }
            .prescription-actions {
                display: none;
            }
            .prescription-view {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                background: white;
                color: black;
                border: none;
            }
            .prescription-header {
                background: white;
                border-bottom: 2px solid #ddd;
            }
            .prescription-section h4 {
                color: #8b5cf6;
                border-color: #ddd;
            }
            .prescription-item label,
            .medication-detail label {
                color: #666;
            }
            .prescription-item span,
            .medication-detail span,
            .prescription-instructions,
            .medication-name {
                color: #333;
            }
            .medication-card {
                background: #f9f9f9;
                border: 1px solid #ddd;
            }
            .prescription-instructions {
                background: #f9f9f9;
            }
        }

        /* Mobile responsiveness */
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

            .popup form {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .container {
                margin-left: 0;
                padding: 1.5rem;
            }
            
            h1 {
                font-size: 1.75rem;
                text-align: center;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }

            .popup {
                width: 95%;
                padding: 1.5rem;
            }
            
            .prescription-title h3 {
                font-size: 1.25rem;
            }
            
            .prescription-actions {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .prescription-grid {
                grid-template-columns: 1fr;
            }
            
            .prescription-item.full-width {
                grid-column: 1;
            }
            
            .medication-details {
                flex-direction: column;
                gap: 0.75rem;
            }
            
            .prescriptions-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .prescription-list-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .prescription-actions {
                margin-top: 1rem;
                width: 100%;
                justify-content: flex-end;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.5rem;
                margin-bottom: 1rem;
            }
            
            .card {
                padding: 1rem;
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
        <symbol id="icon-prescription" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 11h6"></path>
            <path d="M12 8v6"></path>
            <path d="M19 3h-4a2 2 0 0 0-2 2v12.61M19 3a2 2 0 0 1 2 2v.5M19 3v14a2 2 0 0 1-2 2h-1.5"></path>
            <path d="M3 3v18h9.5"></path>
        </symbol>
        <symbol id="icon-arrow-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 12H5M12 19l-7-7 7-7"></path>
        </symbol>
        <symbol id="icon-edit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
        </symbol>
        <symbol id="icon-print" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="6 9 6 2 18 2 18 9"></polyline>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
            <rect x="6" y="14" width="12" height="8"></rect>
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
                <button type="submit" class="btn btn-secondary logout-btn">
                    <svg><use href="#icon-logout"></use></svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
    
    <!-- Overlay and Popup -->
    <div class="overlay" id="overlay"></div>
    <div class="popup card" id="popup">
        <h2>Add Prescription</h2>
        <form action="<?= ROOT ?>/MedicalConsultant/savePrescription" method="POST">
            <input type="hidden" id="meeting_id" name="meeting_id">
            <input type="hidden" id="prescription_id" name="prescription_id">
            
            <label>
                Client Name
                <input type="text" id="client_name" name="client_name" readonly>
            </label>
            <label>
                Age
                <input type="text" id="age" name="age" readonly>
            </label>
            <label>
                Gender
                <input type="text" id="gender" name="gender" readonly>
            </label>
            <label>
                Date
                <input type="text" id="consultation_date" name="consultation_date" readonly>
            </label>

            <h3 class="full-width">Medications</h3>
            <table id="medication-table" class="full-width">
                <thead>
                    <tr>
                        <th>Medication Name</th>
                        <th>Dosage</th>
                        <th>Frequency</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="text" name="medication_name" id="medication_name" required></td>
                        <td><input type="text" name="dosage" id="dosage" required></td>
                        <td><input type="text" name="frequency" id="frequency" required></td>
                        <td><input type="text" name="duration" id="duration" required></td>
                    </tr>
                </tbody>
            </table>

            <label class="full-width">
                Instructions
                <textarea name="instructions" id="instructions" rows="3"></textarea>
            </label>

            <label>
                Doctor Name
                <input type="text" id="doctor_name" name="doctor_name" readonly>
            </label>
            <label>
                Designation
                <input type="text" id="specialization" name="specialization" readonly>
            </label>
            
            <button class="btn btn-primary sub-btn" type="submit">Submit</button>
            <button class="btn btn-secondary cancel-btn" type="button" onclick="closePopup()">Cancel</button>
        </form>
    </div>

    <div class="container" id="mainContainer">
        <h1 style="margin-left:5%;">Completed Appointments</h1>
        
        <!-- Flash messages -->
        <?php if(isset($_SESSION['message'])): ?>
            <div class="flash-message success" id="flashMessage">
                <?= $_SESSION['message'] ?>
                <?php unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div class="flash-message error" id="flashError">
                <?= $_SESSION['error'] ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <div class="card appointments-card">
            <h2>Client History</h2>
            
            <!-- User Cards -->
            <div class="user-cards" id="userCards">
                <?php
                // Group consultations by client
                $clientGroups = [];
                foreach ($consultations as $consult) {
                    if (!isset($clientGroups[$consult->client_id])) {
                        $clientGroups[$consult->client_id] = [
                            'client_id' => $consult->client_id,
                            'client_name' => $consult->client_name,
                            'age' => $consult->age ?? 'N/A',
                            'gender' => $consult->gender ?? 'N/A',
                            'consultations' => []
                        ];
                    }
                    $clientGroups[$consult->client_id]['consultations'][] = $consult;
                }
                
                foreach ($clientGroups as $clientId => $client):
                ?>
                <div class="card user-card" data-client-id="<?= $clientId ?>">
                    <div class="user-info">
                        <div class="user-avatar">
                            <?= substr($client['client_name'], 0, 1) ?>
                        </div>
                        <div class="user-details">
                            <h3><?= $client['client_name'] ?></h3>
                            <p><?= $client['gender'] ?>, <?= $client['age'] ?> years</p>
                            <span class="consultation-count"><?= count($client['consultations']) ?> consultations</span>
                        </div>
                    </div>
                    <div class="view-history">
                        <span>View History</span>
                        <svg><use href="#icon-calendar"></use></svg>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- User Consultations (initially hidden) -->
            <div class="user-consultations" id="userConsultations" style="display: none;">
                <button class="btn btn-secondary back-btn" id="backToUsers">
                    <svg><use href="#icon-arrow-left"></use></svg>
                    Back to Clients
                </button>
                
                <h3 id="selectedUserName">User's Consultations</h3>
                
                <div class="consultation-cards" id="consultationCards">
                    <!-- Consultation cards will be inserted here by JavaScript -->
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Cache DOM elements
            const UI = {
                sidebar: document.getElementById('sidebar'),
                container: document.getElementById('mainContainer'),
                toggleBtn: document.getElementById('sidebarToggle'),
                userCards: document.getElementById('userCards'),
                userConsultations: document.getElementById('userConsultations'),
                backToUsersBtn: document.getElementById('backToUsers'),
                selectedUserName: document.getElementById('selectedUserName'),
                consultationCards: document.getElementById('consultationCards'),
                popup: document.getElementById('popup'),
                overlay: document.getElementById('overlay'),
                flashMessages: document.querySelectorAll('.flash-message'),
                prescriptionForm: document.querySelector('.popup form')
            };

            // Store all consultations data
            const consultationsData = <?= json_encode($consultations) ?>;
            
            // Group consultations by client
            const clientConsultations = {};
            consultationsData.forEach(consult => {
                if (!clientConsultations[consult.client_id]) {
                    clientConsultations[consult.client_id] = [];
                }
                clientConsultations[consult.client_id].push(consult);
            });

            // ======= CORE FUNCTIONS =======
            
            // Toggle sidebar
            const toggleSidebar = () => {
                UI.sidebar.classList.toggle('hidden');
                UI.container.classList.toggle('full');
                UI.toggleBtn.classList.toggle('hidden');
                UI.toggleBtn.innerHTML = UI.sidebar.classList.contains('hidden') ? 
                    '<svg><use href="#icon-menu"></use></svg>' : 
                    '<svg><use href="#icon-close"></use></svg>';
            };
            
            // Open and close popup
            window.closePopup = () => {
                UI.popup.style.display = 'none';
                UI.overlay.style.display = 'none';
            };
            
            const openPopup = (title) => {
                document.querySelector('.popup h2').textContent = title || 'Add Prescription';
                UI.popup.style.display = 'block';
                UI.overlay.style.display = 'block';
            };
            
            // Format date string
            const formatDate = (dateString) => {
                if (!dateString) return '';
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });
            };
            
            // ======= EVENT HANDLERS =======
            
            // Toggle sidebar events
            UI.toggleBtn.addEventListener('click', toggleSidebar);
            UI.overlay.addEventListener('click', closePopup);
            
            // Initialize sidebar state for mobile
            if (window.innerWidth <= 768) {
                toggleSidebar();
            }
            
            window.addEventListener('resize', () => {
                if (window.innerWidth <= 768 && !UI.sidebar.classList.contains('hidden')) {
                    toggleSidebar();
                }
            });

            // Client cards click
            document.querySelectorAll('.user-card').forEach(card => {
                card.addEventListener('click', function() {
                    const clientId = this.dataset.clientId;
                    const clientName = this.querySelector('h3').textContent;
                    
                    // Show consultations
                    UI.selectedUserName.textContent = clientName + "'s Consultations";
                    UI.userCards.style.display = 'none';
                    UI.userConsultations.style.display = 'block';
                    
                    // Render consultations
                    renderConsultations(clientId, clientName);
                });
            });
            
            // Back button event
            UI.backToUsersBtn.addEventListener('click', () => {
                UI.userConsultations.style.display = 'none';
                UI.userCards.style.display = 'grid';
            });
            
            // Auto-hide flash messages
            if (UI.flashMessages.length > 0) {
                setTimeout(() => {
                    UI.flashMessages.forEach(message => {
                        message.style.opacity = '0';
                        message.style.transform = 'translateY(-20px)';
                        setTimeout(() => message.style.display = 'none', 300);
                    });
                }, 5000);
            }
            
            // ======= RENDER FUNCTIONS =======
            
            // Render consultations for a client
            function renderConsultations(clientId, clientName) {
                UI.consultationCards.innerHTML = '';
                
                if (clientConsultations[clientId]?.length > 0) {
                    clientConsultations[clientId].forEach(consult => {
                        const formattedDate = formatDate(consult.consultation_date);
                        const hasPrescription = consult.has_prescription === '1';
                        
                        const card = document.createElement('div');
                        card.className = 'card consultation-card';
                        card.innerHTML = `
                            <div>
                            <div class="consultation-header">
                                <div>
                                    <div class="consultation-date">${formattedDate}</div>
                                    <div class="consultation-time">${consult.consultation_time}</div>
                                </div>
                                <div class="consultation-status">Completed</div>
                            </div>
                                <div class="consultation-details">
                            <div class="consultation-detail">
                                <svg><use href="#icon-user"></use></svg>
                                ${clientName}
                            </div>
                            <div class="consultation-detail">
                                <svg><use href="#icon-clock"></use></svg>
                                ${consult.duration || '30 minutes'}
                            </div>
                            <div class="consultation-detail">
                                <svg><use href="#icon-dashboard"></use></svg>
                                ${consult.specialization || 'General Consultation'}
                            </div>
                                </div>
                            </div>
                            <div class="consultation-buttons">
                                ${hasPrescription ? 
                                `<button class="btn btn-success view-prescription-btn"
                                    data-meeting-id="${consult.id}">
                                    <svg><use href="#icon-prescription"></use></svg>
                                    View Prescriptions
                                </button>` : ''}
                                <button class="btn btn-primary add-prescription-btn ${hasPrescription ? 'secondary-btn' : ''}"
                                data-meeting-id="${consult.id}"
                                data-client-name="${clientName}"
                                data-client-age="${consult.age || ''}"
                                data-client-gender="${consult.gender || ''}"
                                data-consultation-date="${formattedDate}"
                                data-doctor-name="${consult.doctor_name || ''}"
                                data-specialization="${consult.specialization || ''}">
                                <svg><use href="#icon-prescription"></use></svg>
                                    Add Prescription
                            </button>
                            </div>
                        `;
                        
                        UI.consultationCards.appendChild(card);
                    });
                    
                    // Use event delegation for prescription buttons
                    UI.consultationCards.addEventListener('click', function(e) {
                        // View prescription button
                        if (e.target.closest('.view-prescription-btn')) {
                            const btn = e.target.closest('.view-prescription-btn');
                            loadPrescription(btn.getAttribute('data-meeting-id'));
                        }
                        
                        // Add prescription button
                        if (e.target.closest('.add-prescription-btn')) {
                            const btn = e.target.closest('.add-prescription-btn');
                            openPrescriptionForm(btn);
                        }
                    });
                } else {
                    UI.consultationCards.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: var(--text-secondary);">No consultations found for this client.</p>';
                }
            }
            
            // ======= PRESCRIPTION MANAGEMENT =======
            
            // Open prescription form for adding/editing
            function openPrescriptionForm(button) {
                document.getElementById('meeting_id').value = button.getAttribute('data-meeting-id');
                document.getElementById('client_name').value = button.getAttribute('data-client-name');
                document.getElementById('age').value = button.getAttribute('data-client-age');
                document.getElementById('gender').value = button.getAttribute('data-client-gender');
                document.getElementById('consultation_date').value = button.getAttribute('data-consultation-date');
                document.getElementById('doctor_name').value = button.getAttribute('data-doctor-name');
                document.getElementById('specialization').value = button.getAttribute('data-specialization');
                
                if (button.hasAttribute('data-prescription-id')) {
                    document.getElementById('prescription_id').value = button.getAttribute('data-prescription-id');
                    document.querySelector('.popup h2').textContent = 'Edit Prescription';
                } else {
                    document.getElementById('prescription_id').value = '';
                    document.querySelector('.popup h2').textContent = 'Add Prescription';
                }
                
                // Reset medication fields if adding new prescription
                if (!button.hasAttribute('data-prescription-id')) {
                    document.getElementById('medication_name').value = '';
                    document.getElementById('dosage').value = '';
                    document.getElementById('frequency').value = '';
                    document.getElementById('duration').value = '';
                    document.getElementById('instructions').value = '';
                }
                
                // Show the form and hide other views
                if (document.getElementById('prescriptionView')) {
                    document.getElementById('prescriptionView').style.display = 'none';
                }
                if (document.getElementById('prescriptionsList')) {
                    document.getElementById('prescriptionsList').style.display = 'none';
                }
                
                UI.prescriptionForm.style.display = 'grid';
                openPopup();
            }
            
            // Load prescription data
            function loadPrescription(meetingId, prescriptionId = null) {
                openPopup('Loading Prescription...');
                
                // Hide content areas
                if (UI.prescriptionForm) UI.prescriptionForm.style.display = 'none';
                if (document.getElementById('prescriptionsList')) document.getElementById('prescriptionsList').style.display = 'none';
                if (document.getElementById('prescriptionView')) document.getElementById('prescriptionView').style.display = 'none';
                
                // Construct the URL
                const url = `<?=ROOT?>/MedicalConsultant/getPrescription?meeting_id=${meetingId}${prescriptionId ? '&prescription_id=' + prescriptionId : ''}`;
                
                // Fetch with timeout
                const fetchTimeout = setTimeout(() => {
                    document.querySelector('.popup h2').textContent = 'Loading Error';
                    alert('Request timed out. The server might be busy. Please try again.');
                    closePopup();
                }, 10000);
                
                fetch(url)
                    .then(response => {
                        clearTimeout(fetchTimeout);
                        return response.json();
                    })
                    .then(data => {
                        if (data?.success) {
                            if (data.prescription) {
                                displayPrescriptionView(data.prescription, meetingId);
                            } else if (data.prescriptions?.length > 0) {
                                displayPrescriptionsList(data.prescriptions, meetingId);
                            } else {
                                // Look for prescription in any property
                                for (let key in data) {
                                    if (Array.isArray(data[key]) && data[key].length > 0 && data[key][0].medication_name) {
                                        displayPrescriptionsList(data[key], meetingId);
                                        return;
                                    } else if (data[key] && typeof data[key] === 'object' && data[key].medication_name) {
                                        displayPrescriptionView(data[key], meetingId);
                                        return;
                                    }
                                }
                                // No prescriptions found
                                showEmptyPrescriptionMessage(meetingId);
                            }
                        } else {
                            showEmptyPrescriptionMessage(meetingId);
                        }
                    })
                    .catch(error => {
                        clearTimeout(fetchTimeout);
                        console.error('Error fetching prescription:', error);
                        showErrorMessage(error.message);
                    });
            }
            
            // Display prescription view
            function displayPrescriptionView(prescription, meetingId) {
                document.querySelector('.popup h2').textContent = 'Prescription Details';
                
                // Hide other views
                if (UI.prescriptionForm) UI.prescriptionForm.style.display = 'none';
                if (document.getElementById('prescriptionsList')) document.getElementById('prescriptionsList').style.display = 'none';
                
                // Create or get the prescription view container
                let viewContainer = document.getElementById('prescriptionView');
                if (!viewContainer) {
                    viewContainer = document.createElement('div');
                    viewContainer.id = 'prescriptionView';
                    viewContainer.className = 'prescription-view';
                    UI.popup.appendChild(viewContainer);
                }
                
                // Format dates
                let consultationDate = formatDate(prescription.consultation_date);
                let creationDate = prescription.created_at ? formatDate(prescription.created_at) : '';
                
                // Build the view
                viewContainer.innerHTML = `
                    <div class="prescription-header">
                        <div class="prescription-title">
                            <h3>Medical Prescription</h3>
                            <div class="prescription-id">#${prescription.id}</div>
                        </div>
                        <div class="prescription-actions">
                            <button id="editPrescriptionBtn" class="btn btn-primary btn-action">
                                <svg><use href="#icon-edit"></use></svg>
                                Edit
                            </button>
                            <button id="printPrescriptionBtn" class="btn btn-secondary btn-action">
                                <svg><use href="#icon-print"></use></svg>
                                Print
                            </button>
                            <button id="closePrescriptionBtn" class="btn btn-secondary btn-action">
                                <svg><use href="#icon-close"></use></svg>
                                Close
                            </button>
                        </div>
                    </div>
                    
                    <div class="prescription-content">
                        <div class="prescription-section">
                            <h4>Patient Information</h4>
                            <div class="prescription-grid">
                                <div class="prescription-item">
                                    <label>Name:</label>
                                    <span>${prescription.client_name}</span>
                                </div>
                                <div class="prescription-item">
                                    <label>Age:</label>
                                    <span>${prescription.age} years</span>
                                </div>
                                <div class="prescription-item">
                                    <label>Gender:</label>
                                    <span>${prescription.gender}</span>
                                </div>
                                <div class="prescription-item">
                                    <label>Date:</label>
                                    <span>${consultationDate}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="prescription-section">
                            <h4>Medication Details</h4>
                            <div class="medication-card">
                                <div class="medication-name">${prescription.medication_name}</div>
                                <div class="medication-details">
                                    <div class="medication-detail">
                                        <label>Dosage:</label>
                                        <span>${prescription.dosage}</span>
                                    </div>
                                    <div class="medication-detail">
                                        <label>Frequency:</label>
                                        <span>${prescription.frequency}</span>
                                    </div>
                                    <div class="medication-detail">
                                        <label>Duration:</label>
                                        <span>${prescription.duration}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="prescription-section">
                            <h4>Instructions</h4>
                            <div class="prescription-instructions">
                                ${prescription.instructions || 'No special instructions.'}
                            </div>
                        </div>
                        
                        <div class="prescription-section">
                            <h4>Doctor Information</h4>
                            <div class="prescription-grid">
                                <div class="prescription-item">
                                    <label>Name:</label>
                                    <span>${prescription.doctor_name}</span>
                                </div>
                                <div class="prescription-item">
                                    <label>Specialization:</label>
                                    <span>${prescription.specialization}</span>
                                </div>
                                <div class="prescription-item full-width">
                                    <label>Issued on:</label>
                                    <span>${creationDate || 'Unknown'}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Make the view visible
                viewContainer.style.display = 'block';
                
                // Add event listeners
                document.getElementById('editPrescriptionBtn').addEventListener('click', () => {
                    // Populate form for editing
                document.getElementById('meeting_id').value = meetingId;
                document.getElementById('prescription_id').value = prescription.id;
                document.getElementById('client_name').value = prescription.client_name;
                document.getElementById('age').value = prescription.age;
                document.getElementById('gender').value = prescription.gender;
                document.getElementById('consultation_date').value = prescription.consultation_date;
                document.getElementById('medication_name').value = prescription.medication_name;
                document.getElementById('dosage').value = prescription.dosage;
                document.getElementById('frequency').value = prescription.frequency;
                document.getElementById('duration').value = prescription.duration;
                document.getElementById('instructions').value = prescription.instructions;
                document.getElementById('doctor_name').value = prescription.doctor_name;
                document.getElementById('specialization').value = prescription.specialization;
                
                    // Hide view and show form
                    viewContainer.style.display = 'none';
                    document.querySelector('.popup h2').textContent = 'Edit Prescription';
                    UI.prescriptionForm.style.display = 'grid';
                });
                
                document.getElementById('printPrescriptionBtn').addEventListener('click', () => {
                    printPrescription(prescription);
                });
                
                document.getElementById('closePrescriptionBtn').addEventListener('click', closePopup);
            }
            
            // Display prescriptions list
            function displayPrescriptionsList(prescriptions, meetingId) {
                document.querySelector('.popup h2').textContent = 'Prescriptions';
                
                // Hide other views
                UI.prescriptionForm.style.display = 'none';
                if (document.getElementById('prescriptionView')) {
                    document.getElementById('prescriptionView').style.display = 'none';
                }
                
                // Create or get the list container
                let listContainer = document.getElementById('prescriptionsList');
                if (!listContainer) {
                    listContainer = document.createElement('div');
                    listContainer.id = 'prescriptionsList';
                    listContainer.className = 'prescriptions-list';
                    UI.popup.appendChild(listContainer);
                }
                
                // Clear and show container
                listContainer.innerHTML = '';
                listContainer.style.display = 'block';
                
                // Header
                const heading = document.createElement('div');
                heading.className = 'prescriptions-header';
                heading.innerHTML = `
                    <h3>Prescriptions for this consultation</h3>
                    <div class="prescription-actions">
                        <button class="btn btn-secondary print-all-btn" data-meeting-id="${meetingId}">
                            <svg><use href="#icon-print"></use></svg>
                            Print All
                        </button>
                        <button class="btn btn-primary add-new-prescription-btn" data-meeting-id="${meetingId}">
                        <svg><use href="#icon-prescription"></use></svg>
                        Add New Prescription
                    </button>
                    </div>
                `;
                listContainer.appendChild(heading);
                
                // Prescription items
                const list = document.createElement('div');
                list.className = 'prescriptions-items';
                
                prescriptions.forEach(prescription => {
                    const item = document.createElement('div');
                    item.className = 'prescription-list-item';
                    item.innerHTML = `
                        <div class="prescription-details">
                            <div class="prescription-title">
                                ${prescription.medication_name} - ${prescription.dosage}
                            </div>
                            <div class="prescription-subtitle">
                                ${prescription.frequency}, Duration: ${prescription.duration}
                            </div>
                        </div>
                        <div class="prescription-actions">
                            <button class="btn btn-secondary view-detail-btn" data-prescription-id="${prescription.id}" data-meeting-id="${meetingId}">
                                View
                            </button>
                            <button class="btn btn-primary edit-btn" data-prescription-id="${prescription.id}" data-meeting-id="${meetingId}">
                                Edit
                            </button>
                        </div>
                    `;
                    list.appendChild(item);
                });
                
                listContainer.appendChild(list);
                
                // Add event listeners with delegation
                listContainer.addEventListener('click', function(e) {
                    // View button
                    if (e.target.closest('.view-detail-btn')) {
                        const btn = e.target.closest('.view-detail-btn');
                        loadPrescription(btn.getAttribute('data-meeting-id'), btn.getAttribute('data-prescription-id'));
                    }
                    
                    // Edit button
                    if (e.target.closest('.edit-btn')) {
                        const btn = e.target.closest('.edit-btn');
                        loadEditPrescription(btn.getAttribute('data-meeting-id'), btn.getAttribute('data-prescription-id'));
                    }
                    
                    // Print All button
                    if (e.target.closest('.print-all-btn')) {
                        const meetingId = e.target.closest('.print-all-btn').getAttribute('data-meeting-id');
                        printAllPrescriptions(prescriptions, meetingId);
                    }
                    
                    // Add new button
                    if (e.target.closest('.add-new-prescription-btn')) {
                        const meetingId = e.target.closest('.add-new-prescription-btn').getAttribute('data-meeting-id');
                        document.querySelector('.popup h2').textContent = 'Add Prescription';
                        document.getElementById('prescription_id').value = '';
                        document.getElementById('meeting_id').value = meetingId;
                        
                        // Reset form fields
                        document.getElementById('medication_name').value = '';
                        document.getElementById('dosage').value = '';
                        document.getElementById('frequency').value = '';
                        document.getElementById('duration').value = '';
                        document.getElementById('instructions').value = '';
                        
                        // Hide list and show form
                        listContainer.style.display = 'none';
                        UI.prescriptionForm.style.display = 'grid';
                    }
                });
            }
            // Show empty prescription message
            function showEmptyPrescriptionMessage(meetingId) {
                document.querySelector('.popup h2').textContent = 'No Prescriptions Found';
                
                let message = document.createElement('div');
                message.id = 'emptyMessage';
                message.style.padding = '2rem';
                message.style.textAlign = 'center';
                message.style.color = 'var(--text-secondary)';
                message.innerHTML = `
                    <p>No prescriptions found for this appointment.</p>
                    <button class="btn btn-primary" style="margin-top: 1rem; display: inline-flex;">
                        <svg><use href="#icon-prescription"></use></svg>
                        Add Prescription
                    </button>
                `;
                
                if (document.getElementById('emptyMessage')) {
                    document.getElementById('emptyMessage').remove();
                }
                
                UI.popup.appendChild(message);
                
                message.querySelector('button').addEventListener('click', function() {
                    document.getElementById('emptyMessage').style.display = 'none';
                    document.querySelector('.popup h2').textContent = 'Add Prescription';
                    document.getElementById('meeting_id').value = meetingId;
                    UI.prescriptionForm.style.display = 'grid';
                });
            }
            
            // Show error message
            function showErrorMessage(errorText) {
                document.querySelector('.popup h2').textContent = 'Error Loading Prescription';
                
                let errorMessage = document.createElement('div');
                errorMessage.id = 'errorMessage';
                errorMessage.style.padding = '2rem';
                errorMessage.style.textAlign = 'center';
                errorMessage.style.color = 'var(--danger)';
                errorMessage.innerHTML = `
                    <p>Failed to load prescription data. Error: ${errorText}</p>
                    <button id="closeErrorBtn" style="margin-top: 1rem; background: var(--card-hover); color: var(--text); border: 1px solid var(--border); padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer;">
                        Close
                    </button>
                `;
                
                if (document.getElementById('errorMessage')) {
                    document.getElementById('errorMessage').remove();
                }
                
                UI.popup.appendChild(errorMessage);
                document.getElementById('closeErrorBtn').addEventListener('click', closePopup);
            }
            
            // Load prescription for editing
            function loadEditPrescription(meetingId, prescriptionId) {
                openPopup('Loading Prescription...');
                
                fetch(`<?=ROOT?>/MedicalConsultant/getPrescription?meeting_id=${meetingId}&prescription_id=${prescriptionId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.prescription) {
                            document.querySelector('.popup h2').textContent = 'Edit Prescription';
                            
                            // Hide other views
                            if (document.getElementById('prescriptionView')) {
                                document.getElementById('prescriptionView').style.display = 'none';
                            }
                            if (document.getElementById('prescriptionsList')) {
                                document.getElementById('prescriptionsList').style.display = 'none';
                            }
                            
                            // Populate form fields
                            const prescription = data.prescription;
                            document.getElementById('meeting_id').value = meetingId;
                            document.getElementById('prescription_id').value = prescriptionId;
                            document.getElementById('client_name').value = prescription.client_name;
                            document.getElementById('age').value = prescription.age;
                            document.getElementById('gender').value = prescription.gender;
                            document.getElementById('consultation_date').value = prescription.consultation_date;
                            document.getElementById('medication_name').value = prescription.medication_name;
                            document.getElementById('dosage').value = prescription.dosage;
                            document.getElementById('frequency').value = prescription.frequency;
                            document.getElementById('duration').value = prescription.duration;
                            document.getElementById('instructions').value = prescription.instructions;
                            document.getElementById('doctor_name').value = prescription.doctor_name;
                            document.getElementById('specialization').value = prescription.specialization;
                            
                            // Show form
                            UI.prescriptionForm.style.display = 'grid';
                        } else {
                            alert('Could not load prescription: ' + (data.message || 'Unknown error'));
                            closePopup();
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching prescription:', error);
                        alert('Error loading prescription. Please try again.');
                        closePopup();
                    });
            }
            
            // ======= PRESCRIPTION PRINTING =======
            
            // Print prescription
            function printPrescription(prescription) {
                const printWindow = window.open('', '_blank', 'width=800,height=600');
                
                // Get formatted date
                const formattedDate = formatDate(prescription.consultation_date) || formatDate(new Date());
                
                // Create print content
                const printContent = `
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <title>Medical Prescription</title>
                        <style>
                            body {
                                font-family: 'Arial', sans-serif;
                                line-height: 1.6;
                                color: #333;
                                max-width: 800px;
                                margin: 0 auto;
                                padding: 20px;
                            }
                            .prescription-header {
                                border-bottom: 2px solid #2c3e50;
                                padding-bottom: 10px;
                                margin-bottom: 20px;
                            display: flex;
                            justify-content: space-between;
                            }
                            .clinic-info { flex: 2; }
                            .clinic-name {
                                font-size: 24px;
                                font-weight: bold;
                                color: #2c3e50;
                                margin-bottom: 5px;
                            }
                            .clinic-address, .clinic-contact {
                                font-size: 14px;
                                color: #555;
                                margin-bottom: 3px;
                            }
                            .rx-symbol {
                                font-size: 36px;
                                font-weight: bold;
                                color: #2c3e50;
                                margin-right: 10px;
                                align-self: center;
                            }
                            .date-section {
                                text-align: right;
                                flex: 1;
                            }
                            .prescription-title {
                                text-align: center;
                                font-size: 18px;
                                font-weight: bold;
                                margin: 20px 0;
                                text-transform: uppercase;
                                color: #2c3e50;
                            }
                            .patient-info {
                                margin-bottom: 25px;
                                padding: 15px;
                                background-color: #f9f9f9;
                                border-radius: 5px;
                            }
                            .patient-info p { margin: 5px 0; }
                            .medication-section {
                                margin-bottom: 30px;
                                border-left: 3px solid #3498db;
                                padding-left: 15px;
                            }
                            .medication-title {
                                font-weight: bold;
                                font-size: 16px;
                                margin-bottom: 10px;
                                color: #2c3e50;
                            }
                            .medication-details { margin-left: 20px; }
                            .medication-details p { margin: 8px 0; }
                            .instructions-section {
                                margin-bottom: 30px;
                                padding: 15px;
                                background-color: #f0f7fc;
                                border-radius: 5px;
                            }
                            .signature-section {
                                margin-top: 50px;
                            display: flex;
                                justify-content: space-between;
                            }
                            .signature { width: 45%; }
                            .signature-line {
                                border-top: 1px solid #333;
                                margin-top: 40px;
                                padding-top: 5px;
                            }
                            .footer {
                                margin-top: 30px;
                                text-align: center;
                                font-size: 12px;
                                color: #777;
                                border-top: 1px solid #ddd;
                                padding-top: 10px;
                            }
                            @media print {
                                body { print-color-adjust: exact; }
                                .no-print { display: none; }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="prescription-header">
                            <div class="clinic-info">
                                <div class="clinic-name">Flexwell Medical Clinic</div>
                                <div class="clinic-address">123 Health Avenue, Wellness City</div>
                                <div class="clinic-contact">Phone: (123) 456-7890 | Email: clinic@flexwell.com</div>
                            </div>
                            <div class="rx-symbol">Rx</div>
                            <div class="date-section">
                                <p><strong>Date:</strong> ${formattedDate}</p>
                            </div>
                        </div>
                        
                        <div class="prescription-title">Medical Prescription</div>
                        
                        <div class="patient-info">
                            <p><strong>Patient Name:</strong> ${prescription.client_name || 'N/A'}</p>
                            <p><strong>Age:</strong> ${prescription.age || 'N/A'} years</p>
                            <p><strong>Gender:</strong> ${prescription.gender || 'N/A'}</p>
                        </div>
                        
                        <div class="medication-section">
                            <div class="medication-title">Medication Details:</div>
                            <div class="medication-details">
                                <p><strong>Medication:</strong> ${prescription.medication_name || 'N/A'}</p>
                                <p><strong>Dosage:</strong> ${prescription.dosage || 'N/A'}</p>
                                <p><strong>Frequency:</strong> ${prescription.frequency || 'N/A'}</p>
                                <p><strong>Duration:</strong> ${prescription.duration || 'N/A'}</p>
                            </div>
                        </div>
                        
                        <div class="instructions-section">
                            <div class="medication-title">Special Instructions:</div>
                            <p>${prescription.instructions || 'No special instructions provided.'}</p>
                        </div>
                        
                        <div class="signature-section">
                            <div class="signature">
                                <div class="signature-line">Doctor's Signature</div>
                            </div>
                            <div class="signature">
                                <div class="signature-line">Clinic Stamp</div>
                            </div>
                        </div>
                        
                        <div class="footer">
                            <p>This prescription is valid for one month from the date of issue.</p>
                            <p>Flexwell Health System | www.flexwell.com</p>
                        </div>
                        
                        <div class="no-print" style="text-align: center; margin-top: 30px;">
                            <button onclick="window.print();" style="padding: 10px 20px; background: #2c3e50; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
                                Print Prescription
                            </button>
                            <button onclick="window.close();" style="padding: 10px 20px; background: #7f8c8d; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px; font-size: 16px;">
                                Close
                            </button>
                        </div>
                    </body>
                    </html>
                `;
                
                // Write content to new window
                printWindow.document.open();
                printWindow.document.write(printContent);
                printWindow.document.close();
                
                // Focus window for printing
                printWindow.focus();
            }
            
            // Add function to print all prescriptions
            function printAllPrescriptions(prescriptions, meetingId) {
                if (!prescriptions || prescriptions.length === 0) {
                    alert('No prescriptions to print.');
                    return;
                }
                
                const printWindow = window.open('', '_blank', 'width=800,height=600');
                
                // Get formatted date
                const today = new Date();
                const formattedDate = today.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                
                // Get patient information from the first prescription
                const patientInfo = {
                    name: prescriptions[0].client_name || 'N/A',
                    age: prescriptions[0].age || 'N/A',
                    gender: prescriptions[0].gender || 'N/A',
                    date: formatDate(prescriptions[0].consultation_date) || formattedDate
                };
                
                // Start building the HTML content
                let prescriptionsHtml = '';
                
                // Add each prescription
                prescriptions.forEach((prescription, index) => {
                    prescriptionsHtml += `
                        <div class="prescription-container" ${index > 0 ? 'style="page-break-before: always; margin-top: 20px;"' : ''}>
                            <h3 class="prescription-subtitle">Prescription #${index + 1}</h3>
                            
                            <div class="medication-section">
                                <div class="medication-title">Medication Details:</div>
                                <div class="medication-details">
                                    <p><strong>Medication:</strong> ${prescription.medication_name || 'N/A'}</p>
                                    <p><strong>Dosage:</strong> ${prescription.dosage || 'N/A'}</p>
                                    <p><strong>Frequency:</strong> ${prescription.frequency || 'N/A'}</p>
                                    <p><strong>Duration:</strong> ${prescription.duration || 'N/A'}</p>
                                </div>
                            </div>
                            
                            <div class="instructions-section">
                                <div class="medication-title">Special Instructions:</div>
                                <p>${prescription.instructions || 'No special instructions provided.'}</p>
                            </div>
                            
                            <div class="prescription-meta">
                                <p>Prescribed by: ${prescription.doctor_name || 'N/A'}</p>
                                <p>Specialization: ${prescription.specialization || 'N/A'}</p>
                            </div>
                        </div>
                    `;
                });
                
                // Create the print content
                const printContent = `
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <title>Medical Prescriptions</title>
                        <style>
                            body {
                                font-family: 'Arial', sans-serif;
                                line-height: 1.6;
                                color: #333;
                                max-width: 800px;
                                margin: 0 auto;
                                padding: 20px;
                            }
                            .prescription-header {
                                border-bottom: 2px solid #2c3e50;
                                padding-bottom: 10px;
                                margin-bottom: 20px;
                            display: flex;
                            justify-content: space-between;
                            }
                            .clinic-info { flex: 2; }
                            .clinic-name {
                                font-size: 24px;
                                font-weight: bold;
                                color: #2c3e50;
                                margin-bottom: 5px;
                            }
                            .clinic-address, .clinic-contact {
                                font-size: 14px;
                                color: #555;
                                margin-bottom: 3px;
                            }
                            .rx-symbol {
                                font-size: 36px;
                                font-weight: bold;
                                color: #2c3e50;
                                margin-right: 10px;
                                align-self: center;
                            }
                            .date-section {
                                text-align: right;
                                flex: 1;
                        }
                        .prescription-title {
                                text-align: center;
                                font-size: 20px;
                                font-weight: bold;
                                margin: 20px 0;
                                text-transform: uppercase;
                                color: #2c3e50;
                        }
                        .prescription-subtitle {
                                font-size: 18px;
                                color: #2c3e50;
                                border-bottom: 1px solid #eaeaea;
                                padding-bottom: 8px;
                                margin-top: 25px;
                                margin-bottom: 15px;
                            }
                            .patient-info {
                                margin-bottom: 25px;
                                padding: 15px;
                                background-color: #f9f9f9;
                                border-radius: 5px;
                            }
                            .patient-info p { margin: 5px 0; }
                            .medication-section {
                                margin-bottom: 20px;
                                border-left: 3px solid #3498db;
                                padding-left: 15px;
                            }
                            .medication-title {
                                font-weight: bold;
                                font-size: 16px;
                                margin-bottom: 10px;
                                color: #2c3e50;
                            }
                            .medication-details { margin-left: 20px; }
                            .medication-details p { margin: 8px 0; }
                            .instructions-section {
                                margin-bottom: 20px;
                                padding: 15px;
                                background-color: #f0f7fc;
                                border-radius: 5px;
                            }
                            .prescription-meta {
                                margin-top: 15px;
                                font-size: 14px;
                                color: #666;
                                font-style: italic;
                            }
                            .prescription-container {
                                margin-bottom: 30px;
                            }
                            .signature-section {
                                margin-top: 30px;
                                display: flex;
                                justify-content: space-between;
                            }
                            .signature { width: 45%; }
                            .signature-line {
                                border-top: 1px solid #333;
                                margin-top: 40px;
                                padding-top: 5px;
                            }
                            .footer {
                                margin-top: 30px;
                                text-align: center;
                                font-size: 12px;
                                color: #777;
                                border-top: 1px solid #ddd;
                                padding-top: 10px;
                            }
                            @media print {
                                body { print-color-adjust: exact; }
                                .no-print { display: none; }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="prescription-header">
                            <div class="clinic-info">
                                <div class="clinic-name">Flexwell Medical Clinic</div>
                                <div class="clinic-address">123 Health Avenue, Wellness City</div>
                                <div class="clinic-contact">Phone: (123) 456-7890 | Email: clinic@flexwell.com</div>
                            </div>
                            <div class="rx-symbol">Rx</div>
                            <div class="date-section">
                                <p><strong>Date:</strong> ${formattedDate}</p>
                            </div>
                        </div>
                        
                        <div class="prescription-title">All Prescriptions</div>
                        
                        <div class="patient-info">
                            <p><strong>Patient Name:</strong> ${patientInfo.name}</p>
                            <p><strong>Age:</strong> ${patientInfo.age} years</p>
                            <p><strong>Gender:</strong> ${patientInfo.gender}</p>
                            <p><strong>Consultation Date:</strong> ${patientInfo.date}</p>
                        </div>
                        
                        ${prescriptionsHtml}
                        
                        <div class="signature-section">
                            <div class="signature">
                                <div class="signature-line">Doctor's Signature</div>
                            </div>
                            <div class="signature">
                                <div class="signature-line">Clinic Stamp</div>
                            </div>
                        </div>
                        
                        <div class="footer">
                            <p>These prescriptions are valid for one month from the date of issue.</p>
                            <p>Total prescriptions: ${prescriptions.length}</p>
                            <p>Flexwell Health System | www.flexwell.com</p>
                        </div>
                        
                        <div class="no-print" style="text-align: center; margin-top: 30px;">
                            <button onclick="window.print();" style="padding: 10px 20px; background: #2c3e50; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
                                Print All Prescriptions
                            </button>
                            <button onclick="window.close();" style="padding: 10px 20px; background: #7f8c8d; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px; font-size: 16px;">
                                Close
                            </button>
                        </div>
                    </body>
                    </html>
                `;
                
                // Write content to new window
                printWindow.document.open();
                printWindow.document.write(printContent);
                printWindow.document.close();
                
                // Focus window for printing
                printWindow.focus();
            }

            // Replace the existing code that adds the Print All Client Prescriptions button
            document.getElementById('backToUsers').insertAdjacentHTML('afterend', `
                <div style="position: relative; width: 100%;">
                    <button class="btn btn-primary print-all-client-btn" id="printAllClientBtn" 
                        style="position: absolute; top: -45px; right: 0; display: none;">
                        <svg><use href="#icon-print"></use></svg>
                        Print All Client Prescriptions
                    </button>
                </div>
            `);

            // Add function to print all prescriptions for a client (across all meetings)
            function printAllClientPrescriptions(clientId, clientName) {
                // Show loading message
                const loadingMessage = document.createElement('div');
                loadingMessage.style.position = 'fixed';
                loadingMessage.style.top = '50%';
                loadingMessage.style.left = '50%';
                loadingMessage.style.transform = 'translate(-50%, -50%)';
                loadingMessage.style.background = 'var(--card-bg)';
                loadingMessage.style.padding = '20px';
                loadingMessage.style.borderRadius = '8px';
                loadingMessage.style.boxShadow = 'var(--shadow)';
                loadingMessage.style.zIndex = '2000';
                loadingMessage.textContent = 'Gathering prescriptions...';
                document.body.appendChild(loadingMessage);
                
                // Get all prescriptions for this client from all their meetings
                const allPrescriptions = [];
                const pendingRequests = [];
                
                // Get list of all meeting IDs for this client
                const meetings = clientConsultations[clientId] || [];
                const meetingsWithPrescriptions = meetings.filter(meeting => meeting.has_prescription === '1');
                
                if (meetingsWithPrescriptions.length === 0) {
                    document.body.removeChild(loadingMessage);
                    alert('No prescriptions found for this client.');
                    return;
                }
                
                // Function to fetch prescriptions for a meeting
                function fetchPrescriptionsForMeeting(meetingId) {
                    return new Promise((resolve, reject) => {
                        fetch(`<?=ROOT?>/MedicalConsultant/getPrescription?meeting_id=${meetingId}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    if (data.prescription) {
                                        // Add consultation date to the prescription
                                        const meeting = meetings.find(m => m.id === meetingId);
                                        data.prescription.consultation_date = meeting?.consultation_date || '';
                                        data.prescription.consultation_time = meeting?.consultation_time || '';
                                        allPrescriptions.push(data.prescription);
                                    } else if (data.prescriptions && data.prescriptions.length > 0) {
                                        // Add consultation date to each prescription
                                        const meeting = meetings.find(m => m.id === meetingId);
                                        data.prescriptions.forEach(prescription => {
                                            prescription.consultation_date = meeting?.consultation_date || '';
                                            prescription.consultation_time = meeting?.consultation_time || '';
                                            allPrescriptions.push(prescription);
                                        });
                                    }
                                }
                                resolve();
                            })
                            .catch(error => {
                                console.error('Error fetching prescriptions:', error);
                                resolve(); // Resolve anyway to continue with other prescriptions
                            });
                    });
                }
                
                // Create promise for each meeting
                meetingsWithPrescriptions.forEach(meeting => {
                    pendingRequests.push(fetchPrescriptionsForMeeting(meeting.id));
                });
                
                // When all prescriptions are fetched
                Promise.all(pendingRequests).then(() => {
                    document.body.removeChild(loadingMessage);
                    
                    if (allPrescriptions.length === 0) {
                        alert('No prescriptions found for this client.');
                        return;
                    }
                    
                    // Sort prescriptions by date (newest first)
                    allPrescriptions.sort((a, b) => {
                        const dateA = new Date(a.consultation_date);
                        const dateB = new Date(b.consultation_date);
                        return dateB - dateA;
                    });
                    
                    // Generate and open print window
                    const printWindow = window.open('', '_blank', 'width=800,height=600');
                    
                    // Get formatted current date
                    const today = new Date();
                    const formattedDate = today.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
                    
                    // Get patient information from the first prescription
                    const patientInfo = {
                        name: clientName || allPrescriptions[0].client_name || 'N/A',
                        age: allPrescriptions[0].age || 'N/A',
                        gender: allPrescriptions[0].gender || 'N/A'
                    };
                    
                    // Build HTML content for all prescriptions
                    let prescriptionsHtml = '';
                    
                    // Group prescriptions by consultation date
                    const prescriptionsByDate = {};
                    
                    allPrescriptions.forEach(prescription => {
                        const consultDate = formatDate(prescription.consultation_date);
                        if (!prescriptionsByDate[consultDate]) {
                            prescriptionsByDate[consultDate] = [];
                        }
                        prescriptionsByDate[consultDate].push(prescription);
                    });
                    
                    // Build HTML for each date group
                    Object.keys(prescriptionsByDate).forEach((date, dateIndex) => {
                        const dateSection = `
                            <div class="consultation-date-section" ${dateIndex > 0 ? 'style="page-break-before: always; margin-top: 30px;"' : ''}>
                                <h3 class="consultation-date">Consultation: ${date}</h3>
                                ${prescriptionsByDate[date].map((prescription, index) => `
                                    <div class="prescription-container">
                                        <h4 class="prescription-subtitle">Prescription #${index + 1}</h4>
                                        
                                        <div class="medication-section">
                                            <div class="medication-title">Medication Details:</div>
                                            <div class="medication-details">
                                                <p><strong>Medication:</strong> ${prescription.medication_name || 'N/A'}</p>
                                                <p><strong>Dosage:</strong> ${prescription.dosage || 'N/A'}</p>
                                                <p><strong>Frequency:</strong> ${prescription.frequency || 'N/A'}</p>
                                                <p><strong>Duration:</strong> ${prescription.duration || 'N/A'}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="instructions-section">
                                            <div class="medication-title">Special Instructions:</div>
                                            <p>${prescription.instructions || 'No special instructions provided.'}</p>
                                        </div>
                                        
                                        <div class="prescription-meta">
                                            <p>Prescribed by: ${prescription.doctor_name || 'N/A'}</p>
                                            <p>Specialization: ${prescription.specialization || 'N/A'}</p>
                                            <p>Time: ${prescription.consultation_time || 'N/A'}</p>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        `;
                        prescriptionsHtml += dateSection;
                    });
                    
                    // Create the print content
                    const printContent = `
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <title>Patient Prescription History</title>
                            <style>
                                body {
                                    font-family: 'Arial', sans-serif;
                                    line-height: 1.6;
                                    color: #333;
                                    max-width: 800px;
                                    margin: 0 auto;
                                    padding: 20px;
                                }
                                .prescription-header {
                                    border-bottom: 2px solid #2c3e50;
                                    padding-bottom: 10px;
                                    margin-bottom: 20px;
                                    display: flex;
                                    justify-content: space-between;
                                    align-items: center;
                                }
                                .clinic-info { 
                                    flex: 2;
                                    padding-right: 20px;
                                }
                                .clinic-name {
                                    font-size: 24px;
                                    font-weight: bold;
                                    color: #2c3e50;
                                    margin-bottom: 5px;
                                }
                                .clinic-address, .clinic-contact {
                                    font-size: 14px;
                                    color: #555;
                                    margin-bottom: 3px;
                                }
                                .rx-symbol {
                                    font-size: 36px;
                                    font-weight: bold;
                                    color: #2c3e50;
                                    margin: 0 15px;
                                    align-self: center;
                                }
                                .header-date-section {
                                    text-align: right;
                                    flex: 1;
                                }
                                .prescription-title {
                                    text-align: center;
                                    font-size: 22px;
                                    font-weight: bold;
                                    margin: 20px 0;
                                    text-transform: uppercase;
                                    color: #2c3e50;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    gap: 10px;
                                }
                                .consultation-date-section {
                                    margin-bottom: 30px;
                                    clear: both;
                                }
                                .consultation-date {
                                    font-size: 18px;
                                    color: #2c3e50;
                                    border-bottom: 2px solid #3498db;
                                    padding-bottom: 8px;
                                    margin-top: 25px;
                                    margin-bottom: 15px;
                                }
                                .prescription-subtitle {
                                    font-size: 16px;
                                    color: #2c3e50;
                                    margin-top: 15px;
                                    margin-bottom: 10px;
                                    border-left: 3px solid #3498db;
                                    padding-left: 10px;
                                }
                                .patient-info {
                                    margin-bottom: 25px;
                                    padding: 15px;
                                    background-color: #f9f9f9;
                                    border-radius: 5px;
                                    border: 1px solid #e0e0e0;
                                }
                                .patient-info p { 
                                    margin: 5px 0;
                                    display: flex;
                                    flex-wrap: wrap;
                                }
                                .patient-info p strong {
                                    width: 160px;
                                    display: inline-block;
                                }
                                .medication-section {
                                    margin-bottom: 15px;
                                    padding-left: 15px;
                                }
                                .medication-title {
                                    font-weight: bold;
                                    font-size: 15px;
                                    margin-bottom: 8px;
                                    color: #2c3e50;
                                }
                                .medication-details { 
                                    margin-left: 10px;
                                }
                                .medication-details p { 
                                    margin: 4px 0;
                                    display: flex;
                                }
                                .medication-details p strong {
                                    width: 100px;
                                    display: inline-block;
                                }
                                .instructions-section {
                                    margin-bottom: 15px;
                                    padding: 10px;
                                    background-color: #f0f7fc;
                                    border-radius: 5px;
                                }
                                .prescription-meta {
                                    margin: 10px 0 20px;
                                    font-size: 13px;
                                    color: #666;
                                    font-style: italic;
                                    padding-top: 5px;
                                    border-top: 1px dotted #ccc;
                                }
                                .prescription-container {
                                    margin-bottom: 20px;
                                    padding-bottom: 10px;
                                    page-break-inside: avoid;
                                }
                                .signature-section {
                                    margin-top: 30px;
                                    display: flex;
                                    justify-content: space-between;
                                }
                                .signature { width: 45%; }
                                .signature-line {
                                    border-top: 1px solid #333;
                                    margin-top: 40px;
                                    padding-top: 5px;
                                }
                                .footer {
                                    margin-top: 30px;
                                    text-align: center;
                                    font-size: 12px;
                                    color: #777;
                                    border-top: 1px solid #ddd;
                                    padding-top: 10px;
                                    clear: both;
                                }
                                .prescription-count {
                                    background: #f0f7fc;
                                    border-radius: 50px;
                                    padding: 2px 10px;
                                    font-size: 14px;
                                    color: #3498db;
                                    white-space: nowrap;
                                }
                                @media print {
                                    body { print-color-adjust: exact; }
                                    .no-print { display: none; }
                                    .page-break { page-break-before: always; }
                                }
                            </style>
                        </head>
                        <body>
                            <div class="prescription-header">
                                <div class="clinic-info">
                                    <div class="clinic-name">Flexwell Medical Clinic</div>
                                    <div class="clinic-address">123 Health Avenue, Wellness City</div>
                                    <div class="clinic-contact">Phone: (123) 456-7890 | Email: clinic@flexwell.com</div>
                                </div>
                                <div class="rx-symbol">Rx</div>
                                <div class="header-date-section">
                                    <p><strong>Report Date:</strong> ${formattedDate}</p>
                                </div>
                            </div>
                            
                            <div class="prescription-title">
                                Prescription History 
                                <span class="prescription-count">${allPrescriptions.length} prescriptions</span>
                            </div>
                            
                            <div class="patient-info">
                                <p><strong>Patient Name:</strong> ${patientInfo.name}</p>
                                <p><strong>Age:</strong> ${patientInfo.age} years</p>
                                <p><strong>Gender:</strong> ${patientInfo.gender}</p>
                                <p><strong>Total Consultations:</strong> ${Object.keys(prescriptionsByDate).length}</p>
                            </div>
                            
                            ${prescriptionsHtml}
                            
                            <div class="footer">
                                <p>This is a complete record of the patient's prescription history.</p>
                                <p>Flexwell Health System | www.flexwell.com</p>
                            </div>
                            
                            <div class="no-print" style="text-align: center; margin-top: 30px;">
                                <button onclick="window.print();" style="padding: 10px 20px; background: #2c3e50; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
                                    Print Prescription History
                                </button>
                                <button onclick="window.close();" style="padding: 10px 20px; background: #7f8c8d; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px; font-size: 16px;">
                                    Close
                                </button>
                            </div>
</body>
                        </html>
                    `;
                    
                    // Write content to new window
                    printWindow.document.open();
                    printWindow.document.write(printContent);
                    printWindow.document.close();
                    
                    // Focus window for printing
                    printWindow.focus();
                });
            }

            // Add event listener to Print All Client Prescriptions button
            document.getElementById('backToUsers').addEventListener('click', function() {
                // Hide the Print All Client Prescriptions button when going back to clients list
                if (document.getElementById('printAllClientBtn')) {
                    document.getElementById('printAllClientBtn').style.display = 'none';
                }
            });

            // Add event listener for client card clicks to show the print button
            document.querySelectorAll('.user-card').forEach(card => {
                card.addEventListener('click', function() {
                    // Show the print button
                    if (document.getElementById('printAllClientBtn')) {
                        document.getElementById('printAllClientBtn').style.display = 'inline-flex';
                        
                        // Update the button's client ID data attribute
                        const clientId = this.dataset.clientId;
                        const clientName = this.querySelector('h3').textContent;
                        document.getElementById('printAllClientBtn').setAttribute('data-client-id', clientId);
                        document.getElementById('printAllClientBtn').setAttribute('data-client-name', clientName);
                    }
                });
            });

            // Attach click handler to the print all client button
            document.addEventListener('click', function(e) {
                if (e.target.closest('#printAllClientBtn')) {
                    const clientId = e.target.closest('#printAllClientBtn').getAttribute('data-client-id');
                    const clientName = e.target.closest('#printAllClientBtn').getAttribute('data-client-name');
                    printAllClientPrescriptions(clientId, clientName);
                }
            });
        });
    </script>
</body>
</html>