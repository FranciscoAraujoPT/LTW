<?php
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/service.class.php');

$session = new Session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Token CSRF inválido.');
    }
}

$db = getDatabaseConnection();

if (!$session->isLoggedIn()) {
    die('Unauthorized');
}

// Retrieve and sanitize form data
$title = $_POST['title'] ?? '';
$categories = $_POST['categories'] ?? [];
$price = floatval($_POST['price'] ?? 0);
$introduction = $_POST['introduction'] ?? '';
$fulltext = $_POST['fulltext'] ?? '';
$serviceId = isset($_POST['id']) ? intval($_POST['id']) : null;

$imagePath = '';
$oldImagePath = '';

// If editing, get the old image path before update
if ($serviceId) {
    $stmt = $db->prepare('SELECT image FROM services WHERE id = ? AND user_id = ?');
    $stmt->execute([$serviceId, $session->getId()]);
    $old = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($old) {
        $oldImagePath = $old['image'];
    } else {
        die('Service not found or unauthorized');
    }
}

// Handle image upload
if (!empty($_FILES['image']['name'])) {
    $uploadDir = __DIR__ . '/../images/services/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $filename = uniqid() . '_' . basename($_FILES['image']['name']);
    $targetPath = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
        $imagePath = '/images/services/' . $filename;

        // Delete old image if exists and different from new one
        if ($oldImagePath && $oldImagePath !== $imagePath) {
            $oldImageFullPath = __DIR__ . '/../' . ltrim($oldImagePath, '/');
            if (file_exists($oldImageFullPath)) {
                unlink($oldImageFullPath);
            }
        }
    }
}

if ($serviceId) {
    // Update existing service
    $query = 'UPDATE services SET title = ?, price = ?, introduction = ?, fulltext = ?';
    $params = [$title, $price, $introduction, $fulltext];

    if ($imagePath) {
        $query .= ', image = ?';
        $params[] = $imagePath;
    }

    $query .= ' WHERE id = ? AND user_id = ?';
    $params[] = $serviceId;
    $params[] = $session->getId();

    $stmt = $db->prepare($query);
    $stmt->execute($params);
} else {
    // Insert new service
    $stmt = $db->prepare('INSERT INTO services (title, published, user_id, image, price, introduction, fulltext) VALUES (?, CURRENT_TIMESTAMP, ?, ?, ?, ?, ?)');
    $stmt->execute([$title, $session->getId(), $imagePath, $price, $introduction, $fulltext]);
    $serviceId = $db->lastInsertId();
}

// Handle category associations
$finalCategoryIds = [];

foreach ($categories as $cat) {
    if (is_numeric($cat)) {
        $finalCategoryIds[] = intval($cat);
    } else {
        // Check if category already exists
        $stmt = $db->prepare('SELECT id FROM categories WHERE name = ?');
        $stmt->execute([$cat]);
        $existing = $stmt->fetch();

        if ($existing) {
            $finalCategoryIds[] = intval($existing['id']);
        } else {
            // Insert new category
            $stmt = $db->prepare('INSERT INTO categories (name) VALUES (?)');
            $stmt->execute([$cat]);
            $finalCategoryIds[] = intval($db->lastInsertId());
        }
    }
}

// Remove old categories if editing
$stmt = $db->prepare('DELETE FROM service_categories WHERE service_id = ?');
$stmt->execute([$serviceId]);

// Insert selected category links
$stmt = $db->prepare('INSERT INTO service_categories (service_id, category_id) VALUES (?, ?)');
foreach ($finalCategoryIds as $catId) {
    $stmt->execute([$serviceId, $catId]);
}

// Redirect to the service page
header("Location: /pages/service.php?id=" . $serviceId);
exit();
?>