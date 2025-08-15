<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/chat.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/chat.tpl.php');

$session = new Session();

if (!$session->isLoggedIn()) {
  $session->addMessage('error', 'You must be logged in to see the chats.');
  header('Location: /pages/index.php');
  exit();
}

$db = getDatabaseConnection();

$senderId = $session->getId();
$chats = Chat::getUserChats($db, $senderId);

$listOfCss = ["../css/styles.css"];
$listOfScript = ["../js/login.js"];

drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);
drawChatMenu($chats, $senderId);
drawFooter($listOfScript);
?>