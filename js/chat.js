document.addEventListener('DOMContentLoaded', function () {
    let chatId = document.querySelector('#chat-container').dataset.chatId;
    const sender = JSON.parse(document.querySelector('#chat-container').dataset.sender);
    const receiver = JSON.parse(document.querySelector('#chat-container').dataset.receiver);
    const messagesDiv = document.querySelector('#messages-container');
    const chatForm = document.querySelector('#chat-form');
    const chatMessageInput = document.querySelector('#chat-message');
    const chatListContainer = document.getElementById('chat-list');
    const csrfToken = document.querySelector('input[name="csrf_token"]').value;
    let messageId = 0;

    function escapeHtml(text) {
        return text.replace(/[&<>"']/g, m => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[m]);
    }

    function updateChatHeader(newReceiver) {
        const header = document.getElementById('chat-header');
        const profileImage = header.querySelector('.profile-image img');
        const usernameDiv = header.querySelector('.chat-username');

        profileImage.src = newReceiver.avatar || '/../images/default_user_image.jpg';
        usernameDiv.textContent = escapeHtml(newReceiver.username);
    }

    // Fetch the list of chats when the page loads
    fetch('/../api/get_chats.php')
        .then(response => response.json())
        .then(data => {
            if (data.chats && data.chats.length > 0) {
                data.chats.forEach(chat => {
                    const chatItem = document.createElement('li');
                    const chatPartner = chat.user1_id === sender.id ? chat.user2_username : chat.user1_username;
                    chatItem.textContent = escapeHtml(chatPartner);
                    chatItem.dataset.chatId = chat.chat_id;
                    chatItem.dataset.chatPartner = chatPartner;

                    chatListContainer.appendChild(chatItem);

                    chatItem.addEventListener('click', function () {
                        chatId = chat.chat_id;

                        // Update receiver info
                        receiver.id = chat.user1_id === sender.id ? chat.user2_id : chat.user1_id;
                        receiver.username = chat.user1_id === sender.id ? chat.user2_username : chat.user1_username;
                        receiver.avatar = chat.user1_id === sender.id ? chat.user2_avatar : chat.user1_avatar;

                        updateChatHeader(receiver);

                        fetchNewMessages(0);
                    });
                });
            } else {
                chatListContainer.innerHTML = '<li>No chats found.</li>';
            }
        })
        .catch(error => {
            console.error('Error fetching chats:', error);
        });

    // Function to render messages dynamically
    function renderMessages(messages, currentUserId) {
        messages.forEach(msg => {
            const isSender = msg.sender_id === currentUserId;
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('messages', isSender ? 'sent' : 'received');

            const profileImageDiv = document.createElement('div');
            profileImageDiv.classList.add('profile-image');
            const img = document.createElement('img');
            const userAvatar = msg.sender_id === sender.id ? sender.avatar : receiver.avatar;
            img.src = userAvatar || '/../images/default_user_image.jpg';
            img.alt = 'Profile';
            profileImageDiv.appendChild(img);

            const messageMetaDiv = document.createElement('div');
            messageMetaDiv.classList.add('message-meta');
            const bubbleDiv = document.createElement('div');
            bubbleDiv.classList.add('message-bubble');

            const contentDiv = document.createElement('div');
            contentDiv.classList.add('message-content');
            contentDiv.textContent = escapeHtml(msg.content);  // ESCAPE here
            bubbleDiv.appendChild(contentDiv);

            const timeDiv = document.createElement('div');
            timeDiv.classList.add('message-time');
            const sentAtDate = new Date(msg.sent_at + 'Z');
            if (!isNaN(sentAtDate)) {
                timeDiv.textContent = sentAtDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            } else {
                timeDiv.textContent = "Invalid date";
            }

            messageMetaDiv.appendChild(bubbleDiv);
            messageMetaDiv.appendChild(timeDiv);
            messageDiv.appendChild(profileImageDiv);
            messageDiv.appendChild(messageMetaDiv);

            // Append the new message to the messages container
            messagesDiv.appendChild(messageDiv);
        });
    }

    // Function to fetch new messages
    function fetchNewMessages(lastMessageId) {
        if (lastMessageId == 0) {
            messagesDiv.innerHTML = '';
        }

        fetch(`/../api/fetch_messages.php?chat_id=${chatId}&last_message_id=${lastMessageId}`)
            .then(response => response.json())
            .then(data => {
                if (data.messages && data.messages.length > 0) {
                    renderMessages(data.messages, sender.id);
                    messageId = data.messages[data.messages.length - 1].id;
                    messagesDiv.scrollTop = messagesDiv.scrollHeight;  // Scroll to the bottom
                }
            });
    }

    if (chatForm) {
        // Send message when form is submitted
        chatForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const messageContent = chatMessageInput.value.trim();
            if (messageContent) {
                fetch('/../api/send_message.php', {
                    method: 'POST',
                    body: new URLSearchParams({
                        'chat_id': chatId,
                        'sender_id': sender.id,
                        'receiver_id': receiver.id,
                        'message': messageContent,
                        'csrf_token': csrfToken
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            chatMessageInput.value = '';
                            fetchNewMessages(messageId);
                        } else {
                            alert('Error sending message');
                        }
                    });
            }
        });
    }

    chatMessageInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault(); // Prevent newline
            chatForm.dispatchEvent(new Event('submit')); // Trigger submit
        }
    });

    fetchNewMessages(0); // Initial fetch on load
    setTimeout(() => messagesDiv.scrollTop = messagesDiv.scrollHeight, 100);  // Scroll to the bottom
    setInterval(() => fetchNewMessages(messageId), 3000);  // Poll every 3 seconds
});
