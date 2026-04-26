<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/nav.css">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/mc/Appointment.css">
    <script src="<?= ROOT ?>/assets/js/script.js">
    </script>
    <title>MC Dashboard</title>
</head>

<body>
    <div class="sidebar" id="sidebar">
        <div class="header">
            <a href="<?= ROOT ?>/Admin/">
                <img src="<?= ROOT ?>/assets/images/logo.png" alt="logo" class="logo">
            </a>
            <a href="<?= ROOT ?>/Admin/">
                <h1 class="name">Flexwell</h1>
            </a>
        </div>
        <br>
        <ul class="navbar">
            <li><a href="<?= ROOT ?>/MedicalConsultant/" class="active">Dashboard</a></li>
            <li><a href="<?= ROOT ?>/MedicalConsultant/allConsultations">Upcoming Appointments</a></li>
            <li><a href="<?= ROOT ?>/MedicalConsultant/completedAppointment">Completed Appointments</a></li>
            <li><a href="<?= ROOT ?>/MedicalConsultant/availability">Availability</a></li>
            <li><a href="<?= ROOT ?>/MedicalConsultant/profile">Profile</a></li>
        </ul>
        <div class="sidebar-foot">
            <a href="<?= ROOT ?>/MedicalConsultant/profile" class="profile-link">
                <img src="<?= ROOT ?>/assets/images/profile_img.png" alt="profile" class="profile">
                <h3>Medical Consultant</h3>
            </a>
            <form action="<?= ROOT ?>/Logout" method="POST">
                <button type="submit" style="background: none; border: none; padding: 0;">
                    <img src="<?= ROOT ?>/assets/images/logout.png" alt="logout" class="logout">
                </button>
            </form>
        </div>
    </div>
    <button class="toggle-btn" id="toggle-btn">&#x25C0;</button>
    <div class="main-content" id="main-content">
        <button class="back-btn" onclick="goBack()">Back</button>
        <h1>Appointment Details</h1>
        <div class="details-container">
            <p><strong>ID:</strong> <span id="appointment-id"></span></p>
            <p><strong>Date:</strong> <span id="appointment-date"></span></p>
            <p><strong>Time:</strong> <span id="appointment-time"></span></p>
            <p><strong>Client Name:</strong> <span id="appointment-client"></span></p>
            <p><strong>Status:</strong> <span id="appointment-status"></span></p>
        </div>
    </div>
    <script>
        function goBack() {
            window.history.back();
        }

        // Fetch appointment details from localStorage
        const appointmentDetails = JSON.parse(localStorage.getItem('appointmentDetails'));

        // Display the details
        if (appointmentDetails) {
            document.getElementById('appointment-id').innerText = appointmentDetails.id;
            document.getElementById('appointment-date').innerText = appointmentDetails.date;
            document.getElementById('appointment-time').innerText = appointmentDetails.time;
            document.getElementById('appointment-client').innerText = appointmentDetails.clientName;
            document.getElementById('appointment-status').innerText = appointmentDetails.status;
        } else {
            document.body.innerHTML = '<p>No appointment details found!</p>';
        }
    </script>
</body>

</html>