<?php
declare(strict_types=1);

header('Content-Type: application/json');
require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/chat.class.php');

$session = new Session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Wrong token.']);
        exit();
    }
}

$db = getDatabaseConnection();

// Get the sender's ID from the session
$senderId = $session->getId();
$receiverId = (int) ($_POST['receiver_id'] ?? 0);
$chatId = $_POST['chat_id'] ?? '';
$content = trim($_POST['message'] ?? '');

if ($senderId && $receiverId && $content !== '' && $chatId !== '') {
    try {
        // Insert the message into the database
        $stmt = $db->prepare('INSERT INTO messages (chat_id, sender_id, receiver_id, content, sent_at) VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)');
        $stmt->execute([$chatId, $senderId, $receiverId, $content]);

        // Get the sent_at timestamp in ISO 8601 format
        $sentAt = (new DateTime())->format('Y-m-d H:i:s');

        // Respond with the message details
        echo json_encode([
            'success' => true,
            'chat_id' => $chatId,
            'receiver_id' => $receiverId,
            'content' => $content,
            'sender_id' => $senderId,
            'sent_at' => $sentAt  // Include the formatted timestamp
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Failed to send message.',
            'details' => $e->getMessage()
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid input.']);
}
?>