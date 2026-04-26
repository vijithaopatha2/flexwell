<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?= ROOT ?>/assets/css/Manager/edit_meeting.css">
</head>

<body>
    <div class="content">
        <h1>Edit Meeting</h1>
        <form method="POST">
            <label for="title">Meeting Title:</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($meeting['title']) ?>" required>

            <label for="date">Date:</label>
            <input type="date" id="date" name="date" value="<?= htmlspecialchars($meeting['date']) ?>" required>

            <label for="time">Time:</label>
            <input type="time" id="time" name="time" value="<?= htmlspecialchars($meeting['time']) ?>" required>

            <label for="duration">Duration (minutes):</label>
            <input type="number" id="duration" name="duration" min="1" value="<?= htmlspecialchars($meeting['duration']) ?>" required>

            <label for="email">Email:</label>
            <input type="text" id="email" name="email" value="<?= htmlspecialchars($meeting['email']) ?>" required>

            <button type="submit">Update Meeting</button>
        </form>
    </div>

</body>

</html>