<?php
declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/purchased.class.php');

$session = new Session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Token CSRF inválido.');
    }
}

if (!$session->isLoggedIn()) {
    header('Location: /pages/login.php');
    exit();
}

$db = getDatabaseConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['purchase_id'])) {
    $purchaseId = (int) $_POST['purchase_id'];

    // Get purchase by id
    $purchase = Purchased::getById($db, $purchaseId);
    if ($purchase) {
        // Check that current user owns the service to prevent unauthorized toggling
        $stmt = $db->prepare('SELECT user_id FROM services WHERE id = :service_id');
        $stmt->bindValue(':service_id', $purchase->service_id, PDO::PARAM_INT);
        $stmt->execute();
        $ownerId = (int) $stmt->fetchColumn();

        if ($ownerId === $session->getId()) {
            // Toggle delivered status
            $newDeliveredStatus = !$purchase->delivered;

            $stmt = $db->prepare('UPDATE purchases SET delivered = :delivered WHERE id = :id');
            $stmt->bindValue(':delivered', $newDeliveredStatus ? 1 : 0, PDO::PARAM_INT);
            $stmt->bindValue(':id', $purchaseId, PDO::PARAM_INT);
            $stmt->execute();
        }
    }
}

header('Location: /pages/creator_dashboard.php');
exit();
