<?php
declare(strict_types=1);

function drawContactSuccess()
{
    ?>
    <div class="contact-status-container success">
        <div class="icon">
            <img src="../../images/success.svg" alt="Success Icon" />
        </div>
        <h1 class="title-success">Message Sent Successfully</h1>
        <p><strong>Thank you!</strong> Your message has been sent.<br>We’ll get back to you soon.</p>
        <a href="/pages/index.php" class="button">Return Home</a>
    </div>
    <script>
        setTimeout(function () {
            window.location.href = "/pages/index.php";
        }, 3000);
    </script>
    <?php
}

function drawContactError()
{
    ?>
    <div class="contact-status-container failed">
        <div class="icon">
            <img src="../../images/error.svg" alt="Error Icon" />
        </div>
        <h1 class="title-failed">Message Failed to Send</h1>
        <p>Oops! Something went wrong.<br>Please try again or email us directly at <a
                href="mailto:support@talentlinker.com">support@talentlinker.com</a>.</p>
        <a href="/pages/contact.php" class="button">Try Again</a>
    </div>
    <script>
        setTimeout(function () {
            window.location.href = "/pages/contact.php";
        }, 3000);
    </script>
    <?php
}
?>