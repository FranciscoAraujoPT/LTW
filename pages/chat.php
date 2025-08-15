<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../database/chat.class.php');
require_once(__DIR__ . '/../templates/chat.tpl.php');

$session = new Session();
$db = getDatabaseConnection();

// Get the current logged-in user's ID from session
$senderId = $session->getId();
$chatId = $_GET['chat_id'] ?? '';

// Validate chat ID format
if (!preg_match('/^[a-f0-9]{32}$/', $chatId)) {
    drawError404();
    exit();
}

// Fetch the chat details
$stmt = $db->prepare('SELECT * FROM chats WHERE chat_id = ?');
$stmt->execute([$chatId]);
$chat = $stmt->fetch(PDO::FETCH_ASSOC);

// Security check: is the logged-in user part of the chat?
if (!$chat || ((int) $chat['user1_id'] !== $senderId && (int) $chat['user2_id'] !== $senderId)) {
    drawError404();
    exit();
}

$listOfCss = ["../css/styles.css", "../css/chat.css"];
$listOfScript = ["../js/login.js", "../js/chat.js"];

drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);
$receiverId = ($chat['user1_id'] === $senderId) ? (int) $chat['user2_id'] : (int) $chat['user1_id'];
drawChatPage($db, $session, $chatId, $senderId, $receiverId);
drawFooter($listOfScript);
?>