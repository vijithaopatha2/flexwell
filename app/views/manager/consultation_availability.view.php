<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Manager/nav.css">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Manager/consultation_availability.css">
    <title>Document</title>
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
            <li><a href="<?= ROOT ?>//Manager/join_request">Join requests</a></li>
            <li><a href="<?= ROOT ?>/Manager/meeting_request">Meetings</a></li>
            <li><a href="<?= ROOT ?>/Manager/consultation_request">Consultations</a></li>
            <li><a href="<?= ROOT ?>/Manager/orders">Orders</a></li>
            <li><a href="<?=ROOT?>/Manager/Reports">Reports</a></li>
        </ul>
        <div class="sidebar-foot">
            <a href="<?= ROOT ?>/Manager/managerprofile" class="profile-link">
                <img src="<?= ROOT ?>/assets/images/profile_img.png" alt="profile" class="profile">
                <!-- <h3><?= htmlspecialchars($UserName) ?></h3> -->
            </a>
            <form action="<?= ROOT ?>/Logout" method="POST">
                <button type="submit" style="background: none; border: none; padding: 0;">
                    <img src="<?= ROOT ?>/assets/images/logout.png" alt="logout" class="logout">
                </button>
            </form>
        </div>
    </div>
    <button class="toggle-btn" id="toggle-btn">&#x25C0;</button>

    <!-- content start -->
    <div class="main-content" id="main-content">
        <div class="form-container">
            <h2>Schedule a Consultation</h2>
            <form id="meeting-form">
                <div class="form-group">
                    <label for="client-name">Client Name</label>
                    <input type="text" id="client-name" name="clientName" required>
                </div>
                <div class="form-group">
                    <label for="consultant-name">Medical Consultant Name</label>
                    <input type="text" id="consultant-name" name="consultantName" required>
                </div>
                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" required>
                </div>
                <div class="form-group">
                    <label for="time">Time</label>
                    <input type="time" id="time" name="time" required>
                </div>
                <div class="form-group">
                    <label for="duration">Duration (in minutes)</label>
                    <input type="number" id="duration" name="duration" min="1" required>
                </div>
                <div class="form-group">
                    <label for="issue">Issue</label>
                    <textarea id="issue" name="issue" rows="3" required></textarea>
                </div>
                <button type="submit">Submit</button>
            </form>
        </div>


        <!-- start available time show -->
        <div class="availability-container" style="background-color: #1c1e24">
            <div class="header-section">
                <h1>Availability</h1>
            </div>

            <div class="calendar-navigation">
                <button onclick="changeWeek(-1)"> Previous Week</button>
                <span id="dateRange"></span>
                <button onclick="changeWeek(1)">Next Week </button>
            </div>

            <div class="schedule-container">
                <div class="schedule-grid">
                    <!-- Time column -->
                    <div class="time-column">
                        <div class="date-header">Time</div>
                        <?php foreach (range(6, 22) as $hour): ?>
                            <div class="time-label">
                                <?= sprintf("%02d:00-%02d:00", $hour, $hour + 1) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Date columns -->
                    <?php
                    $currentDate = new DateTime();
                    for ($i = 0; $i < 7; $i++):
                        $date = (clone $currentDate)->modify("+$i days");
                    ?>
                        <div class="day-column" data-date="<?= $date->format('Y-m-d') ?>">
                            <div class="date-header">
                                <?= $date->format('D, M j') ?>
                            </div>
                            <?php foreach (range(6, 22) as $hour):
                                $timeSlot = sprintf("%02d:00:00", $hour);
                                $isAvailable = false;
                                $slotId = null;

                                // Manually specify which slots should be colored for specific dates
                                $manuallyColoredSlots = [
                                    // Week 1 (Nov 18-24)
                                    '2024-11-18' => ['08:00:00', '09:00:00', '10:00:00'], // Monday slots
                                    '2024-11-19' => ['14:00:00', '15:00:00'],             // Tuesday slots
                                    '2024-11-20' => ['16:00:00', '17:00:00'],             // Wednesday slots

                                    // Week 2 (Nov 25-Dec 1)
                                    '2024-11-25' => ['13:00:00', '14:00:00'],             // Different Monday slots
                                    '2024-11-26' => ['09:00:00', '10:00:00'],             // Different Tuesday slots
                                    '2024-11-27' => ['15:00:00', '16:00:00'],             // Different Wednesday slots

                                    // Week 3 (Dec 2-8)
                                    '2024-12-02' => ['11:00:00', '12:00:00'],
                                    '2024-12-03' => ['16:00:00', '17:00:00'],
                                    '2024-12-04' => ['14:00:00', '15:00:00']
                                ];

                                // Check if current slot should be manually colored
                                $isManuallyColored = isset($manuallyColoredSlots[$date->format('Y-m-d')]) &&
                                    in_array($timeSlot, $manuallyColoredSlots[$date->format('Y-m-d')]);

                                foreach ($availability[$date->format('Y-m-d')] ?? [] as $slot) {
                                    if ($slot->start_time === $timeSlot) {
                                        $isAvailable = true;
                                        $slotId = $slot->id;
                                        break;
                                    }
                                }
                            ?>
                                <div class="time-cell 
                                    <?= $isAvailable ? 'available' : '' ?> 
                                    <?= $isManuallyColored ? 'manually-colored' : '' ?>"
                                    data-time="<?= $timeSlot ?>"
                                    onclick="handleTimeSlotClick(this)">
                                    <?php if ($isAvailable): ?>
                                        <button class="delete-slot"
                                            onclick="deleteTimeSlot(event, <?= $slotId ?>)">×</button>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
        <!-- end available time show -->

    </div>
    <!-- end content -->
    <script src="<?= ROOT ?>/assets/js/script.js"></script>
    <script src="<?= ROOT ?>/assets/js/Manager/consultation_availability.js"></script>
</body>

</html>