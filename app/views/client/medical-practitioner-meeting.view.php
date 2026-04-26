<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/home.css" />
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Client/consultation.css">
    <title>Medical Practitioner Consultation</title>
    <style>
        :root {
            --primary-bg: #0f0f13;
            --secondary-bg: #1a1a23;
            --card-bg: #22222c;
            --accent-yellow: #FFD700;
            --accent-blue: #4361ee;
            --accent-red: #ef233c;
            --text-primary: #ffffff;
            --text-secondary: #a0a0a0;
            --shadow-color: rgba(0, 0, 0, 0.4);
            --card-highlight: rgba(255, 255, 255, 0.03);
            --success-green: #2ecc71;
        }
        
        /* Tab Switcher Styles */
        .switcher-container {
            width: 366px;
            margin: 40px auto 20px;
            text-align: center;
        }
        .switcher {
            position: relative;
            width: 366px;
            height: 57px;
        }
        .switcher-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            background: #FFF;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
            border-radius: 50px;
            z-index: 1;
        }
        .switcher-slider {
            position: absolute;
            width: 201px;
            height: 100%;
            background: #FF3D00;
            box-shadow: 0 10px 10px rgba(0, 0, 0, 0.5) inset;
            border-radius: 50px;
            z-index: 2;
            transition: left 0.3s ease;
            left: 0;
        }
        .switcher-slider.active {
            left: 165px;
        }
        .switcher-option {
            position: absolute;
            font-family: Montserrat, sans-serif;
            font-weight: 700;
            font-size: 14px;
            line-height: 57px;
            text-align: center;
            z-index: 3;
            width: 183px;
            height: 100%;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .option-left {
            left: 0;
            color: white;
        }
        .option-right {
            right: 0;
            color: #FF3D00;
        }
        .switcher-slider.active ~ .option-right {
            color: white;
        }
        .switcher-slider.active ~ .option-left {
            color: #FF3D00;
        }
        
        /* Common Styles for all views */
        .Group8408, .Group8409 {
            max-width: 1050px;
            margin: 40px auto;
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .Rectangle51, .calendar-container {
            background: linear-gradient(165deg, var(--secondary-bg), var(--card-bg));
            border-radius: 30px;
            padding: 35px;
            box-shadow: 0 10px 40px var(--shadow-color);
            border: 1px solid var(--card-highlight);
            backdrop-filter: blur(10px);
        }
        .YourMeetings, .NewMeeting {
            color: var(--text-primary);
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 30px;
            padding-left: 15px;
            border-left: 4px solid var(--accent-yellow);
            display: flex;
            align-items: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Calendar Styles */
        .calendar {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .calendar-nav {
            display: flex;
            gap: 10px;
        }
        .calendar-nav button {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: var(--text-primary);
            padding: 8px 15px;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .calendar-nav button:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        .weekday-labels {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            text-align: center;
            color: var(--text-secondary);
            font-weight: 500;
            margin-bottom: 10px;
        }
        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        .calendar-day:hover:not(.disabled) {
            background: rgba(255, 215, 0, 0.1);
            transform: translateY(-2px);
        }
        .calendar-day.selected {
            background: var(--accent-yellow);
            color: var(--primary-bg);
            font-weight: 600;
        }
        .calendar-day.disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }
        .calendar-day.has-slots::after {
            content: '';
            position: absolute;
            bottom: 5px;
            width: 4px;
            height: 4px;
            background: var(--accent-yellow);
            border-radius: 50%;
        }

        /* Time Slots Styles */
        .time-slots {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 30px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            animation: slideUp 0.3s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .time-slot {
            padding: 12px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .time-slot:hover:not(.disabled) {
            background: rgba(255, 215, 0, 0.1);
            transform: translateY(-2px);
        }
        .time-slot.selected {
            background: var(--accent-yellow);
            color: var(--primary-bg);
            font-weight: 600;
        }
        .time-slot.disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        /* Meeting Details Styles */
        .meeting-details {
            margin-top: 30px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-secondary);
            font-weight: 500;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: var(--text-primary);
            font-family: 'Outfit', sans-serif;
            font-size: 16px;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--accent-yellow);
        }
        .trainer-info {
            margin-top: 15px;
            padding: 10px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            font-size: 14px;
        }

        /* Button Styles */
        .request-button, .update-button {
            background: linear-gradient(145deg, var(--accent-yellow), #ffa502);
            color: #000;
            padding: 15px 40px;
            border-radius: 30px;
            border: none;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            overflow: hidden;
            margin: 40px auto 0;
            display: block;
            min-width: 200px;
        }
        .request-button:hover, .update-button:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 12px 30px rgba(255, 215, 0, 0.3);
        }
        .request-button::before, .update-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: 0.5s;
        }
        .request-button:hover::before, .update-button:hover::before {
            left: 100%;
        }
        .request-button:disabled, .update-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        /* Meeting Card Styles */
        .meeting-card {
            background: linear-gradient(145deg, var(--secondary-bg), var(--card-bg));
            border-radius: 25px;
            padding: 30px;
            margin-bottom: 25px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--card-highlight);
            box-shadow: 0 8px 25px var(--shadow-color);
            position: relative;
            overflow: hidden;
        }
        .meeting-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-yellow), var(--accent-blue));
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .meeting-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 35px var(--shadow-color);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .meeting-card:hover::before {
            opacity: 1;
        }
        .Meeting1Date121224Time0000 {
            margin-bottom: 25px;
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 15px;
            font-size: 18px;
            font-weight: 500;
            color: var(--text-primary);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .Meeting1Date121224Time0000 span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        /* Action Buttons */
        .Rectangle2 {
            width: 160px;
            height: 45px;
            border-radius: 25px;
            border: none;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 5px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
            text-decoration: none;
        }
        .Rectangle2.cancel {
            background: linear-gradient(145deg, var(--accent-red), #d63031) !important;
            box-shadow: 0 4px 15px rgba(239, 35, 60, 0.3);
        }
        .Rectangle2.edit {
            background: linear-gradient(145deg, var(--accent-blue), #3700FF) !important;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }
        .Rectangle2:hover {
            transform: translateY(-2px) scale(1.05);
            filter: brightness(1.1);
        }
        .Rectangle2::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }
        .Rectangle2:hover::before {
            left: 100%;
        }
        .Cancel {
            color: white;
            font-weight: 600;
            letter-spacing: 1px;
        }
        
        /* Request Meeting Button */
        .Group8406 {
            text-align: center;
            margin: 50px 0;
        }
        .RequestAMeeting {
            display: inline-block;
            background: linear-gradient(145deg, var(--accent-yellow), #ffa502);
            color: #000;
            padding: 20px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            font-size: 18px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            overflow: hidden;
        }
        .RequestAMeeting:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 30px rgba(255, 215, 0, 0.4);
            filter: brightness(1.1);
        }
        .RequestAMeeting::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: 0.5s;
        }
        .RequestAMeeting:hover::before {
            left: 100%;
        }
        
        /* Empty States */
        .no-meetings {
            color: var(--text-secondary);
            font-size: 20px;
            font-weight: 500;
            text-align: center;
            padding: 35px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            margin: 25px 0;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        /* Error Messages */
        #mc-error-message {
            color: var(--accent-red);
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        /* Specialization button styles */
        .specialization-btn {
            flex: 1;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            cursor: pointer;
            color: var(--text-primary);
            min-width: 120px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .specialization-btn:hover {
            background: rgba(255, 215, 0, 0.05);
            transform: translateY(-5px);
        }
        .consultants-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
    </style>
</head>
<body>

<?php require_once __DIR__ . '/../header.view.php'; ?>

    <!-- Tab Switcher -->
    <div class="switcher-container">
        <div class="switcher">
            <div class="switcher-bg"></div>
            <div class="switcher-slider active"></div>
            <a href="<?=ROOT?>/meeting" class="switcher-option option-left">Trainer</a>
            <a href="<?=ROOT?>/meeting?tab=mc" class="switcher-option option-right">Medical Consultant</a>
        </div>
    </div>


    <!-- Medical Practitioner Content -->
    <div id="practitioner-content">
        <?php if ($data['show_new_meeting']): ?>
            <!-- New Medical Consultation Form -->
            <div class="Group8409">
                <div class="calendar-container">
                    <div class="NewMeeting">🩺 Schedule Medical Consultation</div>
                    
                    <!-- Specialization Selection -->
                    <div class="form-group" style="margin-bottom: 30px;">
                        <label for="specialization" style="display: block; margin-bottom: 15px; font-size: 20px; color: var(--text-primary); font-weight: 600;">Select Specialization:</label>
                        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                            <button type="button" class="specialization-btn" data-value="exercise">
                                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, #4361ee, #3a0ca3); opacity: 0; transition: opacity 0.3s ease;"></div>
                                <span style="font-size: 32px; display: block; margin-bottom: 10px; transition: transform 0.3s ease;">💪</span>
                                <span style="font-weight: 600; font-size: 16px;">Exercise</span>
                                <p style="margin: 10px 0 0; font-size: 13px; color: var(--text-secondary); height: 40px;">Fitness training and workout guidance</p>
                            </button>
                            <button type="button" class="specialization-btn" data-value="nutrition">
                                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, #06d6a0, #118ab2); opacity: 0; transition: opacity 0.3s ease;"></div>
                                <span style="font-size: 32px; display: block; margin-bottom: 10px; transition: transform 0.3s ease;">🥗</span>
                                <span style="font-weight: 600; font-size: 16px;">Nutrition</span>
                                <p style="margin: 10px 0 0; font-size: 13px; color: var(--text-secondary); height: 40px;">Diet plans and nutrition advice</p>
                            </button>
                            <button type="button" class="specialization-btn" data-value="both">
                                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, var(--accent-yellow), #ffa502); opacity: 0; transition: opacity 0.3s ease;"></div>
                                <span style="font-size: 32px; display: block; margin-bottom: 10px; transition: transform 0.3s ease;">🏥</span>
                                <span style="font-weight: 600; font-size: 16px;">Both</span>
                                <p style="margin: 10px 0 0; font-size: 13px; color: var(--text-secondary); height: 40px;">Comprehensive health assessment</p>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Consultant Selection (initially hidden) -->
                    <div id="consultant-selection" style="display: none; margin-bottom: 30px;">
                        <h3 style="color: var(--text-primary); margin-bottom: 15px;">Available Consultants:</h3>
                        <div id="consultants-list" class="consultants-grid">
                            <!-- Consultants will be inserted here by JavaScript -->
                        </div>
                    </div>
                    
                    <!-- Calendar (initially hidden) -->
                    <div id="mc-calendar-section" style="display: none;">
                        <div class="calendar">
                            <div class="calendar-header">
                                <h2 id="current-month-mc" style="margin: 0; color: var(--text-primary);"></h2>
                                <div class="calendar-nav">
                                    <button type="button" id="prev-month-mc">Previous</button>
                                    <button type="button" id="next-month-mc">Next</button>
                                </div>
                            </div>
                            <div class="weekday-labels">
                                <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                            </div>
                            <div class="calendar-grid" id="calendar-days-mc"></div>
                        </div>
                        <div id="time-slots-mc" class="time-slots" style="display: none;"></div>
                        <div id="meeting-details-mc" class="meeting-details" style="display: none;">
                            <div class="form-group">
                                <label for="title-mc">Consultation Title:</label>
                                <input type="text" id="title-mc" name="title" value="Medical Consultation" readonly>
                            </div>
                            <div class="form-group">
                                <label for="description-mc">Reason for Consultation (optional):</label>
                                <textarea id="description-mc" name="description" rows="3" placeholder="Describe your symptoms or reason for consultation"></textarea>
                            </div>
                            <div id="consultant-info" class="trainer-info" style="background: rgba(255, 215, 0, 0.05); border: 1px solid rgba(255, 215, 0, 0.1); padding: 15px; border-radius: 15px;">
                                <div style="margin-bottom: 15px; font-size: 18px; font-weight: 600; color: var(--text-primary);">Booking Summary</div>
                                <div id="consultant-info-content">
                                    <p>Please select a consultant and time slot to view booking details.</p>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <div style="background: rgba(255, 255, 255, 0.05); border-radius: 10px; padding: 15px;">
                                    <div style="display: flex; align-items: center; margin-bottom: 10px;">
                                        <span style="color: var(--accent-yellow); margin-right: 10px;">⚠️</span>
                                        <span style="font-weight: 500;">Important Notes:</span>
                                    </div>
                                    <ul style="margin: 0; padding-left: 25px; color: var(--text-secondary); font-size: 14px;">
                                        <li style="margin-bottom: 5px;">Same-day bookings are not allowed</li>
                                        <li style="margin-bottom: 5px;">Consultations are 30 minutes in duration</li>
                                        <li style="margin-bottom: 5px;">Be ready 5 minutes before your scheduled time</li>
                                        <li>You can cancel up to 2 hours before the appointment</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <form id="mc-booking-form" action="<?=ROOT?>/Meeting/bookMcConsultation" method="POST">
                        <input type="hidden" name="slot_id" id="mc_slot_id">
                        <input type="hidden" name="consultant_id" id="mc_consultant_id">
                        <input type="hidden" name="specialization" id="mc_specialization">
                        <button type="submit" class="request-button" id="mc-submit-btn" disabled>Book Consultation</button>
                        <p id="mc-error-message" style="color: var(--accent-red); text-align: center; margin-top: 20px; font-size: 14px; opacity: 0; transition: opacity 0.3s ease;"></p>
                    </form>
                </div>
            </div>
        <?php elseif ($data['show_update_meeting']): ?>
            <!-- Update Medical Consultation Form -->
            <div class="Group8409">
                <div class="calendar-container">
                    <div class="NewMeeting">🔄 Update Medical Consultation</div>
                    <form id="mc-update-form" action="<?=ROOT?>/Meeting/update" method="POST">
                        <div class="calendar">
                            <div class="calendar-header">
                                <h2 id="current-month-mc-update" style="margin: 0; color: var(--text-primary);"></h2>
                                <div class="calendar-nav">
                                    <button type="button" id="prev-month-mc-update">Previous</button>
                                    <button type="button" id="next-month-mc-update">Next</button>
                                </div>
                            </div>
                            <div class="weekday-labels">
                                <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                            </div>
                            <div class="calendar-grid" id="calendar-days-mc-update"></div>
                        </div>
                        <div id="time-slots-mc-update" class="time-slots" style="display: none;"></div>
                        <input type="hidden" name="meeting_id" value="<?= $data['meeting']->Meeting_Id ?>">
                        <input type="hidden" name="meeting_date" id="meeting_date_mc">
                        <input type="hidden" name="meeting_time" id="meeting_time_mc">
                        <input type="hidden" name="slot_id" id="update_slot_id_mc">
                        <input type="hidden" name="with" value="Mc">
                        <button type="submit" class="update-button" id="mc-update-btn" disabled>Update Consultation</button>
                        <p id="mc-update-error-message" style="color: var(--accent-red); text-align: center; margin-top: 20px; font-size: 14px; opacity: 0; transition: opacity 0.3s ease;"></p>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <!-- Medical Consultation List View -->
            <?php 
                $mcMeetings = isset($data['mc_meetings']) && is_array($data['mc_meetings']) ? $data['mc_meetings'] : [];
                $mcApprovedMeetings = isset($data['mc_approved_meetings']) && is_array($data['mc_approved_meetings']) ? $data['mc_approved_meetings'] : [];
            ?>
            <!-- Combined Upcoming Consultations Section -->
            <div class="Group8408">
                <div class="Rectangle51">
                    <div class="YourMeetings">🗓️ Your Upcoming Consultations</div>
                    <?php if (count($mcMeetings) > 0 || count($mcApprovedMeetings) > 0): ?>
                        <!-- Pending consultation requests -->
                        <?php foreach ($mcMeetings as $meeting): ?>
                            <div class="meeting-card">
                                <div class="Meeting1Date121224Time0000">
                                    <span>📅 Date: <?php echo htmlspecialchars($meeting->Date); ?></span>
                                    <span>⏰ Time: <?php echo htmlspecialchars($meeting->Time); ?></span>
                                    <?php if (isset($meeting->Specialization)): ?>
                                    <span>🔍 Specialization: <?php echo htmlspecialchars(ucfirst($meeting->Specialization)); ?></span>
                                    <?php endif; ?>
                                    <span style="background: #ff9f43; color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px;">Pending</span>
                                </div>
                                <form action="<?=ROOT?>/Meeting/cancelMeeting/<?= $meeting->Meeting_Id ?>" method="POST" style="display: inline-block; margin-right: 10px;">
                                    <button type="submit" class="Rectangle2 cancel">
                                        <div class="Cancel">Cancel</div>
                                    </button>
                                </form>
                                <form action="<?=ROOT?>/Meeting/updateMeeting/<?= $meeting->Meeting_Id ?>" method="POST" style="display: inline-block;">
                                    <button type="submit" class="Rectangle2 edit">
                                        <div class="Cancel">Edit</div>
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>

                        <!-- Approved consultations -->
                        <?php foreach ($mcApprovedMeetings as $meeting): ?>
                            <div class="meeting-card">
                                <div class="Meeting1Date121224Time0000">
                                    <span>📅 Date: <?php echo htmlspecialchars($meeting->Date); ?></span>
                                    <span>⏰ Time: <?php echo htmlspecialchars($meeting->Time); ?></span>
                                    <?php if (isset($meeting->ConsultantName)): ?>
                                        <span>👨‍⚕️ With: Dr. <?php echo htmlspecialchars($meeting->ConsultantName); ?></span>
                                    <?php endif; ?>
                                    <?php if (isset($meeting->Specialization)): ?>
                                        <span>🔍 Specialization: <?php echo htmlspecialchars(ucfirst($meeting->Specialization)); ?></span>
                                    <?php endif; ?>
                                    <span style="background: var(--success-green); color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px;">Confirmed</span>
                                </div>
                                <?php if (isset($meeting->ID)): ?>
                                    <!-- Medical meeting from mcmeeting table -->
                                    <form action="<?=ROOT?>/Meeting/cancelMcMeeting/<?= $meeting->ID ?>" method="POST" style="display: inline-block; margin-right: 10px;">
                                        <button type="submit" class="Rectangle2 cancel">
                                            <div class="Cancel">Cancel</div>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <!-- Legacy medical meeting from trainer_meetings table -->
                                    <form action="<?=ROOT?>/Meeting/cancelMeeting2/<?= $meeting->Meeting_Id ?>" method="POST" style="display: inline-block; margin-right: 10px;">
                                        <button type="submit" class="Rectangle2 cancel">
                                            <div class="Cancel">Cancel</div>
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <a href="<?php echo htmlspecialchars($meeting->MeetingLink ?? '#'); ?>" target="_blank" class="Rectangle2 edit">
                                    <div class="Cancel">Join</div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-meetings">No upcoming consultations available</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Past Medical Consultations Section -->
            <?php if (isset($data['pastBookings']) && is_array($data['pastBookings']) && count($data['pastBookings']) > 0): ?>
            <div class="Group8408">
                <div class="Rectangle51">
                    <div class="YourMeetings">📚 Your Past Consultations</div>
                    <?php foreach ($data['pastBookings'] as $booking): ?>
                        <div class="meeting-card">
                            <div class="Meeting1Date121224Time0000">
                                <span>📅 Date: <?php echo htmlspecialchars(date('F j, Y', strtotime($booking->date))); ?></span>
                                <span>⏰ Time: <?php echo htmlspecialchars(date('h:i A', strtotime($booking->start_time))); ?></span>
                                <?php if (isset($booking->consultant_name)): ?>
                                    <span>👨‍⚕️ With: Dr. <?php echo htmlspecialchars($booking->consultant_name); ?></span>
                                <?php endif; ?>
                                <?php if (isset($booking->specialization)): ?>
                                    <span>🔍 Specialization: <?php echo htmlspecialchars(ucfirst($booking->specialization)); ?></span>
                                <?php endif; ?>
                            </div>
                            <button type="button" class="Rectangle2 edit book-again-btn" data-consultant-id="<?= $booking->consultant_id ?>" data-specialization="<?= $booking->specialization ?>">
                                <div class="Cancel">Book Again</div>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Request Medical Consultation Button -->
            <div class="Group8406">
                <a href="?action=request_meeting&tab=mc" class="RequestAMeeting">+ Request a consultation</a>
                <a href="<?=ROOT?>/Meeting/getPastMedicalMeetings" class="RequestAMeeting" style="background: linear-gradient(145deg, var(--accent-blue), #3700FF); margin-top: 20px; display: inline-block;">
                    <span style="display: inline-block; margin-right: 10px;">📋</span> View Past Consultations
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Medical Practitioner JavaScript
        document.addEventListener('DOMContentLoaded', () => {
            // Specialization button functionality
            const specializationBtns = document.querySelectorAll('.specialization-btn');
            const consultantSelection = document.getElementById('consultant-selection');
            const consultantsList = document.getElementById('consultants-list');
            const calendarSection = document.getElementById('mc-calendar-section');
            const specializationInput = document.getElementById('mc_specialization');
            const mcErrorMessage = document.getElementById('mc-error-message');
            const ROOT = '<?=ROOT?>';
            
            specializationBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Reset previous selection
                    specializationBtns.forEach(b => {
                        b.style.background = 'rgba(255, 255, 255, 0.05)';
                        b.style.borderColor = 'rgba(255, 255, 255, 0.1)';
                        b.style.transform = 'none';
                        // Hide the top border
                        b.querySelector('div').style.opacity = '0';
                        // Reset the icon
                        b.querySelector('span').style.transform = 'none';
                    });
                    
                    // Highlight selected button
                    this.style.background = 'rgba(255, 215, 0, 0.05)';
                    this.style.borderColor = 'var(--accent-yellow)';
                    this.style.transform = 'translateY(-5px)';
                    // Show the top colored border
                    this.querySelector('div').style.opacity = '1';
                    // Bounce the icon slightly
                    this.querySelector('span').style.transform = 'scale(1.1)';
                    
                    const specialization = this.dataset.value;
                    specializationInput.value = specialization;
                    
                    // Clear previous error messages
                    mcErrorMessage.style.opacity = '0';
                    
                    // Show loading indicator in consultant selection area
                    consultantSelection.style.display = 'block';
                    consultantsList.innerHTML = `
                        <div style="grid-column: 1/-1; text-align: center; padding: 40px 20px;">
                            <img src="${ROOT}/assets/images/loading.gif" width="50" height="50" alt="Loading" style="margin-bottom: 15px;">
                            <p style="color: var(--text-secondary); font-size: 16px; margin: 0;">Loading ${specialization} consultants...</p>
                        </div>
                    `;
                    calendarSection.style.display = 'none';
                    
                    // Fetch available consultants
                    fetch(`${ROOT}/Meeting/getMcAvailability?specialization=${specialization}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.consultants && data.consultants.length > 0) {
                                displayConsultants(data.consultants);
                            } else {
                                mcErrorMessage.textContent = data.message || 'No consultants available for this specialization';
                                mcErrorMessage.style.opacity = '1';
                                consultantSelection.style.display = 'none';
                            }
                        })
                        .catch(error => {
                            mcErrorMessage.textContent = `Error: ${error.message}`;
                            mcErrorMessage.style.opacity = '1';
                            consultantSelection.style.display = 'none';
                        });
                });
            });
            
            // Function to display consultant cards
            function displayConsultants(consultants) {
                consultantsList.innerHTML = '';
                
                consultants.forEach(consultant => {
                    const consultantCard = document.createElement('div');
                    consultantCard.className = 'consultant-card';
                    consultantCard.style.background = 'rgba(255, 255, 255, 0.05)';
                    consultantCard.style.borderRadius = '15px';
                    consultantCard.style.padding = '25px';
                    consultantCard.style.cursor = 'pointer';
                    consultantCard.style.transition = 'all 0.3s ease';
                    consultantCard.style.border = '1px solid rgba(255, 255, 255, 0.1)';
                    
                    // Add a subtle gradient background
                    if (consultant.Specialization === 'exercise') {
                        consultantCard.style.background = 'linear-gradient(135deg, rgba(67, 97, 238, 0.05), rgba(58, 12, 163, 0.05))';
                    } else if (consultant.Specialization === 'nutrition') {
                        consultantCard.style.background = 'linear-gradient(135deg, rgba(6, 214, 160, 0.05), rgba(17, 138, 178, 0.05))';
                    } else {
                        consultantCard.style.background = 'linear-gradient(135deg, rgba(255, 215, 0, 0.05), rgba(255, 165, 2, 0.05))';
                    }
                    
                    // Add repeat badge if applicable
                    let repeatBadge = '';
                    if (consultant.is_repeat) {
                        const badgeStyle = consultant.previous_meetings > 3 ? 
                            'background: linear-gradient(135deg, #ff9f43, #ee5253); color: white;' : 
                            'background: linear-gradient(135deg, var(--accent-yellow), #ffa502); color: #000;';
                        
                        repeatBadge = `
                            <div style="position: absolute; top: -10px; right: -10px; ${badgeStyle} padding: 15px; border-radius: 50%; font-size: 12px; font-weight: bold; display: flex; justify-content: center; align-items: center; width: 25px; height: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                                ${consultant.previous_meetings}
                            </div>
                        `;
                    }

                    // Create star rating based on previous meetings
                    let stars = '';
                    if (consultant.is_repeat) {
                        // Higher number of previous meetings = more stars
                        const starCount = Math.min(5, Math.max(1, Math.ceil(consultant.previous_meetings / 2)));
                        for (let i = 0; i < 5; i++) {
                            if (i < starCount) {
                                stars += '<span style="color: var(--accent-yellow);">★</span>';
                            } else {
                                stars += '<span style="color: rgba(255, 255, 255, 0.2);">★</span>';
                            }
                        }
                    }
                    
                    consultantCard.innerHTML = `
                        <div style="position: relative">
                            ${repeatBadge}
                            <div style="font-size: 24px; font-weight: 600; margin-bottom: 10px; color: var(--text-primary);">Dr. ${consultant.UserName}</div>
                            <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                <span style="background: rgba(255, 255, 255, 0.1); padding: 5px 10px; border-radius: 20px; font-size: 12px; color: var(--text-primary);">
                                    ${consultant.Specialization.charAt(0).toUpperCase() + consultant.Specialization.slice(1)}
                                </span>
                                ${consultant.is_repeat ? 
                                    `<span style="margin-left: 10px; font-size: 12px; color: var(--text-secondary);">You've met ${consultant.previous_meetings} time${consultant.previous_meetings > 1 ? 's' : ''}</span>` : 
                                    ''}
                            </div>
                            ${stars ? `<div style="margin-bottom: 15px; font-size: 16px;">${stars}</div>` : ''}
                            <div style="color: var(--text-secondary); margin-bottom: 20px; font-size: 14px; height: 40px;">
                                ${consultant.is_repeat ? 'Previous consultant you\'ve worked with' : 'New consultant available for booking'}
                            </div>
                            <button class="select-consultant-btn" data-consultant-id="${consultant.McID}" style="width: 100%; background: rgba(255, 215, 0, 0.1); border: 1px solid var(--accent-yellow); padding: 12px 15px; border-radius: 10px; color: var(--accent-yellow); cursor: pointer; font-weight: 600; transition: all 0.3s ease;">
                                Select & View Calendar
                            </button>
                        </div>
                    `;
                    
                    consultantsList.appendChild(consultantCard);
                    
                    // Hover effect for card
                    consultantCard.addEventListener('mouseenter', function() {
                        this.style.transform = 'translateY(-5px)';
                        this.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.2)';
                        this.style.borderColor = 'var(--accent-yellow)';
                    });
                    
                    consultantCard.addEventListener('mouseleave', function() {
                        this.style.transform = 'none';
                        this.style.boxShadow = 'none';
                        this.style.borderColor = 'rgba(255, 255, 255, 0.1)';
                    });
                    
                    // Add click event to the select button
                    const selectBtn = consultantCard.querySelector('.select-consultant-btn');
                    selectBtn.addEventListener('click', () => {
                        // Reset all cards
                        document.querySelectorAll('.consultant-card').forEach(card => {
                            card.style.borderColor = 'rgba(255, 255, 255, 0.1)';
                            card.style.transform = 'none';
                            card.style.boxShadow = 'none';
                        });
                        
                        // Highlight selected card
                        consultantCard.style.borderColor = 'var(--accent-yellow)';
                        consultantCard.style.transform = 'translateY(-5px)';
                        consultantCard.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.2)';
                        
                        // Highlight selected button
                        selectBtn.style.background = 'var(--accent-yellow)';
                        selectBtn.style.color = '#000';
                        selectBtn.innerHTML = 'Selected ✓';
                        
                        // Set selected consultant ID
                        const consultantId = consultant.McID;
                        document.getElementById('mc_consultant_id').value = consultantId;
                        
                        // Initialize calendar for this consultant
                        calendarSection.style.display = 'block';
                        calendarSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        initMcCalendar(consultantId);
                    });
                });
            }
            
            // Initialize Medical Consultant Calendar
            function initMcCalendar(consultantId) {
                const calendar = document.getElementById('calendar-days-mc');
                if (!calendar) return;
                
                const timeSlots = document.getElementById('time-slots-mc');
                const meetingDetails = document.getElementById('meeting-details-mc');
                const consultantInfo = document.getElementById('consultant-info');
                const currentMonthElement = document.getElementById('current-month-mc');
                const prevMonthButton = document.getElementById('prev-month-mc');
                const nextMonthButton = document.getElementById('next-month-mc');
                const mcForm = document.getElementById('mc-booking-form');
                const submitButton = document.getElementById('mc-submit-btn');
                const slotIdInput = document.getElementById('mc_slot_id');
                const consultantIdInput = document.getElementById('mc_consultant_id');
                
                let currentDate = new Date();
                let selectedDate = null;
                let selectedTimeSlot = null;
                let consultantAvailability = {};
                
                function renderCalendar(date) {
                    calendar.innerHTML = '';
                    currentMonthElement.textContent = date.toLocaleString('default', { month: 'long', year: 'numeric' });
                    
                    const firstDay = new Date(date.getFullYear(), date.getMonth(), 1);
                    const lastDay = new Date(date.getFullYear(), date.getMonth() + 1, 0);
                    const startingDay = firstDay.getDay();
                    const totalDays = lastDay.getDate();
                    
                    // Add empty days for start of month
                    for (let i = 0; i < startingDay; i++) {
                        const emptyDay = document.createElement('div');
                        emptyDay.className = 'calendar-day disabled';
                        calendar.appendChild(emptyDay);
                    }
                    
                    // Add actual days
                    for (let day = 1; day <= totalDays; day++) {
                        const dayElement = document.createElement('div');
                        dayElement.className = 'calendar-day';
                        dayElement.textContent = day;
                        
                        const dateObj = new Date(date.getFullYear(), date.getMonth(), day, 12, 0, 0);
                        const currentDateString = dateObj.toISOString().split('T')[0];
                        
                        // Check if this date has available slots
                        if (consultantAvailability[currentDateString] && 
                            consultantAvailability[currentDateString].length > 0) {
                            dayElement.classList.add('has-slots');
                        }
                        
                        const today = new Date();
                        today.setHours(0, 0, 0, 0);
                        
                        // Check if this is today's date (same day booking prevention)
                        const isToday = dateObj.getFullYear() === today.getFullYear() &&
                                      dateObj.getMonth() === today.getMonth() &&
                                      dateObj.getDate() === today.getDate();
                        
                        if (dateObj < today) {
                            dayElement.classList.add('disabled');
                        } else {
                            dayElement.addEventListener('click', () => selectDate(currentDateString, dayElement));
                        }
                        calendar.appendChild(dayElement);
                    }
                    
                    // Fetch availability for the current month view
                    fetchMonthAvailability(date.getFullYear(), date.getMonth() + 1);
                }
                
                function fetchMonthAvailability(year, month) {
                    const startDate = new Date(year, month - 1, 1);
                    const endDate = new Date(year, month, 0);
                    
                    const startDateStr = startDate.toISOString().split('T')[0];
                    const endDateStr = endDate.toISOString().split('T')[0];
                    
                    // For each day in the month, check if consultant has slots
                    for (let day = 1; day <= endDate.getDate(); day++) {
                        const dateStr = `${year}-${month.toString().padStart(2, '0')}-${day.toString().padStart(2, '0')}`;
                        checkDateAvailability(dateStr);
                    }
                }
                
                function checkDateAvailability(dateStr) {
                    // Make an API call to check if this date has slots
fetch(`${ROOT}/MedicalConsultant/getTimeSlots?date=${dateStr}&consultant_id=${consultantId}&user_id=<?php echo $_SESSION['USER']->UserID; ?>`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.slots && Array.isArray(data.slots)) {
                                // Filter to get only unbooked slots
                                const availableSlots = data.slots.filter(slot => 
                                    slot && typeof slot === 'object' && slot.is_booked === 0
                                );
                                
                                if (availableSlots.length > 0) {
                                    // Store the availability
                                    consultantAvailability[dateStr] = availableSlots;
                                    
                                    // Update the calendar UI to mark this date
                                    const dayElements = document.querySelectorAll(`#calendar-days-mc .calendar-day`);
                                    dayElements.forEach(element => {
                                        if (element.textContent && !element.classList.contains('disabled')) {
                                            const day = parseInt(element.textContent);
                                            const elementDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
                                            const elementDateStr = elementDate.toISOString().split('T')[0];
                                            
                                            if (elementDateStr === dateStr) {
                                                element.classList.add('has-slots');
                                            }
                                        }
                                    });
                                }
                            }
                        })
                        .catch(error => {
                            console.error(`Error checking availability for ${dateStr}:`, error);
                        });
                }
                
                function selectDate(date, element) {
                    document.querySelectorAll('.calendar-day.selected').forEach(el => el.classList.remove('selected'));
                    element.classList.add('selected');
                    selectedDate = date;
                    selectedTimeSlot = null;
                    submitButton.disabled = true;
                    
                    meetingDetails.style.display = 'none';
                    renderTimeSlots(date);
                }
                
                function renderTimeSlots(date) {
                    timeSlots.style.display = 'grid';
                    timeSlots.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: var(--text-secondary);">Loading available time slots...</p>';
                    
                    // Use the cached slots if available
                    if (consultantAvailability[date] && consultantAvailability[date].length > 0) {
                        console.log('Using cached slots for ' + date + ':', consultantAvailability[date]);
                        displayTimeSlots(consultantAvailability[date]);
                        return;
                    }
                    
                    // Fetch slots for this consultant and date
                    fetch(`${ROOT}/MedicalConsultant/getTimeSlots?date=${date}&consultant_id=${consultantId}`)
                        .then(response => response.json())
                        .then(data => {
                            console.log('API Response for getTimeSlots (' + date + '):', data);
                            if (data.success && data.slots && Array.isArray(data.slots) && data.slots.length > 0) {
                                // Filter to show only unbooked slots
                                const availableSlots = data.slots.filter(slot => 
                                    slot && typeof slot === 'object' && slot.is_booked === 0
                                );
                                console.log('Filtered available slots:', availableSlots);

                                if (availableSlots.length > 0) {
                                    consultantAvailability[date] = availableSlots;
                                    displayTimeSlots(availableSlots);
                                } else {
                                    timeSlots.innerHTML = `<p style="grid-column: 1/-1; text-align: center; color: var(--text-secondary);">No available slots for this date</p>`;
                                }
                            } else {
                                timeSlots.innerHTML = `<p style="grid-column: 1/-1; text-align: center; color: var(--text-secondary);">No available slots for this date ${consultantId} (API success: ${data.success}, slots: ${JSON.stringify(data.slots)})</p>`;
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching time slots:', error);
                            timeSlots.innerHTML = `<p style="grid-column: 1/-1; text-align: center; color: var(--accent-red);">Error fetching slots: ${error.message}</p>`;
                        });
                }
                
                function displayTimeSlots(slots) {
                    if (slots.length === 0) {
                        timeSlots.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: var(--text-secondary);">No available slots for this date</p>';
                        return;
                    }
                    
                    timeSlots.innerHTML = ''; // Clear loading message
                    
                    slots.forEach(slot => {
                        const slotElement = document.createElement('div');
                        slotElement.className = 'time-slot';
                        
                        // Handle case where start_time might be undefined
                        let displayTime = 'No time';
                        if (slot.start_time) {
                            displayTime = typeof slot.start_time === 'string' ? 
                                slot.start_time.substring(0, 5) : 
                                slot.start_time;
                        }
                        
                        slotElement.textContent = displayTime;
                        
                        if (slot.id) {
                            slotElement.dataset.slotId = slot.id;
                        }
                        
                        if (slot.start_time) {
                            slotElement.dataset.startTime = slot.start_time;
                        }
                        
                        slotElement.addEventListener('click', () => selectTimeSlot(slot, slotElement));
                        timeSlots.appendChild(slotElement);
                    });
                }
                
                function selectTimeSlot(slot, element) {
                    document.querySelectorAll('.time-slot.selected').forEach(el => el.classList.remove('selected'));
                    element.classList.add('selected');
                    selectedTimeSlot = slot;
                    
                    if (slot.id) {
                        slotIdInput.value = slot.id;
                    }
                    
                    // Display meeting details
                    meetingDetails.style.display = 'block';
                    
                    // Find consultant name by ID and update info display
                    const consultantInfoContent = document.getElementById('consultant-info-content');
                    consultantInfoContent.innerHTML = '<p style="text-align:center;"><img src="' + ROOT + '/assets/images/loading.gif" width="30" height="30" alt="Loading" /><br>Loading consultant information...</p>';
                    
                    fetch(`${ROOT}/MedicalConsultant/getConsultantInfo?id=${consultantId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                const formattedDate = formatDate(selectedDate);
                                const formattedTime = slot.start_time && typeof slot.start_time === 'string' ? 
                                    slot.start_time.substring(0, 5) : 'No time';
                                
                                // Calculate end time (assuming 30 min appointment)
                                let formattedEndTime = 'Unknown';
                                if (slot.start_time && typeof slot.start_time === 'string') {
                                    const [hours, minutes] = slot.start_time.substring(0, 5).split(':');
                                    if (hours && minutes) {
                                        const endTime = new Date();
                                        endTime.setHours(parseInt(hours), parseInt(minutes) + 30);
                                        formattedEndTime = `${endTime.getHours().toString().padStart(2, '0')}:${endTime.getMinutes().toString().padStart(2, '0')}`;
                                    }
                                }
                                
                                consultantInfoContent.innerHTML = `
                                    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                                        <div style="flex: 1; min-width: 200px;">
                                            <div style="font-weight: 500; margin-bottom: 8px; color: var(--text-secondary);">Consultant</div>
                                            <div style="font-weight: 600; color: var(--text-primary); font-size: 16px;">
                                                <span style="font-size: 18px;">👨‍⚕️</span> Dr. ${data.consultant.UserName}
                                            </div>
                                            <div style="color: var(--accent-yellow); font-size: 14px; margin-top: 3px;">
                                                ${data.consultant.Specialization.charAt(0).toUpperCase() + data.consultant.Specialization.slice(1)} Specialist
                                            </div>
                                        </div>
                                        <div style="flex: 1; min-width: 200px;">
                                            <div style="font-weight: 500; margin-bottom: 8px; color: var(--text-secondary);">Date & Time</div>
                                            <div style="font-weight: 600; color: var(--text-primary); font-size: 16px;">
                                                <span style="font-size: 18px;">📅</span> ${formattedDate}
                                            </div>
                                            <div style="color: var(--text-primary); font-size: 14px; margin-top: 3px;">
                                                <span style="font-size: 16px;">⏰</span> ${formattedTime} - ${formattedEndTime}
                                            </div>
                                        </div>
                                    </div>
                                `;
                            } else {
                                consultantInfoContent.innerHTML = `<p>Error loading consultant information. Please try again.</p>`;
                            }
                        })
                        .catch(error => {
                            consultantInfoContent.innerHTML = `<p>Error: ${error.message}</p>`;
                        });
                    
                    submitButton.disabled = false;
                }
                
                function formatDate(dateString) {
                    const date = new Date(dateString);
                    return date.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
                }
                
                // Initialize calendar
                renderCalendar(currentDate);
                
                // Set up navigation
                prevMonthButton.addEventListener('click', () => {
                    currentDate.setMonth(currentDate.getMonth() - 1);
                    renderCalendar(currentDate);
                });
                
                nextMonthButton.addEventListener('click', () => {
                    currentDate.setMonth(currentDate.getMonth() + 1);
                    renderCalendar(currentDate);
                });
                
                // Form validation
                mcForm.addEventListener('submit', function(event) {
                    if (!selectedDate || !selectedTimeSlot) {
                        event.preventDefault();
                        mcErrorMessage.textContent = 'Please select both date and time';
                        mcErrorMessage.style.opacity = '1';
                    }
                });
            }
            
            // Initialize Book Again functionality if present
            const bookAgainBtns = document.querySelectorAll('.book-again-btn');
            bookAgainBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const consultantId = this.dataset.consultantId;
                    const specialization = this.dataset.specialization;
                    
                    // Redirect to booking form with consultant preselected
                    window.location.href = `?action=request_meeting&tab=mc&consultant_id=${consultantId}&specialization=${specialization}`;
                });
            });
            
            // Handle pre-selected consultant if redirected from "Book Again"
            const urlParams = new URLSearchParams(window.location.search);
            const preselectedConsultantId = urlParams.get('consultant_id');
            const preselectedSpecialization = urlParams.get('specialization');
            
            if (preselectedConsultantId && preselectedSpecialization) {
                // Auto-select the specialization
                specializationBtns.forEach(btn => {
                    if (btn.dataset.value === preselectedSpecialization) {
                        btn.click();
                        
                        // Wait for consultants to load, then select the specific consultant
                        setTimeout(() => {
                            const consultantBtns = document.querySelectorAll('.select-consultant-btn');
                            consultantBtns.forEach(btn => {
                                if (btn.dataset.consultantId === preselectedConsultantId) {
                                    btn.click();
                                }
                            });
                        }, 1000);
                    }
                });
            }
        });
    </script>

<?php require_once __DIR__ . '/../footer.view.php'; ?>
</body>
</html> 