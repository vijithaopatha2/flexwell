let currentWeekOffset = 0;
let selectedSlot = null;

function getStartOfWeek() {
    const startDate = new Date();
    startDate.setDate(startDate.getDate() + (currentWeekOffset * 7));
    // Set to Monday of the current week
    const day = startDate.getDay();
    const diff = startDate.getDate() - day + (day === 0 ? -6 : 1);
    startDate.setDate(diff);
    return startDate;
}

function updateDateRange() {
    const startDate = getStartOfWeek();
    const endDate = new Date(startDate);
    endDate.setDate(endDate.getDate() + 6);

    // Format dates
    const startStr = startDate.toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric',
        year: 'numeric'
    });
    const endStr = endDate.toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric',
        year: 'numeric'
    });

    // Update the date range text
    const dateRangeElement = document.getElementById('dateRange');
    if (dateRangeElement) {
        dateRangeElement.textContent = `${startStr} - ${endStr}`;
    }

    // Update column headers
    updateColumnDates(startDate);
}

function updateColumnDates(startDate) {
    const columns = document.querySelectorAll('.day-column');
    columns.forEach((column, index) => {
        const date = new Date(startDate);
        date.setDate(date.getDate() + index);
        
        // Update the header with day and date
        const header = column.querySelector('.date-header');
        if (header) {
            const dateStr = date.toLocaleDateString('en-US', { 
                weekday: 'short', 
                month: 'short', 
                day: 'numeric' 
            });
            header.textContent = dateStr;
        }

        // Store the date in data attribute for reference
        column.setAttribute('data-date', date.toISOString().split('T')[0]);
    });
}

function loadTrainerAvailability() {
    const startDate = getStartOfWeek();
    const startDateStr = startDate.toISOString().split('T')[0];
    
    // Fetch trainer availability data from server
    fetch(`${ROOT}/availability/getTrainerSlots?start=${startDateStr}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateAvailabilityUI(data.slots);
            } else {
                alert(data.message || 'Error loading trainer availability');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while loading trainer availability data');
        });
}

function changeWeek(direction) {
    currentWeekOffset += direction;
    updateDateRange();
    loadTrainerAvailability();
}

function updateAvailabilityUI(slots) {
    // Clear existing availability markers
    document.querySelectorAll('.time-cell').forEach(cell => {
        cell.classList.remove('available');
        cell.removeAttribute('data-slot-id');
        cell.removeAttribute('data-trainer-name');
    });

    // Group slots by date
    const slotsByDate = {};
    slots.forEach(slot => {
        if (!slotsByDate[slot.date]) {
            slotsByDate[slot.date] = [];
        }
        slotsByDate[slot.date].push(slot);
    });

    // Add new availability markers
    Object.entries(slotsByDate).forEach(([date, dateSlots]) => {
        const column = document.querySelector(`.day-column[data-date="${date}"]`);
        if (!column) return;

        dateSlots.forEach(slot => {
            const cell = column.querySelector(`.time-cell[data-time="${slot.start_time}"]`);
            if (!cell) return;

            cell.classList.add('available');
            cell.setAttribute('data-slot-id', slot.id);
            cell.setAttribute('data-trainer-name', slot.trainer_name);
            cell.setAttribute('title', `Available with ${slot.trainer_name}`);
            
            // Make cell clickable for selection
            cell.onclick = () => selectTimeSlot(cell, slot);
        });
    });
}

function selectTimeSlot(cell, slot) {
    // Remove previous selection
    document.querySelectorAll('.time-cell.selected').forEach(selectedCell => {
        selectedCell.classList.remove('selected');
    });
    
    // Add selection to this cell
    cell.classList.add('selected');
    
    // Store selected slot
    selectedSlot = {
        id: slot.id,
        date: slot.date,
        start_time: slot.start_time,
        end_time: slot.end_time,
        trainer_name: slot.trainer_name,
        trainer_id: slot.trainer_id
    };
    
    // Update selection info
    updateSelectionInfo();
}

function updateSelectionInfo() {
    const selectionInfo = document.getElementById('selectionInfo');
    if (!selectionInfo) return;
    
    if (selectedSlot) {
        // Format date and time for display
        const date = new Date(selectedSlot.date);
        const formattedDate = date.toLocaleDateString('en-US', { 
            weekday: 'long', 
            month: 'long', 
            day: 'numeric',
            year: 'numeric'
        });
        
        const startTime = selectedSlot.start_time.substring(0, 5);
        const endTime = selectedSlot.end_time.substring(0, 5);
        
        selectionInfo.innerHTML = `
            <div class="selection-details">
                <p><strong>Selected Time:</strong> ${formattedDate}, ${startTime} - ${endTime}</p>
                <p><strong>Trainer:</strong> ${selectedSlot.trainer_name}</p>
            </div>
            <button id="requestMeetingBtn" class="request-btn">Request Meeting</button>
        `;
        
        // Add event listener to request button
        const requestBtn = document.getElementById('requestMeetingBtn');
        if (requestBtn) {
            requestBtn.onclick = requestMeeting;
        }
    } else {
        selectionInfo.innerHTML = '<p>Please select an available time slot</p>';
    }
}

function requestMeeting() {
    if (!selectedSlot) {
        alert('Please select a time slot first');
        return;
    }
    
    // Get meeting details from form
    const meetingTitle = document.getElementById('meetingTitle').value;
    const meetingDescription = document.getElementById('meetingDescription').value;
    
    if (!meetingTitle) {
        alert('Please enter a meeting title');
        return;
    }
    
    // Prepare request data
    const requestData = {
        slot_id: selectedSlot.id,
        trainer_id: selectedSlot.trainer_id,
        title: meetingTitle,
        description: meetingDescription
    };
    
    // Send request to server
    fetch(`${ROOT}/meeting/request`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(requestData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Meeting request sent successfully!');
            // Redirect to meetings page or clear form
            window.location.href = `${ROOT}/meeting`;
        } else {
            alert(data.message || 'Error requesting meeting');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while requesting the meeting');
    });
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    updateDateRange();
    loadTrainerAvailability();

    // Add event listeners for navigation
    const prevWeekBtn = document.querySelector('.prev-week-btn');
    if (prevWeekBtn) {
        prevWeekBtn.addEventListener('click', () => changeWeek(-1));
    }
    
    const nextWeekBtn = document.querySelector('.next-week-btn');
    if (nextWeekBtn) {
        nextWeekBtn.addEventListener('click', () => changeWeek(1));
    }
}); 