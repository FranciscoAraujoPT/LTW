<?php
declare(strict_types=1);

header('Content-Type: application/json');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/chat.class.php');
require_once(__DIR__ . '/../database/user.class.php'); // Include the User class to fetch user details

$db = getDatabaseConnection();
$chatId = $_GET['chat_id'] ?? '';

// Ensure that the last_message_id is a valid integer or default to 0
$lastMessageId = isset($_GET['last_message_id']) ? (int) $_GET['last_message_id'] : 0; // Default to 0 if missing

if ($chatId !== '') {
    try {
        if ($lastMessageId === 0) {
            $messages = Chat::getChatMessages($db, $chatId); // fetch all messages
        } else {
            $messages = Chat::getNewChatMessages($db, $chatId, $lastMessageId); // fetch only new messages
        }

        if (empty($messages)) {
            echo json_encode([
                'messages' => [],
                'users' => []
            ]);
            exit;
        }

        // Get unique sender and receiver IDs from the first message (assuming consistent participants)
        $firstMsg = $messages[0];
        $senderId = $firstMsg['sender_id'];
        $receiverId = $firstMsg['receiver_id'];

        // Fetch user data once
        $sender = User::getUser($db, $senderId);
        $receiver = User::getUser($db, $receiverId);

        // Prepare structured response
        $response = [
            'messages' => $messages,
            'users' => [
                $senderId => [
                    'avatar' => $sender->avatar ?? '/../images/default_user_image.jpg',
                    'username' => $sender->username
                ],
                $receiverId => [
                    'avatar' => $receiver->avatar ?? '/../images/default_user_image.jpg',
                    'username' => $receiver->username
                ]
            ]
        ];

        echo json_encode($response);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to fetch messages.',
            'details' => $e->getMessage()
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Missing chat_id.']);
}
?>