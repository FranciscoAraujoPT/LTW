<?php
declare(strict_types=1);
?>

<?php
function drawPaymentSuccess()
{
    ?>
    <div class="payment-status-container success">
        <div class="icon">
            <img src="../../images/success.svg" /><!-- Checkmark icon -->
        </div>
        <h1 class="title-success">Payment Successful</h1>
        <p><strong>Thank you</strong> for your purchase.<br>Your transaction has been completed successfully.</p>
        <a href="/pages/purchased_services.php" class="button">Go to Dashboard</a>
    </div>
    <script>
        setTimeout(function () {
            window.location.href = "/pages/purchased_services.php"; // Redirect to homepage (index)
        }, 3000); // 3 seconds delay
    </script>
    <?php
}

function drawPaymentFailed(int $serviceId)
{
    if ($serviceId == 0) {
        $returnUrl = "/../pages/index.php";

    } else {
        $returnUrl = "/../pages/service.php?id=" . urlencode((string) $serviceId);
    }
    ?>
    <div class="payment-status-container failed">
        <div class="icon">
            <img src="../../images/error.svg" /> <!-- Cross icon -->
        </div>
        <h1 class="title-failed">Payment Failed</h1>
        <p>Something went wrong with your payment.<br>Please try again or contact support.</p>
        <a href="<?= htmlspecialchars($returnUrl) ?>" class="button">Return to Service</a>
    </div>
    <script>
        setTimeout(function () {
            window.location.href = "<?= htmlspecialchars($returnUrl) ?>"; // Redirect to the service page
        }, 3000); // 3 seconds delay
    </script>
    <?php
}
?>