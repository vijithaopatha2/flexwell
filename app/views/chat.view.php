<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - Flexwell</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f0f13;
            --sidebar-bg: #1a1a23;
            --chat-bg: #22222c;
            --text-color: #ffffff;
            --text-muted: #a0a0a0;
            --accent-color: #4361ee;
            --accent-hover: #3651d4;
            --border-color: #2a2a35;
            --message-sent-bg: #3b4fd7;
            --message-received-bg: #2a2a35;
            --hover-color: #2a2a35;
            --shadow-color: rgba(0, 0, 0, 0.2);
            --glow-color: rgba(67, 97, 238, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--bg-color), #1a1a2e);
            color: var(--text-color);
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .chat-container {
            display: flex;
            height: calc(100vh - 40px);
            margin: 20px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 32px var(--shadow-color);
            border: 1px solid var(--border-color);
            backdrop-filter: blur(10px);
            animation: containerFadeIn 0.6s ease-out;
        }

        .sidebar {
            width: 320px;
            background: linear-gradient(180deg, var(--sidebar-bg), rgba(26, 26, 35, 0.95));
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            transition: width 0.3s ease;
        }

        .user-list {
            flex-grow: 1;
            overflow-y: auto;
            padding: 10px;
        }

        .user-item {
            padding: 15px;
            margin-bottom: 8px;
            cursor: pointer;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.03);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .user-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.03));
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .user-item:hover::before {
            transform: translateX(0);
        }

        .user-item:hover {
            background: var(--hover-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px var(--shadow-color);
        }

        .user-item.active {
            background: var(--accent-color);
            box-shadow: 0 4px 15px var(--glow-color);
        }

        .chat-main {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            background: linear-gradient(160deg, var(--chat-bg), #1e1e27);
            position: relative;
        }

        .chat-header {
            padding: 20px;
            background: rgba(26, 26, 35, 0.95);
            border-bottom: 1px solid var(--border-color);
            backdrop-filter: blur(10px);
            animation: slideDown 0.4s ease-out;
        }

        .messages-container {
            flex-grow: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column-reverse;
        }

        .message {
            max-width: 70%;
            margin: 10px 0;
            padding: 12px 16px;
            border-radius: 16px;
            position: relative;
            animation: messageAppear 0.4s ease-out;
            box-shadow: 0 2px 8px var(--shadow-color);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .message:hover {
            transform: translateY(-2px) scale(1.01);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            z-index: 2;
        }

        .message.sent {
            background: linear-gradient(135deg, var(--message-sent-bg), #4361ee);
            align-self: flex-end;
            border-bottom-right-radius: 4px;
        }

        .message.received {
            background: linear-gradient(135deg, var(--message-received-bg), #32323f);
            align-self: flex-start;
            border-bottom-left-radius: 4px;
        }

        .message-content-wrapper {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .message-sender {
            font-size: 0.85em;
            color: var(--accent-color);
            font-weight: 500;
            animation: fadeIn 0.3s ease;
        }

        .message-content {
            word-break: break-word;
            line-height: 1.5;
        }

        .message-footer {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 4px;
            font-size: 0.75em;
            opacity: 0.8;
        }

        .message-actions {
            display: none;
            gap: 8px;
            margin-left: auto;
            position: relative;
            opacity: 0;
            transform: translateY(5px);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        
        .message:hover .message-actions {
            display: flex;
            opacity: 1;
            transform: translateY(0);
            animation: fadeInUp 0.3s ease forwards;
        }
                
        .action-btn {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: rgba(255, 255, 255, 0.9);
            cursor: pointer;
            padding: 4px 10px;
            font-size: 0.85em;
            border-radius: 20px;
            transition: all 0.2s ease;
            backdrop-filter: blur(4px);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        
        .action-btn:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        
        .action-btn:hover:before {
            transform: translateX(100%);
        }
        
        .action-btn:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .action-btn.edit { color: rgb(9, 255, 0); background: rgba(253, 127, 127, 0.1); }
        .action-btn.edit:hover { background: rgba(67, 97, 238, 0.2); color: white; }
        
        .action-btn.delete { color: rgb(255, 0, 0); background: rgba(253, 127, 127, 0.1); }
        .action-btn.delete:hover { background: rgba(67, 97, 238, 0.2); color: white; }
        
        .message.editing .message-content { display: none; }
        
        .edit-input-container {
            display: none;
            margin-top: 5px;
            margin-bottom: 5px;
        }
        
        .message.editing .edit-input-container {
            display: flex;
            gap: 8px;
            animation: fadeIn 0.3s ease;
        }
        
        .edit-input {
            flex-grow: 1;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            color: white;
            padding: 10px 15px;
            outline: none;
            transition: all 0.3s ease;
            box-shadow: 0 0 0 2px rgba(67, 97, 238, 0.1);
        }
        
        .edit-input:focus {
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.25);
            background: rgba(255, 255, 255, 0.2);
        }
        
        .edit-actions { display: flex; gap: 8px; }
        
        .message.editing { animation: pulse 1.5s infinite; }

        .chat-input {
            padding: 20px;
            background: rgba(26, 26, 35, 0.95);
            border-top: 1px solid var(--border-color);
            display: flex;
            gap: 12px;
            backdrop-filter: blur(10px);
            animation: slideUp 0.4s ease-out;
        }

        .chat-input input {
            flex-grow: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-color);
            outline: none;
            transition: all 0.3s ease;
        }

        .chat-input input:focus {
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 2px var(--glow-color);
        }

        .chat-input button {
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            background: var(--accent-color);
            color: white;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px var(--glow-color);
        }

        .chat-input button:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px var(--glow-color);
        }

        .unread-badge {
            background: var(--accent-color);
            color: white;
            border-radius: 12px;
            padding: 4px 8px;
            font-size: 0.75em;
            font-weight: 500;
            animation: badgePulse 2s infinite;
        }

        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: var(--text-muted);
            text-align: center;
            padding: 40px;
            animation: fadeIn 0.6s ease-out;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            animation: wave 2s infinite;
        }

        /* Animations */
        @keyframes containerFadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes messageAppear { from { opacity: 0; transform: translateY(20px) scale(0.95); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0.4); } 70% { box-shadow: 0 0 0 10px rgba(67, 97, 238, 0); } 100% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0); } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes badgePulse { 0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(67, 97, 238, 0.4); } 70% { transform: scale(1.05); box-shadow: 0 0 0 6px rgba(67, 97, 238, 0); } 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(67, 97, 238, 0); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes wave { 0%, 100% { transform: rotate(0deg); } 50% { transform: rotate(15deg); } }

        /* Scrollbars */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 3px; transition: background 0.3s ease; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.2); }

        @media (max-width: 768px) {
            .chat-container { margin: 0; border-radius: 0; height: 100vh; }
            .sidebar { width: 280px; }
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="sidebar">
            <div class="user-list">
                <?php foreach($users as $user): ?>
                    <div class="user-item" data-user-id="<?=$user->UserID?>">
                        <span><?=$user->UserName?></span>
                        <span class="unread-badge" style="display: none;">0</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="chat-main">
            <div class="chat-header">
                <h2>Select a user to start chatting</h2>
            </div>
            <div class="messages-container">
                <div class="empty-state">
                    <i>👋</i>
                    <p>Select a user from the sidebar to start chatting</p>
                </div>
            </div>
            <div class="chat-input" style="display: none;">
                <input type="text" placeholder="Type your message..." id="messageInput">
                <button onclick="sendMessage()">Send</button>
            </div>
        </div>
    </div>

    <script>
        let currentUserId = <?=$UserID?>;
        let currentChatUser = <?=isset($selected_user_id) ? $selected_user_id : 'null'?>;
        let lastMessageTime = {};
        
        // Initialize chat functionality
        document.addEventListener('DOMContentLoaded', function() {
            initializeChat();
            
            if (currentChatUser) {
                const userItem = document.querySelector(`.user-item[data-user-id="${currentChatUser}"]`);
                if (userItem) {
                    userItem.classList.add('active');
                    document.querySelector('.chat-header h2').textContent = '<?=isset($selected_user_name) ? $selected_user_name : ''?>';
                    document.querySelector('.chat-input').style.display = 'flex';
                    document.querySelector('.empty-state').style.display = 'none';
                    loadMessages(currentChatUser);
                }
            }
            
            // Setup polling intervals
            setInterval(() => {
                if (currentChatUser) checkNewMessages();
                updateUnreadCounts();
            }, 5000);

            // Initial counts check
            updateUnreadCounts();
        });

        function initializeChat() {
            // Add click handlers to user items
            document.querySelectorAll('.user-item').forEach(item => {
                item.addEventListener('click', () => {
                    selectUser(item.dataset.userId, item.querySelector('span').textContent);
                });
            });

            // Add enter key handler for input
            document.getElementById('messageInput').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') sendMessage();
            });
        }

        function selectUser(userId, userName) {
            window.location.href = `chat?user_id=${userId}`;
        }

        async function fetchData(url, options = {}) {
            try {
                const response = await fetch(url, options);
                return await response.json();
            } catch (error) {
                console.error(`Error fetching data from ${url}:`, error);
                return { success: false, message: 'Network or server error' };
            }
        }

        async function loadMessages(userId) {
            const result = await fetchData(`chat/getMessages?user_id=${userId}`);
            
            if (result.success) {
                if (result.data && Array.isArray(result.data)) {
                    displayMessages(result.data);
                    // Update last message time
                    if (result.data.length > 0) {
                        lastMessageTime[userId] = new Date(result.data[0].created_at);
                    }
                } else {
                    console.error('Invalid messages data structure:', result);
                }
            } else {
                console.error('Failed to load messages:', result.message);
            }
        }

        function displayMessages(messages) {
            if (!messages || !Array.isArray(messages)) {
                console.error('Invalid messages data:', messages);
                return;
            }

            const container = document.querySelector('.messages-container');
            container.innerHTML = '';

            // Sort messages (newest first)
            messages.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));

            messages.forEach(message => {
                container.appendChild(createMessageElement(message));
            });

            // Scroll to show newest messages
            container.scrollTop = 0;
        }

        function createMessageElement(message) {
            const isSentByMe = message.sender_id == currentUserId;
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${isSentByMe ? 'sent' : 'received'}`;
            messageDiv.dataset.messageId = message.id;
            
            const contentWrapper = document.createElement('div');
            contentWrapper.className = 'message-content-wrapper';
            
            // Add sender name for received messages
            if (!isSentByMe) {
                const senderName = document.createElement('div');
                senderName.className = 'message-sender';
                senderName.textContent = message.sender_name;
                contentWrapper.appendChild(senderName);
            }
            
            // Add message content
            const messageContent = document.createElement('div');
            messageContent.className = 'message-content';
            messageContent.textContent = message.message;
            contentWrapper.appendChild(messageContent);
            
            // Add edit input container (hidden by default)
            const editContainer = document.createElement('div');
            editContainer.className = 'edit-input-container';
            
            const editInput = document.createElement('input');
            editInput.type = 'text';
            editInput.className = 'edit-input';
            editInput.value = message.message;
            
            const editActions = document.createElement('div');
            editActions.className = 'edit-actions';
            
            const saveBtn = document.createElement('button');
            saveBtn.className = 'action-btn';
            saveBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg> Save';
            saveBtn.onclick = () => saveEdit(message.id, editInput.value);
            
            const cancelBtn = document.createElement('button');
            cancelBtn.className = 'action-btn';
            cancelBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg> Cancel';
            cancelBtn.onclick = () => cancelEdit(messageDiv);
            
            editActions.appendChild(saveBtn);
            editActions.appendChild(cancelBtn);
            
            editContainer.appendChild(editInput);
            editContainer.appendChild(editActions);
            contentWrapper.appendChild(editContainer);
            
            // Add message footer
            const messageFooter = document.createElement('div');
            messageFooter.className = 'message-footer';
            
            const messageTime = document.createElement('span');
            messageTime.className = 'message-time';
            messageTime.textContent = formatMessageTime(new Date(message.created_at));
            messageFooter.appendChild(messageTime);

            // Add seen indicator and action buttons for sent messages
            if (isSentByMe) {
                const seenStatus = document.createElement('span');
                seenStatus.className = 'message-seen-status';
                seenStatus.textContent = message.is_read == 1 ? ' • Seen' : '';
                messageFooter.appendChild(seenStatus);
                
                // Add edit and delete buttons
                const messageActions = document.createElement('div');
                messageActions.className = 'message-actions';
                
                const editBtn = document.createElement('button');
                editBtn.className = 'action-btn edit';
                editBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg> Edit';
                editBtn.onclick = (e) => {
                    e.stopPropagation();
                    startEdit(messageDiv);
                };
                
                const deleteBtn = document.createElement('button');
                deleteBtn.className = 'action-btn delete';
                deleteBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg> Delete';
                deleteBtn.onclick = (e) => {
                    e.stopPropagation();
                    deleteMessage(message.id);
                };
                
                messageActions.appendChild(editBtn);
                messageActions.appendChild(deleteBtn);
                messageFooter.appendChild(messageActions);
            }
            
            contentWrapper.appendChild(messageFooter);
            messageDiv.appendChild(contentWrapper);
            return messageDiv;
        }

        function formatMessageTime(date) {
            const now = new Date();
            const diff = now - date;
            const minutes = Math.floor(diff / 60000);
            const hours = Math.floor(diff / 3600000);
            const days = Math.floor(diff / 86400000);
            
            if (minutes < 1) return 'Just now';
            if (minutes < 60) return `${minutes}m ago`;
            if (hours < 24) return `${hours}h ago`;
            if (days === 1) return 'Yesterday';
            if (days < 7) return `${days}d ago`;
            return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }

        async function sendMessage() {
            const input = document.getElementById('messageInput');
            const message = input.value.trim();
            
            if (!message || !currentChatUser) return;

            const result = await fetchData('chat/send', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `receiver_id=${currentChatUser}&message=${encodeURIComponent(message)}`
            });
            
            if (result.success) {
                input.value = '';
                // Add new message to display
                const newMessage = {
                    id: result.data.id || Date.now(), // Use server ID if available
                    message: message,
                    sender_id: currentUserId,
                    receiver_id: currentChatUser,
                    created_at: result.data.created_at || new Date().toISOString(),
                    sender_name: '<?=$UserName?>', // Current user's name
                    is_read: 0
                };
                
                const container = document.querySelector('.messages-container');
                
                // Clear empty state if needed
                if (container.querySelector('.empty-state')) {
                    container.innerHTML = '';
                }
                
                // Add new message at the top (appears at bottom with column-reverse)
                container.insertBefore(createMessageElement(newMessage), container.firstChild);
                container.scrollTop = 0;
                
                // Refresh messages to ensure sync
                loadMessages(currentChatUser);
            } else {
                console.error('Failed to send message:', result.message);
                alert('Failed to send message. Please try again.');
            }
        }

        async function checkNewMessages() {
            if (!currentChatUser) return;

            const result = await fetchData(`chat/getMessages?user_id=${currentChatUser}`);
            
            if (result.success && result.data.length > 0) {
                const lastTime = lastMessageTime[currentChatUser];
                const newLastTime = new Date(result.data[0].created_at);
                
                if (!lastTime || newLastTime > lastTime) {
                    displayMessages(result.data);
                    lastMessageTime[currentChatUser] = newLastTime;
                }
            }
        }

        async function updateUnreadCounts() {
            const result = await fetchData('chat/getUnreadCounts');
            
            if (result.success && result.data) {
                // Update badge for each user
                document.querySelectorAll('.user-item').forEach(item => {
                    const userId = item.dataset.userId;
                    const badge = item.querySelector('.unread-badge');
                    const count = result.data[userId] || 0;
                    
                    badge.textContent = count;
                    badge.style.display = count > 0 ? 'inline' : 'none';
                });
            }
        }

        // Message editing functions
        function startEdit(messageDiv) {
            messageDiv.classList.add('editing');
            const editInput = messageDiv.querySelector('.edit-input');
            editInput.focus();
            // Position cursor at end of input
            editInput.selectionStart = editInput.selectionEnd = editInput.value.length;
        }
        
        function cancelEdit(messageDiv) {
            messageDiv.classList.remove('editing');
        }
        
        async function saveEdit(messageId, newText) {
            if (!newText.trim()) return;
            
            const result = await fetchData('chat/edit', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `message_id=${messageId}&message=${encodeURIComponent(newText)}`
            });
            
            if (result.success) {
                // Update the message in the UI
                const messageDiv = document.querySelector(`.message[data-message-id="${messageId}"]`);
                if (messageDiv) {
                    messageDiv.querySelector('.message-content').textContent = newText;
                    cancelEdit(messageDiv);
                }
            } else {
                console.error('Failed to edit message:', result.message);
                alert('Failed to edit message. Please try again.');
            }
        }
        
        async function deleteMessage(messageId) {
            if (!confirm('Are you sure you want to delete this message?')) return;
            
            const result = await fetchData('chat/delete', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `message_id=${messageId}`
            });
            
            if (result.success) {
                // Remove the message from the UI
                const messageDiv = document.querySelector(`.message[data-message-id="${messageId}"]`);
                if (messageDiv) messageDiv.remove();
            } else {
                console.error('Failed to delete message:', result.message);
                alert('Failed to delete message. Please try again.');
            }
        }
    </script>
</body>
</html>