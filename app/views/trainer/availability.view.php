<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer Meetings</title>
    <script src="<?=ROOT?>/assets/js/Trainer/script.js"></script>
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Trainer/meetings.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <?php include 'sidebar.view.php'; ?>
    

    <style>
     :root {
            --dark-bg: #1a1a1a;
            --darker-bg: #141414;
            --card-bg: #242424;
            --border-color: #333;
            --text-primary: #fff;
            --text-secondary: #aaa;
            --accent-color: #4f46e5;
            --accent-hover: #4338ca;
            --success-color: #059669;
            --danger-color: #dc2626;
            --animation-duration: 0.3s;
            --border-radius: 8px;
            --padding-standard: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes scaleIn {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        
        body {
            background-color: var(--dark-bg);
            color: var(--text-primary);
        }
        
        .container {
            padding-top: 80px;
            width: 80%;
            animation: fadeIn var(--animation-duration) ease-out;
        }
        
        .header {
            margin-bottom: 20px;
            animation: slideUp var(--animation-duration) ease-out;
            text-align: center;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .header h2 {
            margin-bottom: 16px;
            color: var(--text-primary);
            font-size: 2.5rem;
            font-weight: 600;
        }

        .header p {
            color: var(--text-secondary);
            line-height: 1.6;
            font-size: 1.1rem;
        }
        
        .main-content {
            
        }
        
        .calendar-container, .availability-container {
            width: 100%;
            max-width: 1000px;
            background: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            border: 1px solid var(--border-color);
            transition: transform 0.2s ease;
            margin: 0 auto;
        }

        .calendar-container:hover, .availability-container:hover {
            transform: translateY(-2px);
        }
        
        .availability-container { padding: var(--padding-standard); }
        
        .availability-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color);
            font-weight: 600;
            background-color: var(--darker-bg);
            border-radius: 12px 12px 0 0;
            color: var(--text-primary);
        }
        
        .availability-list {
            max-height: 600px;
            overflow-y: auto;
            padding: 24px;
            scrollbar-width: thin;
            scrollbar-color: var(--accent-color) var(--card-bg);
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
        }

        .availability-list::-webkit-scrollbar {
            width: 6px;
        }

        .availability-list::-webkit-scrollbar-track {
            background: var(--card-bg);
        }

        .availability-list::-webkit-scrollbar-thumb {
            background-color: var(--accent-color);
            border-radius: 3px;
        }
        
        .time-slot-card {
            border: 1px solid var(--border-color);
            border-left: 4px solid var(--accent-color);
            border-radius: var(--border-radius);
            padding: var(--padding-standard);
            margin-bottom: 12px;
            background: var(--darker-bg);
            transition: all 0.2s ease;
            animation: scaleIn 0.2s ease-out;
            position: relative;
        }

        .time-slot-card:hover {
            transform: translateX(4px);
            border-left-width: 6px;
        }
        
        .time-slot-card .time-info {
            margin-bottom: 5px;
            color: var(--text-secondary);
        }
        
        .time-slot-card .date {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 1.1em;
        }
        
        .delete-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            background-color: transparent;
            border: 1px solid var(--danger-color);
            color: var(--danger-color);
            border-radius: 6px;
            padding: 6px 12px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.2s ease;
        }
        
        .delete-btn:hover {
            background-color: var(--danger-color);
            color: var(--text-primary);
            transform: scale(1.05);
        }
        
        .empty-message {
            color: var(--text-secondary);
            text-align: center;
            padding: 20px;
        }
        
        .calendar {
            width: 100%;
        }
        
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .calendar-nav {
            display: flex;
            gap: 12px;
        }
        
        .calendar-nav button {
            background: var(--accent-color);
            color: var(--text-primary);
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .calendar-nav button:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
        }
        
        .calendar-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .calendar-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 4px;
        }
        
        .calendar-table th, .calendar-table td {
            background-color: var(--darker-bg);
            border-radius: var(--border-radius);
            text-align: center;
        }
        
        .calendar-table th {
            padding: var(--padding-standard);
            color: var(--text-secondary);
            font-weight: 500;
        }
        
        .calendar-table td {
            height: 100px;
            padding: var(--padding-standard);
            border: 1px solid var(--border-color);
            vertical-align: top;
            transition: all 0.2s ease;
        }
        
        .calendar-table td.inactive {
            background-color: var(--dark-bg);
            color: var(--text-secondary);
            opacity: 0.5;
        }
        
        .calendar-table td.past-date {
            background-color: var(--dark-bg);
            color: var(--text-secondary);
            cursor: not-allowed;
            opacity: 0.5;
        }
        
        .calendar-table td.today {
            background-color: var(--accent-color);
            color: var(--text-primary);
            border: none;
        }

        .calendar-table td.today .calendar-date {
            color: var(--text-primary);
        }
        
        .calendar-date {
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
            color: var(--text-secondary);
        }
        
        .calendar-table td:hover:not(.past-date):not(.inactive) {
            background-color: var(--accent-color);
            transform: translateY(-2px);
            cursor: pointer;
        }

        .calendar-table td:hover:not(.past-date):not(.inactive) .calendar-date {
            color: var(--text-primary);
        }
        
        .event {
            font-size: 11px;
            background-color: var(--accent-color);
            color: var(--text-primary);
            padding: 4px 8px;
            border-radius: 4px;
            margin-bottom: 4px;
            cursor: pointer;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .event:hover {
            transform: translateX(2px);
        }
        
        .event.booked {
            background-color: var(--success-color);
        }
        
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            backdrop-filter: blur(4px);
            animation: fadeIn 0.2s ease-out;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: var(--card-bg);
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            z-index: 1001;
            width: 400px;
            border: 1px solid var(--border-color);
            animation: scaleIn 0.3s ease-out;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .close-modal {
            background: transparent;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--text-secondary);
            transition: all 0.2s ease;
        }

        .close-modal:hover {
            color: var(--text-primary);
            transform: rotate(90deg);
        }
        
        .modal-body {
            margin-bottom: 24px;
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
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--darker-bg);
            color: var(--text-primary);
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.1);
        }
        
        .error-message {
            display: none;
            color: var(--danger-color);
            background-color: rgba(220, 38, 38, 0.1);
            border: 1px solid var(--danger-color);
            padding: 12px;
            border-radius: 8px;
            margin-top: 12px;
            animation: scaleIn 0.2s ease-out;
        }
        
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            border: none;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-primary {
            background-color: var(--accent-color);
            color: var(--text-primary);
        }
        
        .btn-primary:hover {
            background-color: var(--accent-hover);
        }
        
        .btn-secondary {
            background-color: var(--darker-bg);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }
        
        .btn-secondary:hover {
            background-color: var(--dark-bg);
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
            background-color: var(--darker-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            animation: scaleIn 0.2s ease-out;
        }
        
        .time-option {
            padding: 10px 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            color: var(--text-secondary);
        }
        
        .time-option:hover {
            background-color: var(--accent-color);
            color: var(--text-primary);
        }
        
        .server-error {
            margin-top: 15px;
            padding: 15px;
            background-color: rgba(220, 38, 38, 0.1);
            border: 1px solid var(--danger-color);
            color: var(--danger-color);
            border-radius: 8px;
            display: none;
            animation: scaleIn 0.2s ease-out;
        }
        
        @media (max-width: 1000px) {
            .container {
                padding: 20px;
            }
            
            .calendar-container,
            .availability-container {
                max-width: 100%;
            }
            
            .availability-list {
                grid-template-columns: 1fr;
            }
            
            .header h2 {
                font-size: 2rem;
            }
        }   
    </style>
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
    <!-- Add this script to ensure the "no meetings" message is displayed correctly -->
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
            
            initializeTimePicker(startTimeInput, startTimeDropdown, endTimeInput);
            initializeTimePicker(endTimeInput, endTimeDropdown, null);
            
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
        function initializeTimePicker(inputEl, dropdownEl, endTimeInput = null) {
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
            
            fetch('<?= ROOT ?>/availability/add', {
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
            
            fetch('<?= ROOT ?>/availability/delete', {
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
            
            fetch(`<?= ROOT ?>/availability/getForRange?start_date=${start}&end_date=${end}`)
            .then(response => response.json())
            .then(result => {
                if (result.success && result.data.length > 0) {
                    availabilities = result.data;
                    renderCalendar();
                }
            })
            .catch(error => {
                calendarError.textContent = 'Failed to load availabilities.';
                calendarError.style.display = 'block';
                console.error('Load error:', error);
            });
        }
        
        function addToAvailabilityList(availability) {
            const date = new Date(availability.date);
            const displayDate = formatDateDisplay(date);
            const startTime = formatTimeDisplay(availability.start_time);
            const endTime = formatTimeDisplay(availability.end_time);
            
            const card = document.createElement('div');
            card.className = 'time-slot-card';
            card.setAttribute('data-id', availability.id);
            card.innerHTML = `
                <div class="time-info">
                    <span class="date">${displayDate}</span><br>
                    ${startTime} - ${endTime}
                </div>
                <button class="delete-btn" data-id="${availability.id}">Remove</button>
            `;
            
            const emptyMessage = availabilityList.querySelector('.empty-message');
            if (emptyMessage) availabilityList.innerHTML = '';
            availabilityList.prepend(card);
        }
        
        function formatDateForDatabase(date) {
            const year = date.getFullYear();
            const month = (date.getMonth() + 1).toString().padStart(2, '0');
            const day = date.getDate().toString().padStart(2, '0');
            return `${year}-${month}-${day}`;
        }
        
        function formatDateDisplay(date) {
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }
        
        function formatTimeDisplay(time) {
            const [hour, minute] = time.split(':');
            const hourNum = parseInt(hour);
            const ampm = hourNum >= 12 ? 'PM' : 'AM';
            const hour12 = hourNum % 12 || 12;
            return `${hour12}:${minute} ${ampm}`;
        } 
    </script>
</body>
</html>