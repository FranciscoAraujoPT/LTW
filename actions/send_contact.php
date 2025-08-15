<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/contact_status.tpl.php');

$session = new Session();

$listOfCss = ["../css/styles.css", "../css/contact.css"];
$listOfScript = ["../js/login.js"];

drawHead($listOfCss);
drawHeader($session);
drawLoginSignupForm($session);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die('Invalid CSRF token');
    }

    // Sanitize and validate input
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    if (!$name || !$email || !$message) {
        http_response_code(400);
        die('All fields are required and must be valid.');
    }

    // Prepare email
    $to = 'quico.calado.araujo@gmail.com';  // Replace with your actual support email
    $subject = "New Contact Form Message from $name";
    $body = "You have received a new message from your contact form:\n\n" .
        "Name: $name\n" .
        "Email: $email\n\n" .
        "Message:\n$message";

    $headers = "From: $name <$email>\r\n" .
        "Reply-To: $email\r\n" .
        "Content-Type: text/plain; charset=UTF-8";

    // Attempt to send the email
    if (mail($to, $subject, $body, $headers)) {
        drawContactSuccess();
    } else {
        http_response_code(500);
        drawContactError();
    }

} else {
    http_response_code(405);
    drawContactError();
}

drawFooter($listOfScript);