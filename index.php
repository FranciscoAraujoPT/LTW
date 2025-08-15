<?php
$requested = $_SERVER['REQUEST_URI'];

$path = parse_url($requested, PHP_URL_PATH);
$file = __DIR__ . $path;

if ($path == '/index.php' || $path == '/') {
    header('Location: /pages/index.php');
    exit();
}

if (file_exists($file) && !is_dir($file)) {
    return false;
}

require_once(__DIR__ . '/templates/common.tpl.php');

http_response_code(404);

require_once(__DIR__ . '/utils/session.php');
$session = new Session();

$listOfCss = ["../css/styles.css"];
$listOfScript = ["../js/login.js"];

drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);
drawError404();
drawFooter($listOfScript);
?>