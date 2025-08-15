<?php
declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/service.tpl.php');
require_once(__DIR__ . '/../database/purchased.class.php');
require_once(__DIR__ . '/../database/service.class.php');

$session = new Session();
$db = getDatabaseConnection();

if (!$session->isLoggedIn()) {
    header('Location: /pages/index.php');
    exit();
}

$rawPurchases = Purchased::getByUser($db, $session->getId());
$purchases = [];

foreach ($rawPurchases as $purchase) {
    $service = Service::getService($db, $purchase->service_id);
    if ($service) {
        $creator = User::getUser($db, $service->user_id);
        if ($creator) {
            $purchases[] = [
                'purchase' => $purchase,
                'service' => $service,
                'creator' => $creator
            ];
        }
    }
}

$listOfCss = ["../css/styles.css", "../css/purchased_services.css"];
$listOfScript = ["../js/login.js"];

drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);
drawPurchasedServices($purchases);
drawFooter($listOfScript);
?>