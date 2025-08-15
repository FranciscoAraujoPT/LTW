<?php
require_once(__DIR__ . '/../../database/connection.db.php');
require_once(__DIR__ . '/../../utils/stripe_helper.php');
require_once(__DIR__ . '/../../database/purchased.class.php');

$db = getDatabaseConnection();
$endpoint_secret = '';

$payload = @file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];

try {
    $event = \Stripe\Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
} catch (Exception $e) {
    http_response_code(400);
    exit();
}

if ($event->type === 'checkout.session.completed') {
    $session = $event->data->object;
    $userId = $session->metadata->user_id ?? null;
    $serviceId = $session->metadata->service_id ?? 0;

    if ($userId && $serviceId) {
        try {
            // Record the purchase in the database
            Purchased::create($db, (int) $userId, (int) $serviceId);
        } catch (Exception $e) {
            error_log("Failed to record purchase: " . $e->getMessage());
            http_response_code(500);
            exit();
        }
    }
}

http_response_code(200);
?>