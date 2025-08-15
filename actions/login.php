<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Token CSRF inválido.');
    }
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');

$db = getDatabaseConnection();

if (!isset($_POST['Email']) || !isset($_POST['Password'])) {
    $session->addMessage('error', 'Email and password are required.');
    header('Location: /pages/index.php');
    exit();
}

$email = trim($_POST['Email']);
$password = $_POST['Password'];

// Buscar o utilizador pelo email
$user = User::getUserByEmail($db, $email);

if (!$user || !password_verify($password, $user->password)) {
    $session->addMessage('error', 'Wrong email or password!');
    header('Location: /pages/index.php');
    exit();
}

// Login com sucesso
$session->setId($user->id);
$session->setName($user->name);
$session->setAvatar($user->avatar);
$session->setAdmin((int) $user->is_admin);
$session->addMessage('success', 'Login successful!');

header('Location: ' . $_SERVER['HTTP_REFERER']);
exit();
?>