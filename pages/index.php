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

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/service.tpl.php');

$db = getDatabaseConnection();

$services = Service::getServices($db, 8);

$listOfCss = ["../css/styles.css"];
$listOfScript = ["../js/login.js"];

drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);
showErrorMessages($messages);
drawWelcome($session);
drawFooter($listOfScript);
?>