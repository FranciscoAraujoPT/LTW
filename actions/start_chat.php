<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/chat.class.php');

$session = new Session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Token CSRF inválido.');
    }
}

$db = getDatabaseConnection();

$senderId = $session->getId();
$receiverId = isset($_GET['user_id']) ? (int) $_GET['user_id'] : 0;

if (!$senderId) {
    $session->addMessage('error', 'You must be logged in to start a chat.');
    header('Location: /pages/index.php');
    exit();
}

if (!$receiverId) {
    $session->addMessage('error', 'Invalid receiver.');
    header('Location: /pages/index.php');
    exit();
}


try {
    // Check if the chat already exists
    $chatId = Chat::getChatId($db, $senderId, $receiverId);

    if (!$chatId) {
        // Create it if not found
        $chatId = Chat::createChat($db, $senderId, $receiverId);
    }

    // Redirect to the chat
    header('Location: ../pages/chat.php?chat_id=' . $chatId);
    exit();
} catch (Exception $e) {
    $session->addMessage('error', 'An error occurred while starting the chat. Please try again later.');
    header('Location: /pages/index.php');
    exit();
}
?>