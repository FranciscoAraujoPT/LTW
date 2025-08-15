<?php
require_once(__DIR__ . '/../database/user.class.php');
function drawChatPage(PDO $db, Session $session, ?string $chatId, int $senderId, ?int $receiverId): void
{
    $sender = User::getUser($db, $senderId); // Sender is always needed
    $receiver = $receiverId ? User::getUser($db, $receiverId) : null;
    ?>
    <div id="chat-app">
        <!-- Left Sidebar: List of Chats -->
        <div id="chat-list-container">
            <h2>Chats</h2>
            <ul id="chat-list">
                <!-- Chat list items will be loaded here via JavaScript -->
            </ul>
        </div>

        <!-- Chat Area: Messages and Input -->
        <div id="chat-container" data-chat-id="<?= htmlspecialchars($chatId) ?>"
            data-sender='<?= json_encode(['id' => $sender->id, 'username' => $sender->username, 'avatar' => $sender->avatar]) ?>'
            data-receiver='<?= json_encode(['id' => $receiver->id, 'username' => $receiver->username, 'avatar' => $receiver->avatar]) ?>'>
            <?php if ($chatId && $receiver): ?>
                <!-- Chat Header -->
                <div id="chat-header">
                    <div class="profile-image small">
                        <img src="<?= $receiver->avatar ?? '/../images/default_user_image.jpg' ?>" alt="Receiver"
                            loading="lazy">
                    </div>
                    <div class="chat-username"><?= htmlspecialchars($receiver->username) ?></div>
                </div>

                <!-- Messages -->
                <div id="messages-container" data-last-message-id="0">
                    <!-- Messages will be loaded dynamically here -->
                </div>

                <!-- Input Form -->
                <form id="chat-form" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
                    <input type="hidden" name="receiver_id" value="<?= htmlspecialchars($receiverId) ?>">
                    <input type="hidden" name="chat_id" value="<?= htmlspecialchars($chatId) ?>">
                    <textarea id="chat-message" name="message" placeholder="Type a message..." required></textarea>
                    <button class="send-message" type="submit">Send</button>
                </form>
            <?php else: ?>
                <!-- Optional: empty state placeholder -->
                <div id="messages-container"
                    style="display: flex; justify-content: center; align-items: center; flex: 1; color: #888;">
                    <p>Select a chat to start messaging</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php } ?>

<?php function drawChatMenu(array $chats, int $senderId)
{ ?>
    <main class="messages-page">
        <h2>Chats</h2>
        <?php if (empty($chats)): ?>
            <p class="no-chats">No chat started yet.</p>
        <?php else: ?>
            <ul class="chat-list">
                <?php foreach ($chats as $chat):
                    $chatWith = ($chat['user1_id'] == $senderId)
                        ? ['username' => $chat['user2_username'], 'avatar' => $chat['user2_avatar']]
                        : ['username' => $chat['user1_username'], 'avatar' => $chat['user1_avatar']];
                    ?>
                    <li>
                        <a href="/pages/chat.php?chat_id=<?= htmlspecialchars($chat['chat_id']) ?>" class="chat-list-item">
                            <img src="<?= $chatWith['avatar'] ?? '/images/default_user_image.jpg' ?>" alt="Avatar">
                            <span><?= htmlspecialchars($chatWith['username']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>
<?php } ?>