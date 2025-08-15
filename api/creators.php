<?php
declare(strict_types=1);
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');

$db = getDatabaseConnection();

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$search = $_GET['search'] ?? '';
$search = trim($search);

if ($search !== '') {
    $total = User::countUsersBySearch($db, $search);
    $users = User::getUsersPageBySearch($db, $perPage, $offset, $search);
} else {
    $total = User::countUsers($db);
    $users = User::getUsersPage($db, $perPage, $offset);
}

$data = [];
foreach ($users as $user) {
    $data[] = [
        'id' => $user->id,
        'name' => $user->name,
        'username' => $user->username,
        'avatar' => $user->avatar ?: '../images/default_user_image.jpg'
    ];
}

echo json_encode([
    'users' => $data,
    'currentPage' => $page,
    'totalPages' => (int) ceil($total / $perPage),
]);
