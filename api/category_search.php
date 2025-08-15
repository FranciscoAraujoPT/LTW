<?php
require_once(__DIR__ . '/../database/connection.db.php');

$db = getDatabaseConnection();
$query = $_GET['q'] ?? '';
$stmt = $db->prepare('SELECT id, name FROM categories WHERE name LIKE ? LIMIT 10');
$stmt->execute(['%' . $query . '%']);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($results);
?>