let currentWeekOffset = 0;
let selectedDate = null;
let selectedTime = null;

// Define manually colored slots
const manuallyColoredSlots = {
  // Week 1 (Nov 18-24)
  "2024-11-18": ["08:00:00", "09:00:00", "10:00:00"],
  "2024-11-19": ["14:00:00", "15:00:00"],
  "2024-11-20": ["16:00:00", "17:00:00"],
};

function getStartOfWeek() {
  const startDate = new Date();
  startDate.setDate(startDate.getDate() + currentWeekOffset * 7);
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
  const startStr = startDate.toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric",
  });
  const endStr = endDate.toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric",
  });

  // Update the date range text
  const dateRangeElement = document.getElementById("dateRange");
  if (dateRangeElement) {
    dateRangeElement.textContent = `${startStr} - ${endStr}`;
  }

  // Update column headers
  updateColumnDates(startDate);
}

function updateColumnDates(startDate) {
  const columns = document.querySelectorAll(".day-column");
  columns.forEach((column, index) => {
    const date = new Date(startDate);
    date.setDate(date.getDate() + index);

    // Update the header with day and date
    const header = column.querySelector(".date-header");
    if (header) {
      const dateStr = date.toLocaleDateString("en-US", {
        weekday: "short",
        month: "short",
        day: "numeric",
      });
      header.textContent = dateStr;
    }

    // Store the date in data attribute for reference
    column.setAttribute("data-date", date.toISOString().split("T")[0]);

    // Update manual coloring for this column
    updateColumnColors(column, date);
  });
}

function addTimeSlot(event) {
  event.preventDefault();

  const formData = {
    date: document.getElementById("slot_date").value,
    time: document.getElementById("slot_time").value,
  };

  // Simulate successful addition
  const data = {
    success: true,
    message: "Time slot added successfully",
    id: Math.floor(Math.random() * 1000) + 100,
  };

  if (data.success) {
    hideAddSlotForm();

    // Add the new slot to our hardcoded data
    const newSlot = {
      id: data.id,
      start_time: formData.time + ":00",
    };

    // Update the UI
    const updatedData = { ...manuallyColoredSlots };
    if (!updatedData[formData.date]) {
      updatedData[formData.date] = [];
    }
    updatedData[formData.date].push(newSlot.start_time);

    loadAvailability();
  } else {
    alert(data.message || "Error adding time slot");
  }
}

function updateColumnColors(column, date) {
  const dateStr = date.toISOString().split("T")[0];
  const timeCells = column.querySelectorAll(".time-cell");

  timeCells.forEach((cell) => {
    const time = cell.getAttribute("data-time");
    const isManuallyColored = manuallyColoredSlots[dateStr]?.includes(time);
    cell.classList.toggle("manually-colored", isManuallyColored);
  });
}

function loadAvailability() {
  const startDate = getStartOfWeek();

  // Hardcoded availability data
  const data = {
    "2024-11-18": [
      { id: 1, start_time: "08:00:00" },
      { id: 2, start_time: "09:00:00" },
      { id: 3, start_time: "10:00:00" },
    ],
    "2024-11-19": [
      { id: 4, start_time: "14:00:00" },
      { id: 5, start_time: "15:00:00" },
    ],
    "2024-11-20": [
      { id: 6, start_time: "16:00:00" },
      { id: 7, start_time: "17:00:00" },
    ],
    "2024-11-25": [
      { id: 8, start_time: "13:00:00" },
      { id: 9, start_time: "14:00:00" },
    ],
  };

  updateAvailabilityUI(data);
}

function changeWeek(direction) {
  currentWeekOffset += direction;
  updateDateRange();
  loadAvailability();
}

function updateAvailabilityUI(data) {
  // Clear existing availability markers
  document.querySelectorAll(".time-cell").forEach((cell) => {
    cell.classList.remove("available");
    const deleteBtn = cell.querySelector(".delete-slot");
    if (deleteBtn) {
      deleteBtn.remove();
    }
  });

  // Add new availability markers
  Object.entries(data).forEach(([date, slots]) => {
    const column = document.querySelector(`.day-column[data-date="${date}"]`);
    if (!column) return;

    slots.forEach((slot) => {
      const cell = column.querySelector(
        `.time-cell[data-time="${slot.start_time}"]`
      );
      if (!cell) return;

      cell.classList.add("available");

      // Add delete button
      const deleteBtn = document.createElement("button");
      deleteBtn.className = "delete-slot";
      deleteBtn.innerHTML = "×";
      deleteBtn.onclick = (e) => deleteTimeSlot(e, slot.id);
      cell.appendChild(deleteBtn);
    });
  });
}

// Modal functions
function handleTimeSlotClick(cell) {
  const modal = document.getElementById("addSlotModal");
  const dateInput = document.getElementById("slot_date");
  const timeInput = document.getElementById("slot_time");

  const date = cell.closest(".day-column").dataset.date;
  const time = cell.dataset.time;

  if (dateInput && timeInput) {
    dateInput.value = date;
    timeInput.value = time.substring(0, 5); // Convert "HH:MM:SS" to "HH:MM"
    showAddSlotForm();
  }
}

function showAddSlotForm() {
  const modal = document.getElementById("addSlotModal");
  if (modal) {
    modal.style.display = "block";
  }
}

function hideAddSlotForm() {
  const modal = document.getElementById("addSlotModal");
  if (modal) {
    modal.style.display = "none";
  }
  selectedDate = null;
  selectedTime = null;
}

// Initialize
document.addEventListener("DOMContentLoaded", () => {
  updateDateRange();
  loadAvailability();

  // Add event listeners for modal
  const addSlotForm = document.getElementById("addSlotForm");
  if (addSlotForm) {
    addSlotForm.addEventListener("submit", addTimeSlot);
  }

  const closeButton = document.querySelector(".close-modal");
  if (closeButton) {
    closeButton.addEventListener("click", hideAddSlotForm);
  }

  // Close modal when clicking outside
  window.onclick = function (event) {
    const modal = document.getElementById("addSlotModal");
    if (event.target === modal) {
      hideAddSlotForm();
    }
  };
});

function deleteTimeSlot(event, slotId) {
  event.stopPropagation();

  if (!confirm("Are you sure you want to delete this time slot?")) {
    return;
  }

  // Simulate successful deletion
  const data = {
    success: true,
    message: "Time slot deleted successfully",
  };

  if (data.success) {
    loadAvailability();
  } else {
    alert(data.message || "Error deleting time slot");
  }
}
