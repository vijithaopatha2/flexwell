<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="<?=ROOT?>/assets/css/Client/edit_profile.css" rel="stylesheet">
    <title>My Profile</title>
</head>
<body>
<div class="container">
        <div class="edit-profile-section">
            <h1 class="section-title">Edit Your Profile</h1>
            
            <form id="edit-profile-form" action="<?=ROOT?>/ClientProfile/EditProfile/<?=$data['clientID']?>" method="POST" enctype="multipart/form-data">
            <div class="profile-image-section">
                <!-- Display the existing profile image -->
                <img 
                    src="<?= !empty($data['clientInfo']->Image) ? ROOT . '/' . $data['clientInfo']->Image : ROOT . '/assets/images/default-profile.png' ?>" 
                    alt="Profile Image" 
                    class="profile-image" 
                    id="profile-image-preview"
                >
                <input type="file" id="profile-image-input" name="profile-image-input" style="display: none;" accept="image/*">
                <button type="button" class="image-upload-btn" onclick="document.getElementById('profile-image-input').click()">Change Profile Picture</button>
            </div>
                
                <div class="card">
                    <div class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        Personal Information
                    </div>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="first-name">First Name</label>
                                <input type="text" id="first-name" name="first_name" class="form-control" placeholder="Your first name" 
                                value = "<?=htmlspecialchars($data['clientInfo']->Fname)?>"
                                required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="last-name">Last Name</label>
                                <input type="text" id="last-name" name="last_name" class="form-control" placeholder="Your last name" 
                                value = "<?=htmlspecialchars($data['clientInfo']->Lname)?>"
                                required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Your email address" 
                        value = "<?=htmlspecialchars($data['userInfo']->Email)?>"
                        required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number (Optional)</label>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="Your phone number"
                        value = "<?=htmlspecialchars($data['clientInfo']->CliContactNo)?>"
                        >
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Account Security
                    </div>
                    <div class="form-group">
                        <label for="current-password">Current Password</label>
                        <input type="password" id="current-password" name="current_password" class="form-control" placeholder="Enter current password">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="new-password">New Password</label>
                                <input type="password" id="new-password" name="new_password" class="form-control" placeholder="Enter new password">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="confirm-password">Confirm New Password</label>
                                <input type="password" id="confirm-password" name="confirm_password" class="form-control" placeholder="Confirm new password">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 20V10"></path>
                            <path d="M12 20V4"></path>
                            <path d="M6 20v-6"></path>
                        </svg>
                        Health Information
                    </div>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="birth-date">Date of Birth</label>
                                <input type="date" id="birth-date" name="birth_date" class="form-control"
                                    value = "<?=htmlspecialchars($data['userInfo']->DOB)?>"
                                    required
                                    >
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select id="gender" name="gender" class="form-control">
                                    <option value="">Select gender</option>
                                    <option value="male" <?= $data['clientInfo']->Gender === 'male' ? 'selected' : '' ?>>Male</option>
                                    <option value="female" <?= $data['clientInfo']->Gender === 'female' ? 'selected' : '' ?>>Female</option>
                                    <option value="other" <?= $data['clientInfo']->Gender === 'other' ? 'selected' : '' ?>>Other</option>
                                    <option value="prefer-not-to-say" <?= $data['clientInfo']->Gender === 'prefer-not-to-say' ? 'selected' : '' ?>>Prefer not to say</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="target-weight">Target Weight (kg)</label>
                                <input type="number" id="target-weight" name="target_weight" step="0.1" min="0" class="form-control" placeholder="Your goal weight"
                                    value = "<?=htmlspecialchars($data['clientInfo']->TargetWeight)?>"
                                >
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="activity-level">Activity Level</label>
                                <select id="activity-level" name="activity_level" class="form-control">
                                    <option value="">Select activity level</option>
                                    <option value="Sedentary (little or no exercise)" <?= $data['clientInfo']->ActivityLevel === 'Sedentary (little or no exercise)' ? 'selected' : '' ?>>Sedentary (little or no exercise)</option>
                                    <option value="Lightly active (light exercise 1-3 days/week)" <?= $data['clientInfo']->ActivityLevel === 'Lightly active (light exercise 1-3 days/week)' ? 'selected' : '' ?>>Lightly active (light exercise 1-3 days/week)</option>
                                    <option value="Moderately active (moderate exercise 3-5 days/week)" <?= $data['clientInfo']->ActivityLevel === 'Moderately active (moderate exercise 3-5 days/week)' ? 'selected' : '' ?>>Moderately active (moderate exercise 3-5 days/week)</option>
                                    <option value="Active (hard exercise 6-7 days/week)" <?= $data['clientInfo']->ActivityLevel === 'Active (hard exercise 6-7 days/week)' ? 'selected' : '' ?>>Active (hard exercise 6-7 days/week)</option>
                                    <option value="Very active (very hard exercise & physical job)" <?= $data['clientInfo']->ActivityLevel === 'Very active (very hard exercise & physical job)' ? 'selected' : '' ?>>Very active (very hard exercise & physical job)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group fitness-goals">
                        <label for="fitness-goals">Your Fitness Goals</label>
                        <textarea id="fitness-goals" name="fitness_goals" class="form-control" placeholder="Describe your fitness and health goals..."
                            value = "<?=htmlspecialchars($data['clientInfo']->CliFitnessGoal)?>"
                        ><?=htmlspecialchars($data['clientInfo']->CliFitnessGoal)?></textarea>
                    </div>
                </div>
                
                <div class="btn-section">
                    <a href="<?=ROOT?>/ClientProfile" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const weights = <?=json_encode($data['weights'])?>;
        const heights = <?=json_encode($data['heights'])?>;
        const latestWeight = <?=json_encode($data['latestWeight'])?>;
        const latestHeight = <?=json_encode($data['latestHeight'])?>;
    </script>
    <script>
        const profileImageInput = document.getElementById('profile-image-input');
        const profileImagePreview = document.getElementById('profile-image-preview');

        profileImageInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    profileImagePreview.src = e.target.result; // Update the image preview
                };
                reader.readAsDataURL(file); // Read the file as a data URL
            }
        });
    </script>
    <script src="<?=ROOT?>/assets/js/Client/client_profile.js"></script>
</body>
</html>