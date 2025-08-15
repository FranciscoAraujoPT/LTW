<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/service.class.php');

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/profile.tpl.php');

$db = getDatabaseConnection();

$listOfCss = ["../css/styles.css", "../css/profile.css"];
$listOfScript = ["../js/login.js"];

$id = isset($_GET['id']) ? (int) $_GET['id'] : -1;
drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);

if ($id >= 0) {
    $user = User::getUser($db, $id);
    $services = Service::getServicesByUserId($db, $id);
    drawProfile($session, $user, $services);
} else {
    drawError404();
}

drawFooter($listOfScript);
?>