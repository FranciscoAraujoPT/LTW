<?php
declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();


require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/profile.tpl.php');
require_once(__DIR__ . '/../database/user.class.php');

$db = getDatabaseConnection();

if (!$session->isLoggedIn()) {
  header('Location: /pages/index.php');
  exit();
}

$user_id = $session->getId();
$user = User::getUser($db, $user_id);

if (!$user) {
  header('Location: /pages/index.php');
  exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!$session->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    die('Token CSRF inválido.');
  }

  $name = trim($_POST['name']);
  $username = trim($_POST['username']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  $check = $db->prepare('SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?');
  $check->execute([$username, $email, $user_id]);

  if ($check->fetch()) {
    $message = 'Username or email are already in use.';
  } else {
    if (!empty($password)) {
      User::updateUserWithPassword($db, $user_id, $name, $username, $email, $password);
    } else {
      User::updateUser($db, $user_id, $name, $username, $email);
    }

    $session->setName($name);
    $message = 'Successfully updated!';

    $user->name = $name;
    $user->username = $username;
    $user->email = $email;
  }

  if (isset($_FILES['avatar'])) {
    $file = $_FILES['avatar'];
    if ($file['error'] === UPLOAD_ERR_OK && is_uploaded_file($file['tmp_name'])) {
      $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
      $allowed = ['jpg', 'jpeg', 'png', 'gif'];

      if (in_array(strtolower($ext), $allowed)) {
        $newFilename = 'avatar_' . $user_id . '.' . $ext;
        $relativePath = "/images/avatars/$newFilename";
        $uploadPath = __DIR__ . '/../images/avatars/' . $newFilename;

        move_uploaded_file($file['tmp_name'], $uploadPath);

        $stmt = $db->prepare('UPDATE users SET avatar = ? WHERE id = ?');
        $stmt->execute([$relativePath, $user_id]);

        $user->avatar = $relativePath;
        $session->setAvatar($relativePath);
      }
    }
  }
}

$listOfCss = ["../css/styles.css", "../css/profile.css"];
$listOfScript = ["../js/login.js"];

drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);
drawEditProfile($session, $user, $message);
drawFooter($listOfScript);
?>