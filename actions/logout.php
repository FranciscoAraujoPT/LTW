<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Token CSRF inválido.');
    }
}

$session->logout();

header('Location: ' . $_SERVER['HTTP_REFERER']);
?>