<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Token CSRF inválido.');
    }
}

if ($session->isLoggedIn()) {
    $session->addMessage('error', 'Please log out before sign in.');
    header('Location: /pages/index.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');

$db = getDatabaseConnection();

if (empty($_POST['Name']) || empty($_POST['Email']) || empty($_POST['Password']) || empty($_POST['Confirm_password'])) {
    $session->addMessage('error', 'All fields are required.');
    header('Location: /pages/index.php');
    exit();
}

$name = trim($_POST['Name']);
$email = trim($_POST['Email']);
$password = $_POST['Password'];
$confirmPassword = $_POST['Confirm_password'];

if ($password !== $confirmPassword) {
    $session->addMessage('error', 'Passwords do not match!');
    header('Location: /pages/index.php');
    exit();
}

if (User::existsEmail($db, $email)) {
    $session->addMessage('error', 'Email already registered!');
    header('Location: /pages/index.php');
    exit();
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Criação do utilizador com valores padrão
$newUser = new User(
    id: 0,
    name: $name,
    username: strtolower(str_replace(' ', '_', $name)),
    email: strtolower($email),
    password: $hashedPassword,
    avatar: '/images/default_user_image.jpg',  // <-- relativo ao servidor
    is_admin: 0
);

// Inserir na BD
$newUser->signup($db);

if ($newUser->id === 0) {
    $session->addMessage('error', 'Failed to create account. Please try again.');
    header('Location: /pages/index.php');
    exit();
}

// Login imediato após registo
$session->setId($newUser->id);
$session->setName($newUser->name);
$session->setAvatar($newUser->avatar);
$session->setAdmin($newUser->is_admin);  // <-- esta linha era o que faltava
$session->addMessage('success', 'Signup successful!');

header('Location: /pages/profile.php?id=' . $newUser->id);
exit();
?>