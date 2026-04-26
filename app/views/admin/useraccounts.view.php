<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/nav.css">
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/admin/UserAccounts.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <script src="<?= ROOT ?>/assets/js/script.js">
    </script>
    <title>Admin Dashboard</title>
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
        <h2>Manage Users</h2>
        <div class="search-and-filter">
            <label for="roleFilter">Filter By Role:</label>
            <select id="roleFilter" onchange="filterUsers()">
                <option value="all">All</option>
                <option value="client">Client</option>
                <option value="trainer">Trainer</option>
                <option value="medical consultant">Medical Consultant</option>
            </select>
            <div class="search-bar">
                <span class="material-symbols-outlined">
                    search
                </span>
                <input type="text" id="searchBar" placeholder="Search by name..." oninput="searchUser()"
                    class="search-input" />

            </div>
        </div>
        <table class="user-Table">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Email</th>
                    <th>Options</th>
                </tr>
            </thead>
            <tbody id="userTableBody">
                <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?=htmlspecialchars($user->UserID) ?></td>
                    <td><?=htmlspecialchars($user->UserName) ?></td>
                    <td><?php
                        $roles = [
                            5 => 'Client',
                            4 => 'Medical Consultant',
                            3 => 'Trainer',
                            2 => 'Manager',   
                        ];
                        echo htmlspecialchars($roles[$user->RoleID] ?? 'Unknown');
                    ?></td>
                    <td><?=htmlspecialchars($user->Email) ?></td>
                    <td>

                        <button class="icon-btn" onclick="deactivateAccount('<?= htmlspecialchars($user->UserID) ?>')">
                            <span class='material-symbols-outlined' style='color: #dc3545;'>delete</span>
                        </button>


                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">No users found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
    </div>

</body>
<script>
// Function to filter users based on role
function filterUsers() {
    const roleFilter = document.getElementById('roleFilter').value.toLowerCase();
    const userTableRows = document.querySelectorAll('#userTableBody tr');

    userTableRows.forEach(row => {
        const userRole = row.cells[2].textContent.toLowerCase();

        // Show or hide row based on role filter
        if (roleFilter === 'all' || userRole.includes(roleFilter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Function to search users by name
function searchUser() {
    const searchQuery = document.getElementById('searchBar').value.toLowerCase();
    const userTableRows = document.querySelectorAll('#userTableBody tr');

    userTableRows.forEach(row => {
        const userName = row.cells[1].textContent.toLowerCase();

        // Show or hide row based on search query
        if (userName.includes(searchQuery)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>

</html>