<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/nav.css">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Admin/Announcement.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <title>Admin Announcements</title>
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
            <li><a href="<?= ROOT ?>/Admin/" class="active">Dashboard</a></li>
            <li><a href="<?= ROOT ?>/Admin/package">Package</a></li>
            <li><a href="<?= ROOT ?>/Admin/users">User Accounts </a></li>
            <li><a href="<?= ROOT ?>/AnnouncementController">Announcements</a></li>
            <li><a href="<?= ROOT ?>/Admin/feedbacks">Feedbacks</a></li>
            <li><a href="<?= ROOT ?>/JoinRequest">Join Requests</a></li>
            <li><a href="<?= ROOT ?>/Admin/adminprofile">Profile</a></li>
        </ul>
        <div class="sidebar-foot" style=" display: flex;">
            <a href="<?=ROOT?>/Admin/profile" class="profile-link">
                <img src="<?=ROOT?>/assets/images/profile_img.png" alt="profile" class="profile">
                <h3>Admin</h3>
            </a>
            <form action="<?=ROOT?>/Logout" method="POST">
                <button type="submit" style="background: none; border: none; padding: 0;">
                    <img src="<?=ROOT?>/assets/images/logout.png" alt="logout" class="logout">
                </button>
            </form>
        </div>
    </div>
    <button class="toggle-btn" id="toggle-btn">&#x25C0;</button>
    <div class="main-content" id="main-content">
        <h2>Announcements</h2>

        <div class="create-btn">
            <button class="btn" id="newAnnouncementBtn">+ New Announcement</button>
        </div>

        <!-- Modal for creating/editing announcements -->
        <div class="modal" id="modal">
            <div class="modal-content">
                <h3 id="modalTitle">New Announcement</h3>
                <span class="close-btn" id="closeModal">&times;</span>
                <form action="<?= ROOT ?>/AnnouncementController/create" id="announcementForm" method="post">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" required>
                    <label for="start_time">Start Time (Optional)</label>
                    <input type="datetime-local" id="start_time" name="start_time">
                    <label for="end_time">End Time (Optional)</label>
                    <input type="datetime-local" id="end_time" name="end_time">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required></textarea>
                    <button type="submit">Create</button>
                </form>
            </div>
        </div>

        <!-- Table to display announcements -->
        <table class="announcement-table" id="announcement-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Created</th>
                    <th>Published</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="announcementRows">
                <!-- JS-generated rows go here -->
            </tbody>
        </table>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const announcementRows = document.getElementById("announcementRows");

        fetch("<?= ROOT ?>/AnnouncementController/getAnnouncements")
            .then((response) => response.json())
            .then((data) => {
                // Clear any existing rows
                announcementRows.innerHTML = "";

                // Render announcements as table rows
                data.forEach((announcement) => {
                    const row = document.createElement("tr");

                    row.innerHTML = `
                    <td>${announcement.Title}</td>
                    <td>${announcement.Description}</td>
                    <td>${new Date(announcement.Created_At).toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                    })}</td>
                    <td>${announcement.isPublished ? "Published" : `
                        <button onclick="notifyAnnouncement(${announcement.AnnouncementID})" class="publish-btn">Publish</button>
                    `}</td>
                    <td>
                    ${announcement.isPublished
                        ? `
                            <button class="icon-btn edit-btn" disabled title="Cannot edit published announcement">
                                <span class='material-symbols-outlined' style='color: gray;'>edit</span>
                            </button>
                            <button class="icon-btn delete-btn" disabled title="Cannot delete published announcement">
                                <span class='material-symbols-outlined' style='color: gray;'>delete</span>
                            </button>`
                        : `
                            <button class="icon-btn edit-btn" onclick="editAnnouncement(${announcement.AnnouncementID})" title="Edit announcement">
                                <span class='material-symbols-outlined' style='color: #ffc107;'>edit</span>
                            </button>
                            <button class="icon-btn delete-btn" onclick="deleteAnnouncement(${announcement.AnnouncementID})" title="Delete announcement">
                                <span class='material-symbols-outlined' style='color: #dc3545;'>delete</span>
                            </button>`
                    }
                </td>
                    `;
                    announcementRows.appendChild(row);
                });
            })
            .catch((error) => console.error("Error fetching announcements:", error));
    });


    // Modal opening for creating a new announcement
    document
        .getElementById("newAnnouncementBtn")
        .addEventListener("click", () => {
            document.getElementById("modalTitle").textContent = "New Announcement";
            document.getElementById("announcementForm").reset();
            document.getElementById("announcementForm").action =
                "<?= ROOT ?>/AnnouncementController/create";
            document.getElementById("modal").style.display = "block";
        });

    // Close the modal
    document.getElementById("closeModal").addEventListener("click", () => {
        document.getElementById("modal").style.display = "none";
    });


    // Functions for editing and deleting announcements
    function editAnnouncement(id) {
        // Open modal and populate fields with existing data
        fetch(`<?= ROOT ?>/AnnouncementController/getAnnouncementById/${id}`, {
                method: "GET",
            })
            .then((response) => response.json())
            .then((data) => {
                document.getElementById("modalTitle").textContent = "Edit Announcement";
                document.getElementById("modal").style.display = "block";
                console.log(data.Title);
                document.getElementById("title").value = data[0].Title;
                document.getElementById("description").value = data[0].Description;
                document.getElementById("start_time").value = data[0].start_time;
                document.getElementById("end_time").value = data[0].end_time;
                document.getElementById(
                    "announcementForm"
                ).action = `<?= ROOT ?>/AnnouncementController/editAnnouncement/${id}`;
            })
            .catch((error) =>
                console.error("Error fetching announcement details:", error)
            );
    }

    function deleteAnnouncement(id) {
        if (confirm("Are you sure you want to delete this announcement?")) {
            fetch(`<?= ROOT ?>/AnnouncementController/deleteAnnouncement/${id}`, {
                    method: "DELETE",
                })
                .then((response) => {
                    if (response.ok) {
                        alert("Announcement deleted successfully");
                        location.reload();
                    } else {
                        alert("Failed to delete announcement");
                    }
                })
                .catch((error) => console.error("Error deleting announcement:", error));
        }
    }

    function notifyAnnouncement(id) {
        fetch(`<?= ROOT ?>/AnnouncementController/publishAnnouncement/${id}`, {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Announcement published and clients notified!");
                    location.reload(); // to refresh the table and show "Published"
                } else {
                    alert("Failed: " + data.message);
                }
            });
    }
    </script>
    <script src="<?= ROOT ?>/assets/js/script.js"></script>
</body>

</html>