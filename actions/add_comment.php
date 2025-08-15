<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Token CSRF inválido.');
    }
}

if (!$session->isLoggedIn()) {
    header('Location: ../pages/login.php');
    exit;
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/comments.class.php'); // Adicionar Comments.class.php
require_once(__DIR__ . '/../database/purchased.class.php'); // Adicionar Purchased.class.php (já deve estar lá)

$db = getDatabaseConnection();

$userId = $session->getId();
$serviceId = isset($_POST['service_id']) ? (int) $_POST['service_id'] : 0;
$text = trim($_POST['comment'] ?? '');
$rating = isset($_POST['rating']) ? (int) $_POST['rating'] : 0;

if ($rating < 0 || $rating > 5) {
    header("Location: ../pages/service.php?id=$serviceId&error=invalid_rating");
    exit;
}

if ($serviceId <= 0) {
    $session->addMessage('error', 'Service not found.');
    header("Location: ../pages/service.php?id=$serviceId");
    exit;
}

if (empty($text)) {
    $session->addMessage('error', 'No text in the comment.');
    header("Location: ../pages/service.php?id=$serviceId");
    exit;
}

// Check if user purchased this service
$stmt = $db->prepare("SELECT COUNT(*) FROM purchases WHERE user_id = ? AND service_id = ?");
$stmt->execute([$userId, $serviceId]);
if ($stmt->fetchColumn() === 0) {
    $session->addMessage('error', "The user didn't buy the product.");
    header("Location: ../pages/service.php?id=$serviceId");
    exit;
}

// Criar um novo objeto Comment
$newComment = new Comment(
    id: 0, // ID 0 para novo comentário
    serviceId: $serviceId,
    user_id: $userId,
    published: new DateTime(), // Data atual
    text: $text,
    rating: $rating
);

// Salvar o comentário no banco de dados
$newComment->save($db);

header("Location: ../pages/service.php?id=$serviceId#comments");
exit;
?>