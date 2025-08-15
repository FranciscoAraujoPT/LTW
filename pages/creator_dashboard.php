<?php
declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/service.tpl.php');
require_once(__DIR__ . '/../database/purchased.class.php');
require_once(__DIR__ . '/../database/service.class.php');

$session = new Session();
$db = getDatabaseConnection();

if (!$session->isLoggedIn()) {
    header('Location: /pages/index.php');
    exit();
}

$userId = $session->getId();
$sales = Purchased::getBySellerId($db, $userId);

$listOfCss = ["../css/styles.css", "../css/creator_dashboard.css"];
$listOfScript = ["../js/login.js"];

drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);
drawCreatorDashboard($session, $sales);
drawFooter($listOfScript);
?>