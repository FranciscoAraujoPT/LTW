<?php
require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/stripe_helper.php');
require_once(__DIR__ . '/../../database/connection.db.php');
require_once(__DIR__ . '/../../database/service.class.php');

$session = new Session();

if (!$session->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$serviceId = (int) ($data['serviceId'] ?? 0);

if (!$serviceId) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing service ID']);
    exit;
}

try {
    $db = getDatabaseConnection();
    $service = Service::getService($db, $serviceId);

    if (!$service) {
        http_response_code(404);
        echo json_encode(['error' => 'Service not found']);
        exit;
    }

    $stripeSession = createCheckoutSession($service->title, $service->price, $session->getId(), $serviceId);

    echo json_encode([
        'id' => $stripeSession->id,
        'serviceId' => $serviceId
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>