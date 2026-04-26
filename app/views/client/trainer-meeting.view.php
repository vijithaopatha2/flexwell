<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/home.css" />
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Client/consultation.css">
    <title>Trainer Meeting</title>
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
        #error-message {
            color: var(--accent-red);
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/../header.view.php'; ?>

    <!-- Tab Switcher -->
    <div class="switcher-container">
        <div class="switcher">
            <div class="switcher-bg"></div>
            <div class="switcher-slider"></div>
            <a href="<?=ROOT?>/meeting" class="switcher-option option-left">Trainer</a>
            <a href="<?=ROOT?>/meeting?tab=mc" class="switcher-option option-right">Medical Consultant</a>
        </div>
    </div>


    <!-- Trainer Content -->
    <div id="trainer-content">
        <?php if ($data['show_new_meeting']): ?>
            <!-- New Meeting Form -->
            <div class="Group8409">
                <div class="calendar-container">
                    <div class="NewMeeting">📅 Schedule New Meeting</div>
                    <form id="meetingForm" action="<?=ROOT?>/Meeting/insertMeeting" method="POST">
                        <div class="calendar">
                            <div class="calendar-header">
                                <h2 id="current-month" style="margin: 0; color: var(--text-primary);"></h2>
                                <div class="calendar-nav">
                                    <button type="button" id="prev-month">Previous</button>
                                    <button type="button" id="next-month">Next</button>
                                </div>
                            </div>
                            <div class="weekday-labels">
                                <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                            </div>
                            <div class="calendar-grid" id="calendar-days"></div>
                        </div>
                        <div id="time-slots" class="time-slots" style="display: none;"></div>
                        <div id="meeting-details" class="meeting-details" style="display: none;">
                            <div class="form-group">
                                <label for="title">Meeting Title:</label>
                                <input type="text" id="title" name="title" required placeholder="Enter a title for your meeting">
                            </div>
                            <div class="form-group">
                                <label for="description">Description (optional):</label>
                                <textarea id="description" name="description" rows="3" placeholder="Describe what you'd like to discuss"></textarea>
                            </div>
                            <div id="trainer-info" class="trainer-info"></div>
                        </div>
                        <input type="hidden" name="slot_id" id="slot_id">
                        <input type="hidden" name="trainer_id" id="trainer_id">
                        <input type="hidden" name="with" id="with_value" value="Trainer">
                        <button type="submit" class="request-button" disabled>Request Meeting</button>
                        <p id="error-message"></p>
                    </form>
                </div>
            </div>
        <?php elseif ($data['show_update_meeting']): ?>
            <!-- Update Meeting Form -->
            <div class="Group8409">
                <div class="calendar-container">
                    <div class="NewMeeting">🔄 Update Meeting</div>
                    <form id="meetingForm" action="<?=ROOT?>/Meeting/update" method="POST">
                        <div class="calendar">
                            <div class="calendar-header">
                                <h2 id="current-month" style="margin: 0; color: var(--text-primary);"></h2>
                                <div class="calendar-nav">
                                    <button type="button" id="prev-month">Previous</button>
                                    <button type="button" id="next-month">Next</button>
                                </div>
                            </div>
                            <div class="weekday-labels">
                                <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                            </div>
                            <div class="calendar-grid" id="calendar-days"></div>
                        </div>
                        <div id="time-slots" class="time-slots" style="display: none;"></div>
                        <div id="meeting-details" class="meeting-details" style="display: none;">
                            <div id="trainer-info" class="trainer-info"></div>
                        </div>
                        <input type="hidden" name="meeting_id" value="<?= $data['meeting']->Meeting_Id ?>">
                        <input type="hidden" name="meeting_date" id="meeting_date">
                        <input type="hidden" name="meeting_time" id="meeting_time">
                        <input type="hidden" name="slot_id" id="slot_id">
                        <input type="hidden" name="trainer_id" id="trainer_id">
                        <input type="hidden" name="with" id="with_value" value="Trainer">
                        <button type="submit" class="update-button" disabled>Update Meeting</button>
                        <p id="error-message"></p>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <!-- Meeting List View -->
            <?php 
            $trainerMeetings = isset($data['trainer_meetings']) && is_array($data['trainer_meetings']) ? $data['trainer_meetings'] : [];
            $trainerApprovedMeetings = isset($data['trainer_approved_meetings']) && is_array($data['trainer_approved_meetings']) ? $data['trainer_approved_meetings'] : [];
            ?>
            <!-- Meeting Requests Section -->
            <div class="Group8408">
                <div class="Rectangle51">
                    <div class="YourMeetings">📋 Your Meeting Requests</div>
                    <?php if (count($trainerMeetings) > 0): ?>
                        <?php foreach ($trainerMeetings as $meeting): ?>
                            <div class="meeting-card">
                                <div class="Meeting1Date121224Time0000">
                                    <span>📅 Date: <?php echo htmlspecialchars($meeting->Date); ?></span>
                                    <span>⏰ Time: <?php echo htmlspecialchars($meeting->Time); ?></span>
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
                    <?php else: ?>
                        <div class="no-meetings">No requests available</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Approved Meetings Section -->
            <div class="Group8408">
                <div class="Rectangle51">
                    <div class="YourMeetings">🗓️ Your Meetings</div>
                    <?php if (count($trainerApprovedMeetings) > 0): ?>
                        <?php foreach ($trainerApprovedMeetings as $meeting): ?>
                            <div class="meeting-card">
                                <div class="Meeting1Date121224Time0000">
                                    <span>📅 Date: <?php echo htmlspecialchars($meeting->Date); ?></span>
                                    <span>⏰ Time: <?php echo htmlspecialchars($meeting->Time); ?></span>
                                    <?php if (isset($meeting->ClientName)): ?>
                                        <span>👤 With: <?php echo htmlspecialchars($meeting->ClientName); ?></span>
                                    <?php endif; ?>
                                </div>
                                <form action="<?=ROOT?>/Meeting/cancelMeeting2/<?= $meeting->Meeting_Id ?>" method="POST" style="display: inline-block; margin-right: 10px;">
                                    <button type="submit" class="Rectangle2 cancel">
                                        <div class="Cancel">Cancel</div>
                                    </button>
                                </form>
                                <a href="<?php echo htmlspecialchars($meeting->MeetingLink); ?>" target="_blank" class="Rectangle2 edit">
                                    <div class="Cancel">Join</div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-meetings">No meetings available</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Request Meeting Button -->
            <div class="Group8406">
                <a href="?action=request_meeting" class="RequestAMeeting">+ Request a meeting</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Trainer Calendar Functionality
        document.addEventListener('DOMContentLoaded', () => {
            initCalendar('calendar-days', 'current-month', 'prev-month', 'next-month', 
                'time-slots', 'meeting-details', 'trainer-info', 'meetingForm', 
                'slot_id', 'trainer_id', 'error-message');
        });

        // Reusable Calendar Functionality
        function initCalendar(calendarId, monthElId, prevMonthId, nextMonthId, 
                              timeSlotsId, meetingDetailsId, trainerInfoId, formId, slotIdField, trainerIdField, errorMsgId) {
            const ROOT = '<?=ROOT?>';
            const calendar = document.getElementById(calendarId);
            
            // Only initialize if element exists on the page
            if (!calendar) return;
            
            const timeSlots = document.getElementById(timeSlotsId);
            const meetingDetails = document.getElementById(meetingDetailsId);
            const trainerInfo = document.getElementById(trainerInfoId);
            const currentMonthElement = document.getElementById(monthElId);
            const prevMonthButton = document.getElementById(prevMonthId);
            const nextMonthButton = document.getElementById(nextMonthId);
            const meetingForm = document.getElementById(formId);
            const submitButton = meetingForm.querySelector('button[type="submit"]');
            const slotIdInput = document.getElementById(slotIdField);
            const trainerIdInput = document.getElementById(trainerIdField);
            const errorMessage = document.getElementById(errorMsgId);
            
            let currentDate = new Date();
            let selectedDate = null;
            let selectedTimeSlot = null;
            
            // Will be populated from AJAX for new meeting or from PHP for existing
            const trainerAvailability = <?= json_encode($trainer_availability ?? []) ?>;
            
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
                    
                    if (trainerAvailability[currentDateString]) {
                        dayElement.classList.add('has-slots');
                    }
                    
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    
                    if (dateObj < today) {
                        dayElement.classList.add('disabled');
                    } else {
                        dayElement.addEventListener('click', () => selectDate(currentDateString, dayElement));
                    }
                    calendar.appendChild(dayElement);
                }
            }
            
            function selectDate(date, element) {
                document.querySelectorAll('.calendar-day.selected').forEach(el => el.classList.remove('selected'));
                element.classList.add('selected');
                selectedDate = date;
                selectedTimeSlot = null;
                submitButton.disabled = true;
                
                if (meetingDetails) {
                    meetingDetails.style.display = 'none';
                }
                
                // For update meeting form
                if (meetingForm.elements['meeting_date']) {
                    meetingForm.elements['meeting_date'].value = date;
                }
                
                renderTimeSlots(date);
            }
            
            function renderTimeSlots(date) {
                timeSlots.style.display = 'grid';
                timeSlots.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: var(--text-secondary);">Loading available time slots...</p>';
                
                console.log(`Fetching time slots for date: ${date} and consultant: ${trainerIdInput.value}`);
                
                // Fetch slots for this consultant and date
                fetch(`${ROOT}/Meeting/getAvailableSlots?date=${date}`)
                    .then(response => {
                        console.log("Response status:", response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log("API response:", data);
                        
                        if (data.success && data.slots && Array.isArray(data.slots)) {
                            // Filter to show only unbooked slots if is_booked property exists
                            const availableSlots = data.slots.filter(slot => {
                                // Log each slot for debugging
                                console.log("Checking slot:", slot);
                                // If is_booked property doesn't exist, assume slot is available
                                return slot && typeof slot === 'object' && 
                                       (slot.is_booked === undefined || slot.is_booked === 0);
                            });
                            
                            console.log("Available slots:", availableSlots);
                            
                            if (availableSlots.length > 0) {
                                trainerAvailability[date] = availableSlots;
                                displayTimeSlots(availableSlots);
                            } else {
                                timeSlots.innerHTML = `<p style="grid-column: 1/-1; text-align: center; color: var(--text-secondary);">No available slots for this date</p>`;
                            }
                        } else {
                            timeSlots.innerHTML = `<p style="grid-column: 1/-1; text-align: center; color: var(--text-secondary);">No available slots for this date</p>`;
                            console.warn("Invalid response format:", data);
                        }
                    })
                    .catch(error => {
                        timeSlots.innerHTML = `<p style="grid-column: 1/-1; text-align: center; color: var(--accent-red);">Error: ${error.message}</p>`;
                        console.error("Fetch error:", error);
                    });
            }
            
            function displayTimeSlots(slots) {
                if (slots.length === 0) {
                    timeSlots.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: var(--text-secondary);">No available slots for this date</p>';
                    return;
                }
                
                // Clear existing content
                timeSlots.innerHTML = '';
                const fragment = document.createDocumentFragment();
                
                slots.forEach(slot => {
                    // Debug the slot data
                    console.log("Processing slot:", slot);
                    
                    // Skip slots with missing required data
                    if (!slot || typeof slot !== 'object') {
                        console.error("Invalid slot data:", slot);
                        return;
                    }
                    
                    const slotElement = document.createElement('div');
                    slotElement.className = 'time-slot';
                    
                    // Use slot.time instead of slot.start_time
                    let displayTime = 'No time';
                    if (slot.time) {
                        displayTime = typeof slot.time === 'string' ? 
                            slot.time.substring(0, 5) : 
                            slot.time;
                    }
                    
                    slotElement.textContent = displayTime;
                    
                    // Ensure slot.id exists
                    if (slot.id) {
                        slotElement.dataset.slotId = slot.id;
                    }
                    
                    if (slot.time) {
                        slotElement.dataset.startTime = slot.time;
                    }
                    
                    slotElement.addEventListener('click', () => selectTimeSlot(slot, slotElement));
                    fragment.appendChild(slotElement);
                });
                
                timeSlots.appendChild(fragment);
            }
            
            function selectTimeSlot(slot, element) {
                document.querySelectorAll('.time-slot.selected').forEach(el => el.classList.remove('selected'));
                element.classList.add('selected');
                selectedTimeSlot = slot;
                
                // Set meeting_time for both new and update forms
                if (meetingForm.elements['meeting_time']) {
                    meetingForm.elements['meeting_time'].value = slot.time;
                }
                
                // For new meeting form only
                if (slotIdInput && trainerIdInput) {
                    slotIdInput.value = slot.id;
                    trainerIdInput.value = slot.trainer_id;
                    
                    if (meetingDetails && trainerInfo) {
                        meetingDetails.style.display = 'block';
                        trainerInfo.innerHTML = `<strong>Trainer:</strong> ${slot.trainer_name}<br><strong>Date:</strong> ${formatDate(selectedDate)}<br><strong>Time:</strong> ${slot.time}`;
                    }
                }
                
                // For update meeting form
                const updateSlotIdInput = meetingForm.querySelector('input[name="slot_id"]');
                if (updateSlotIdInput) {
                    updateSlotIdInput.value = slot.id;
                }
                
                submitButton.disabled = false;
            }
            
            function formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            }
            
            // Initialize calendar
            renderCalendar(currentDate);
            
            // Set up navigation
            if (prevMonthButton && nextMonthButton) {
                prevMonthButton.addEventListener('click', () => {
                    currentDate.setMonth(currentDate.getMonth() - 1);
                    renderCalendar(currentDate);
                });
                
                nextMonthButton.addEventListener('click', () => {
                    currentDate.setMonth(currentDate.getMonth() + 1);
                    renderCalendar(currentDate);
                });
            }
            
            // Form validation
            if (meetingForm) {
                meetingForm.addEventListener('submit', function(event) {
                    if (!selectedDate || !selectedTimeSlot) {
                        event.preventDefault();
                        errorMessage.textContent = 'Please select both date and time';
                        errorMessage.style.opacity = '1';
                    }
                });
            }
        }
    </script>

<?php require_once __DIR__ . '/../footer.view.php'; ?>
</body>
</html> 