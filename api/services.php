<?php
declare(strict_types=1);
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/service.class.php');
require_once(__DIR__ . '/../database/user.class.php');

$db = getDatabaseConnection();

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$search = $_GET['search'] ?? '';
$tag = $_GET['tag'] ?? '';
$order = $_GET['order'] ?? '';
$perPage = 20;
$offset = ($page - 1) * $perPage;

$total = Service::countSearchServices($db, $search, $tag);
$services = Service::searchServices($db, $search, $tag, $order, $perPage, $offset);

$data = [];

foreach ($services as $service) {
    $data[] = [
        'id' => $service->id,
        'title' => $service->title,
        'image' => $service->image ?: '../images/default_user_image.jpg',
        'introduction' => $service->introduction,
        'published' => $service->published->format('Y-m-d'),
        'author' => User::getUser($db, $service->user_id)->name
    ];
}

echo json_encode([
    'services' => $data,
    'currentPage' => $page,
    'totalPages' => ceil($total / $perPage)
]);
?>