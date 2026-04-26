<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/nav.css">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/mc/consultations.css">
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
            <li><a href="<?= ROOT ?>/MedicalConsultant/" class="active">Dashboard</a></li>
            <li><a href="<?= ROOT ?>/MedicalConsultant/allConsultations">Upcoming Appointments</a></li>
            <li><a href="<?= ROOT ?>/MedicalConsultant/completedAppointment">Completed Appointments</a></li>
            <li><a href="<?= ROOT ?>/MedicalConsultant/availability">Availability</a></li>
            <li><a href="<?= ROOT ?>/MedicalConsultant/profile">Profile</a></li>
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
        <h2 class="up">Upcoming Appointment</h2>
        <table>
            <tr>
                <th>Client Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Join</th>
                <th>Decline</th>
                <th>View</th>
            </tr>
            <?php foreach ($consultations as $consult): ?>
                <tr id="row-<?= $consult->id ?>">
                    <td><?= $consult->client_name ?></td>
                    <td><?= $consult->consultation_date ?></td>
                    <td><?= $consult->consultation_time ?></td>
                    <td><button class="join">Join</button></td>
                    <td><button class="decline" data-id="<?= $consult->id ?>">Decline</button></td>
                    <td><button class="view" data-id="<?= $consult->id ?>">View</button></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <!-- modal for view -->
        <div id="consultationModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h3>Consultation Details</h3>
                <p><strong>Client Name:</strong> <span id="modal-client-name"></span></p>
                <p><strong>Gender:</strong> <span id="modal-gender"></span></p>
                <p><strong>Age:</strong> <span id="modal-age"></span></p>
                <!-- <p><strong>Doctor:</strong> <span id="modal-doctor-name"></span></p> -->
                <p><strong>Date:</strong> <span id="modal-date"></span></p>
                <p><strong>Time:</strong> <span id="modal-time"></span></p>
                <p><strong>Notes:</strong> <span id="modal-notes"></span></p>
            </div>
        </div>

    </div>
    <!-- content end -->
    <script>
        document.querySelectorAll(".decline").forEach(button => {
            button.addEventListener("click", function() {
                let consultationId = this.getAttribute("data-id");

                if (confirm("Are you sure you want to decline this consultation?")) {
                    fetch("<?= ROOT ?>/MedicalConsultant/decline", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/x-www-form-urlencoded"
                            },
                            body: "consultation_id=" + consultationId
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                document.getElementById("row-" + consultationId).remove();
                            } else {
                                alert("Failed to decline the consultation.");
                            }
                        });
                }
            });
        });

        // Get the modal
        document.querySelectorAll(".view").forEach(button => {
            button.addEventListener("click", function() {
                let consultationId = this.getAttribute("data-id");

                fetch("<?= ROOT ?>/MedicalConsultant/viewConsultation", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        body: "consultation_id=" + consultationId
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById("modal-client-name").textContent = data.data.client_name;
                            document.getElementById("modal-gender").textContent = data.data.gender;
                            document.getElementById("modal-age").textContent = data.data.age;
                            // document.getElementById("modal-doctor-name").textContent = data.data.doctor_name;
                            document.getElementById("modal-date").textContent = data.data.consultation_date;
                            document.getElementById("modal-time").textContent = data.data.consultation_time;
                            document.getElementById("modal-notes").textContent = data.data.note || "No additional notes.";

                            document.getElementById("consultationModal").style.display = "block";
                        } else {
                            alert("Failed to load consultation details.");
                        }
                    });
            });
        });

        document.querySelector(".close").addEventListener("click", function() {
            document.getElementById("consultationModal").style.display = "none";
        });

        window.onclick = function(event) {
            let modal = document.getElementById("consultationModal");
            if (event.target === modal) {
                modal.style.display = "none";
            }
        };
    </script>
    <script src="<?= ROOT ?>/assets/js/script.js"></script>
</body>

</html>