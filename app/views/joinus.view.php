<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Us Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #1E1E1E;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background-color: #393939;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        h2 {
            color: #BFAFF2;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 25px;
        }
        label {
            display: block;
            color: #fff;
            margin-bottom: 8px;
            font-weight: 500;
        }
        input[type="text"],
        input[type="email"],
        input[type="file"],
        .custom-dropdown {
            width: 100%;
            padding: 12px;
            border: none;
            background-color: #2C2C2C;
            color: #fff;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        .custom-dropdown:focus {
            outline: none;
            box-shadow: 0 0 0 2px #BFAFF2;
        }
        .custom-dropdown {
            cursor: pointer;
            position: relative;
        }
        .dropdown-options {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background-color: #2C2C2C;
            border-radius: 0 0 8px 8px;
            overflow: hidden;
            z-index: 1000;
        }
        .dropdown-options div {
            padding: 12px;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .dropdown-options div:hover {
            background-color: #444;
        }
        .submit-btn {
            background-color: #BFAFF2;
            color: #333;
            border: none;
            padding: 12px 24px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: block;
            width: 100%;
            margin-top: 20px;
        }
        .submit-btn:hover {
            background-color: #A08BE6;
            transform: translateY(-2px);
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
        }
        .alert-error {
            background-color: #ff5252;
            color: #fff;
        }
        .alert-success {
            background-color: #4caf50;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Join Our Team</h2>
        
        <?php if(isset($data['error']) && !empty($data['error'])): ?>
        <div class="alert alert-error">
            <?php echo $data['error']; ?>
        </div>
        <?php endif; ?>
        
        <?php if(isset($data['success']) && !empty($data['success'])): ?>
        <div class="alert alert-success">
            <?php echo $data['success']; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="<?=ROOT?>/Joinus/insertJoinus" enctype="multipart/form-data">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="firstname">First Name</label>
                <input type="text" id="firstname" name="firstname" placeholder="Enter your first name" required>
            </div>
            <div class="form-group">
                <label for="lastname">Last Name</label>
                <input type="text" id="lastname" name="lastname" placeholder="Enter your last name" required>
            </div>
            <div class="form-group">
                <label for="profession">Choose Profession</label>
                <div class="custom-dropdown" onclick="toggleDropdown()">
                    <div class="dropdown-header">Select an option</div>
                    <div class="dropdown-options" id="dropdown-options">
                        <div onclick="selectOption('Trainer')">Trainer</div>
                        <div onclick="selectOption('MC')">Medical Consultant</div>
                    </div>
                </div>
                <input type="hidden" name="profession" id="profession-input">
            </div>
            <div class="form-group">
                <label for="document">Upload Your Documents (PDF only)</label>
                <input type="file" id="document" name="document" accept=".pdf" required>
            </div>
            <button type="submit" class="submit-btn">Send Application</button>
        </form>
    </div>

    <script>
        function toggleDropdown() {
            const dropdownOptions = document.getElementById('dropdown-options');
            dropdownOptions.style.display = dropdownOptions.style.display === 'block' ? 'none' : 'block';
        }

        function selectOption(value) {
            const dropdownHeader = document.querySelector('.dropdown-header');
            const professionInput = document.getElementById('profession-input');
            dropdownHeader.textContent = value === 'Trainer' ? 'Trainer' : 'MC';
            professionInput.value = value;
            toggleDropdown();
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('.custom-dropdown');
            const dropdownOptions = document.getElementById('dropdown-options');
            if (!dropdown.contains(event.target)) {
                dropdownOptions.style.display = 'none';
            }
        });
    </script>
</body>
</html>