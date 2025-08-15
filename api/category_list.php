<?php
require_once(__DIR__ . '/../database/connection.db.php');

$db = getDatabaseConnection();
$stmt = $db->query('SELECT id, name FROM categories');
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($categories);
?>