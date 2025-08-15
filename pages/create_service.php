<?php
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/service.tpl.php');
require_once(__DIR__ . '/../database/service.class.php');

$session = new Session();
$db = getDatabaseConnection();

if (!$session->isLoggedIn()) {
    header('Location: /pages/index.php');
    exit();
}

$serviceId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$service = $serviceId ? Service::getService($db, $serviceId) : null;

if ($service && $service->user_id !== $session->getId()) {
    die('Unauthorized');
}

$listOfCss = ["../css/styles.css", "../css/service.css"];
$listOfScript = ["../js/login.js", "../js/create_service.js"];

drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);
drawEditServiceForm($db, $session, $service);
drawFooter($listOfScript);
?>