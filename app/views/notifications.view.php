<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <style>
        :root {
            --bg-color: #1a1a1a;
            --card-bg: #2a2a2a;
            --text-color: #e0e0e0;
            --text-muted: #a0a0a0;
            --accent-color: #4a90e2;
            --border-color: #3a3a3a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: var(--accent-color);
        }

        .notification-list {
            list-style-type: none;
        }

        .notification-item {
            background-color: var(--card-bg);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeIn 0.5s ease forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .notification-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .notification-title {
            font-weight: bold;
            color: var(--accent-color);
        }

        .notification-time {
            font-size: 0.8em;
            color: var(--text-muted);
        }

        .notification-body {
            color: var(--text-color);
        }

        .notification-actions {
            margin-top: 10px;
            display: flex;
            justify-content: flex-end;
        }

        .action-button {
            background-color: transparent;
            border: 1px solid var(--accent-color);
            color: var(--accent-color);
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
            margin-left: 10px;
        }

        .action-button:hover {
            background-color: var(--accent-color);
            color: var(--bg-color);
        }

        .empty-state {
            text-align: center;
            color: var(--text-muted);
            margin-top: 50px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 10px;
            }

            .notification-item {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Notifications</h1>
        <ul id="notificationList" class="notification-list">
            <!-- Notifications will be dynamically added here -->
        </ul>
        <div id="emptyState" class="empty-state" style="display: none;">
            <p>No notifications at the moment.</p>
        </div>
    </div>

    <script>
        // Base URL for API calls
        const BASE_URL = '';  // Changed to empty string since we're using relative paths
        
        // Convert PHP notifications to JavaScript
        const notifications = <?php echo json_encode($notifications ?? []); ?>;

        function formatTimeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const seconds = Math.floor((now - date) / 1000);
            
            let interval = Math.floor(seconds / 31536000);
            if (interval >= 1) return interval + ' year' + (interval === 1 ? '' : 's') + ' ago';
            
            interval = Math.floor(seconds / 2592000);
            if (interval >= 1) return interval + ' month' + (interval === 1 ? '' : 's') + ' ago';
            
            interval = Math.floor(seconds / 86400);
            if (interval >= 1) return interval + ' day' + (interval === 1 ? '' : 's') + ' ago';
            
            interval = Math.floor(seconds / 3600);
            if (interval >= 1) return interval + ' hour' + (interval === 1 ? '' : 's') + ' ago';
            
            interval = Math.floor(seconds / 60);
            if (interval >= 1) return interval + ' minute' + (interval === 1 ? '' : 's') + ' ago';
            
            return 'just now';
        }

        function createNotificationItem(notification) {
            const li = document.createElement('li');
            li.className = 'notification-item';
            if (notification.IsRead === 1) {
                li.style.opacity = '0.7';
            }
            li.innerHTML = `
                <div class="notification-header">
                    <span class="notification-title">${notification.Title}</span>
                    <span class="notification-time">${formatTimeAgo(notification.CreatedAt)}</span>
                </div>
                <div class="notification-body">${notification.Body}</div>
                <div class="notification-actions">
                    ${notification.IsRead === 0 ? 
                        `<button class="action-button" onclick="markAsRead(${notification.id})">Mark as Read</button>` : 
                        ''}
                    <button class="action-button" onclick="deleteNotification(${notification.id})">Delete</button>
                </div>
            `;
            return li;
        }

        function renderNotifications() {
            const notificationList = document.getElementById('notificationList');
            const emptyState = document.getElementById('emptyState');
            
            notificationList.innerHTML = '';
            
            if (notifications.length === 0) {
                emptyState.style.display = 'block';
            } else {
                emptyState.style.display = 'none';
                notifications.forEach((notification, index) => {
                    const item = createNotificationItem(notification);
                    item.style.animationDelay = `${index * 0.1}s`;
                    notificationList.appendChild(item);
                });
            }
        }

        async function markAsRead(id) {
            try {
                console.log('Marking notification as read:', id);
                const response = await fetch('notifications/markAsRead', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: `id=${id}`
                });
                
                // Check if response is ok
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                // Try to parse the response as JSON
                let result;
                const text = await response.text();
                try {
                    result = JSON.parse(text);
                } catch (e) {
                    console.error('Server response was not JSON:', text);
                    throw new Error('Invalid JSON response from server');
                }
                
                console.log('Server response:', result);
                
                if (result.success) {
                    const notification = notifications.find(n => n.id == id);
                    console.log('Found notification:', notification);
                    if (notification) {
                        notification.IsRead = 1;
                        renderNotifications();
                    } else {
                        console.error('Notification found in server but not in local array:', id);
                        window.location.reload();
                    }
                } else {
                    console.error('Server error:', result.message, result.debug || {});
                    alert(result.message || 'Failed to mark notification as read');
                }
            } catch (error) {
                console.error('Error marking notification as read:', error);
                alert('Failed to mark notification as read: ' + (error.message || 'Unknown error'));
            }
        }

        async function deleteNotification(id) {
            try {
                console.log('Deleting notification:', id);
                const response = await fetch('notifications/delete', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: `id=${id}`
                });
                
                // Check if response is ok
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                // Try to parse the response as JSON
                let result;
                const text = await response.text();
                try {
                    result = JSON.parse(text);
                } catch (e) {
                    console.error('Server response was not JSON:', text);
                    throw new Error('Invalid JSON response from server');
                }
                
                console.log('Server response:', result);
                if (result.success) {
                    const index = notifications.findIndex(n => n.id === id);
                    console.log('Found notification at index:', index);
                    if (index !== -1) {
                        notifications.splice(index, 1);
                        renderNotifications();
                    }
                } else {
                    console.error('Server error:', result.message, result.debug || {});
                    alert(result.message || 'Failed to delete notification');
                }
            } catch (error) {
                console.error('Error deleting notification:', error);
                alert('Error deleting notification: ' + (error.message || 'Unknown error'));
            }
        }

        // Initial render
        renderNotifications();
    </script>
</body>
</html>