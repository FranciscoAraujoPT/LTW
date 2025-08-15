<?php
declare(strict_types=1);

require_once(__DIR__ . '/../../templates/common.tpl.php');
require_once(__DIR__ . '/../../templates/payment.tpl.php');

$serviceId = isset($_GET['service_id']) ? (int) $_GET['service_id'] : 0;

$listOfCss = ["../../css/styles.css", "../../css/payment.css"];

drawHead($listOfCss);
drawPaymentFailed($serviceId);
?>