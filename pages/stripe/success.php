<?php
declare(strict_types=1);

require_once(__DIR__ . '/../../templates/common.tpl.php');
require_once(__DIR__ . '/../../templates/payment.tpl.php');


$listOfCss = ["../../css/styles.css", "../../css/payment.css"];

drawHead($listOfCss);
drawPaymentSuccess();
?>