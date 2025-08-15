<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/chat.class.php');

$session = new Session();
$db = getDatabaseConnection();

// Check if the user is logged in
if (!$session->isLoggedIn()) {
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

$userId = $session->getId();

// Fetch the list of chats for the logged-in user
try {
    $chats = Chat::getUserChats($db, $userId);
    echo json_encode(['chats' => $chats]);
} catch (Exception $e) {
    echo json_encode(['error' => 'Failed to fetch chats', 'details' => $e->getMessage()]);
}
?>