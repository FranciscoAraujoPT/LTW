<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/service.class.php');

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/service.tpl.php');

$db = getDatabaseConnection();

$search = isset($_GET["search"]) ? $_GET["search"] : "";
$tag = isset($_GET["tag"]) ? $_GET["tag"] : "";
$order = isset($_GET["order"]) ? $_GET["order"] : "";

$listOfCss = ["../css/styles.css", "../css/all_services.css"];
$listOfScript = ["../js/login.js", "../js/service_pagination.js"];

drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);
drawServiceSearch($search, $tag, $order);
drawServices();
drawFooter($listOfScript);
?>