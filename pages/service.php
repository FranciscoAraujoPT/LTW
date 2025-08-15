<?php
declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
require_once(__DIR__ . '/../utils/session.php');
$session = new Session();
$messages = $session->getMessages();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/service.class.php');
require_once(__DIR__ . '/../database/comments.class.php');

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/service.tpl.php');

$db = getDatabaseConnection();

$listOfCss = ["../css/styles.css", "../css/service.css"];

$listOfScript = ["https://js.stripe.com/v3/", "../js/login.js", "../js/stripe.js", "../js/rating.js"];

$id = isset($_GET['id']) ? (int) $_GET['id'] : -1;
$userId = $session->isLoggedIn() ? $session->getId() : 0;

drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);
showErrorMessages($messages);

if ($id >= 0) {
    $service = Service::getService($db, $id);
    if (!$service) {
        drawError404();
        drawFooter($listOfScript);
        exit;
    }

    $comments = Comment::getCommentsByService($db, $id);


    $canComment = false;
    if ($userId > 0) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM purchases WHERE user_id = ? AND service_id = ?");
        $stmt->execute([$userId, $id]);
        $canComment = $stmt->fetchColumn() > 0;
    }

    drawService($db, $session, $service, $comments, $userId, $canComment);
} else {
    drawError404();
}

drawFooter($listOfScript);
?>