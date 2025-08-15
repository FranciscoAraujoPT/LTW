<?php
declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/service.tpl.php');
require_once(__DIR__ . '/../templates/admin.tpl.php');

$db = getDatabaseConnection();

$message = '';
$messages = $session->getMessages();

if (!$session->isLoggedIn() || !$session->isAdmin()) {
  header('Location: index.php');
  exit();
}

$usersPerPage = 10;
$totalUsersStmt = $db->query('SELECT COUNT(*) FROM users');
$totalUsers = (int) $totalUsersStmt->fetchColumn();
$totalPages = (int) ceil($totalUsers / $usersPerPage);

$currentPage = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($currentPage < 1) {
  $currentPage = 1;
}
if ($currentPage > $totalPages && $totalPages > 0) {
  $currentPage = $totalPages;
}

$offset = ($currentPage - 1) * $usersPerPage;

$stmt = $db->prepare('SELECT id, name, email, is_admin FROM users ORDER BY id ASC LIMIT ? OFFSET ?');
$stmt->bindValue(1, $usersPerPage, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!isset($_POST['csrf_token']) || !$session->verifyCSRFToken($_POST['csrf_token'])) {
    $message = "Invalid CSRF token. Request blocked.";
    exit();
  }

  if (isset($_POST['make_admin'])) {
    $userId = (int) $_POST['user_id'];
    $stmt = $db->prepare('SELECT id FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    if ($stmt->fetch()) {
      $stmt = $db->prepare('UPDATE users SET is_admin = 1 WHERE id = ?');
      $stmt->execute([$userId]);
      $message = "User #$userId promoted to admin.";
    } else {
      $message = "User ID #$userId not found.";
    }
  }

  if (isset($_POST['new_category'])) {
    $categoryName = trim($_POST['category']);
    if (empty($categoryName)) {
      $message = "Category name cannot be empty.";
    } else {
      $stmt = $db->prepare('SELECT 1 FROM categories WHERE LOWER(name) = LOWER(?)');
      $stmt->execute([$categoryName]);
      if ($stmt->fetchColumn()) {
        $message = "Category '$categoryName' already exists.";
      } else {
        $stmt = $db->prepare('INSERT INTO categories (name) VALUES (?)');
        if ($stmt->execute([$categoryName])) {
          $message = "Category '$categoryName' added successfully.";
        } else {
          $message = "Failed to add category '$categoryName'.";
        }
      }
    }
  }

  if (isset($_POST['edit_category'])) {
    $categoryId = (int) $_POST['category_id'];
    $newName = trim($_POST['new_category_name']);

    if (empty($newName)) {
      $message = "New category name cannot be empty.";
    } else {
      $stmt = $db->prepare('SELECT id FROM categories WHERE id = ?');
      $stmt->execute([$categoryId]);
      if (!$stmt->fetch()) {
        $message = "Category ID #$categoryId not found.";
      } else {
        $stmt = $db->prepare('SELECT 1 FROM categories WHERE LOWER(name) = LOWER(?) AND id != ?');
        $stmt->execute([$newName, $categoryId]);
        if ($stmt->fetchColumn()) {
          $message = "Category name '$newName' already exists for another category.";
        } else {
          $stmt = $db->prepare('UPDATE categories SET name = ? WHERE id = ?');
          if ($stmt->execute([$newName, $categoryId])) {
            $message = "Category #$categoryId updated to '$newName'.";
          } else {
            $message = "Failed to update category #$categoryId.";
          }
        }
      }
    }
  }

  if (isset($_POST['delete_category'])) {
    $categoryId = (int) $_POST['delete_category_id'];

    $stmt = $db->prepare('SELECT id FROM categories WHERE id = ?');
    $stmt->execute([$categoryId]);
    if (!$stmt->fetch()) {
      $message = "Category ID #$categoryId not found.";
    } else {
      try {
        $stmt = $db->prepare('DELETE FROM service_categories WHERE category_id = ?');
        $stmt->execute([$categoryId]);

        $stmt = $db->prepare('DELETE FROM categories WHERE id = ?');
        if ($stmt->execute([$categoryId])) {
          $message = "Category #$categoryId deleted successfully.";
        } else {
          $message = "Failed to delete category #$categoryId.";
        }
      } catch (PDOException $e) {
        $message = "Failed to delete category #$categoryId. It might be linked to existing services or an internal error occurred.";
      }
    }
  }
}

$categoriesStmt = $db->query('SELECT id, name FROM categories ORDER BY name ASC');
$categories = $categoriesStmt->fetchAll(PDO::FETCH_ASSOC);

$listOfCss = ["../css/styles.css", "../css/admin.css"];
$listOfScript = ["../js/login.js"];

drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);
showErrorMessages($messages);
drawAdmin($session, $message, $categories, $users, $currentPage, $totalPages);
drawFooter($listOfScript); ?>