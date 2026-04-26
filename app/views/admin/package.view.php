<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/nav.css">
    <link rel="stylesheet" href="<?=ROOT?>/assets/css/Admin/Package.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <title>Admin Announcements</title>
</head>

<body>
    <div class="sidebar" id="sidebar">
        <div class="header">
            <a href="<?=ROOT?>/Admin/">
                <img src="<?=ROOT?>/assets/images/logo.png" alt="logo" class="logo">
            </a>
            <a href="<?=ROOT?>/Admin/">
                <h1 class="name">Flexwell</h1>
            </a>
        </div>
        <br>
        <ul class="navbar">
            <li><a href="<?=ROOT?>/Admin/" class="active">Dashboard</a></li>
            <li><a href="<?=ROOT?>/Admin/package">Package</a></li>
            <li><a href="<?=ROOT?>/Admin/users">User Accounts </a></li>
            <li><a href="<?=ROOT?>/AnnouncementController">Announcements</a></li>
            <li><a href="<?=ROOT?>/Admin/feedbacks">Feedbacks</a></li>
            <li><a href="<?=ROOT?>/JoinRequest">Join Requests</a></li>
            <li><a href="<?=ROOT?>/Admin/adminprofile">Settings</a></li>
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
        <?php if(!empty($_SESSION['flash'])):?>
        <div class="alert alert-success">
            <strong>Success!</strong> <?= $_SESSION['flash'] ?>
        </div>
        <?php unset($_SESSION['flash']); endif; ?>
        <div class="header">
            <h1>Package </h1>
            <button class="add-package" onclick="showAddPackageForm()">Add Package</button>
        </div>
        <div class="form-box">
            <div class="button-box">
                <div id="btn"></div>
                <button type="button" class="toggle-btn btn-left" onclick="showWorkout()">Workout</button>
                <button type="button" class="toggle-btn btn-right" onclick="showDiet()">Diet</button>
            </div>
        </div>
        <!-- <div class=" package-content" id="package-content"> -->
        <!-- Add/Edit Package Form -->
        <div id="package-modal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 id="form-title">New Package</h2>
                    <button class="cancel-button" onclick="hideModal()">&times;</button>
                </div>
                <form action="<?=ROOT?>/ClientPackage/create" method="post" id="package-form">
                    <div>
                        <label for="package-name">Package Name:</label>
                        <input type="text" id="package-name" name="PackageName" required>
                    </div>

                    <div>
                        <label for="package-type">Package Type:</label>
                        <select id="package-type" name="PackageType" required>
                            <option value="">-- Select Type --</option>
                            <option value="Workout">Workout</option>
                            <option value="Diet">Diet</option>
                        </select>
                    </div>

                    <div>
                        <label for="package-price">Price:</label>
                        <input type="number" step="0.01" id="package-price" name="Price" required>
                    </div>

                    <div>
                        <label for="package-duration">Duration:</label>
                        <input type="number" id="package-duration" name="Duration" required>
                    </div>

                    <div>
                        <label for="duration-unit">Duration Unit:</label>
                        <select id="duration-unit" name="DurationUnit" required>
                            <option value="">-- Select Unit --</option>
                            <option value="Day(s)">Day(s)</option>
                            <option value="Week(s)">Week(s)</option>
                            <option value="Month(s)">Month(s)</option>
                            <option value="Year(s)">Year(s)</option>
                        </select>
                    </div>

                    <div>
                        <label for="package-description">Description:</label>
                        <textarea id="package-description" name="Description" required></textarea>
                    </div>

                    <div>
                        <label for="package-status">Status:</label>
                        <select id="package-status" name="Status" required>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <button type="submit">Save</button>
                    <button class="close-button" onclick="hideModal()">Cancel</button>
                </form>
            </div>
        </div>


        <table class="package-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Package Name</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="package-table-body">
                <!-- Dynamic rows will be inserted here -->
            </tbody>
        </table>
    </div>


    <script>
    function showWorkout() {
        document.getElementById("btn").style.left = "0";
        fetch("<?=ROOT?>/ClientPackage/getPackagesByType/Workout")
            .then(res => res.json())
            .then(data => loadPackages(data))
            .catch(err => console.error("Error loading workout packages:", err));
    }

    function showDiet() {
        document.getElementById("btn").style.left = "110px";
        fetch("<?=ROOT?>/ClientPackage/getPackagesByType/Diet")
            .then(res => res.json())
            .then(data => loadPackages(data))
            .catch(err => console.error("Error loading diet packages:", err));
    }

    // Load packages into the table
    document.addEventListener("DOMContentLoaded", function() {
        fetch("<?=ROOT?>/ClientPackage/getPackages")
            .then(response => response.json())
            .then(data => {
                loadPackages(data); // Pass the fetched data to your function
            })
            .catch(error => {
                console.error("Failed to load packages:", error);
            });
    });

    function loadPackages(packages) {
        const tableBody = document.getElementById("package-table-body");
        tableBody.innerHTML = "";

        packages.forEach(pkg => {
            const row = document.createElement("tr");

            row.innerHTML = `
            <td>${pkg.PackageID}</td>
            <td>${pkg.PackageName}</td>
            <td>${parseFloat(pkg.Price).toFixed(2)}</td>
            <td>${pkg.Duration} ${pkg.DurationUnit}</td>
            <td>${pkg.Description}</td>
            <td class="action-buttons">
                ${pkg.Status === "Active"
                    ? `<button class="icon-btn edit-btn" onclick="editPackage(${pkg.PackageID})">
                            <span class='material-symbols-outlined' style='color: #ffc107;'>Edit</span>
                       </button>`
                    : `<button class="icon-btn edit-btn" disabled title="Inactive package">
                            <span class='material-symbols-outlined' style='color: gray;'>Edit</span>
                       </button>`
                }
            </td>
        `;

            tableBody.appendChild(row);
        });
    }



    // Show add package form in a modal
    function showAddPackageForm() {
        document.getElementById("form-title").textContent = "Add Package";
        document.getElementById("package-name").value = "";
        document.getElementById("package-type").value = "";
        document.getElementById("package-price").value = "";
        document.getElementById("package-duration").value = "";
        document.getElementById("duration-unit").value = "";
        document.getElementById("package-description").value = "";
        document.getElementById("package-status").value = "";
        document.getElementById("package-modal").style.display = "flex";
    }


    // Show edit package form in a modal
    function editPackage(id) {
        fetch(`<?=ROOT?>/ClientPackage/getPackageById/${id}`, {
                method: "GET",
            })
            .then((response) => response.json())
            .then((data) => {
                const pkg = data; // assuming data is an array with a single package object
                document.getElementById("form-title").textContent = "Edit Package";
                document.getElementById("package-name").value = pkg.PackageName;
                document.getElementById("package-type").value = pkg.PackageType;
                document.getElementById("package-price").value = pkg.Price;
                document.getElementById("package-duration").value = pkg.Duration;
                document.getElementById("duration-unit").value = pkg.DurationUnit;
                document.getElementById("package-description").value = pkg.Description;
                document.getElementById("package-status").value = pkg.Status;
                document.getElementById("package-modal").style.display = "flex";

                // set form action
                document.getElementById("package-form").action = `<?=ROOT?>/ClientPackage/edit/${id}`;
            })
            .catch((error) => {
                console.error("Error fetching package details:", error);
            });
    }


    // Hide modal
    function hideModal() {
        document.getElementById("package-modal").style.display = "none";
    }
    </script>
</body>

</html>