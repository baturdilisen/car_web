<?php
session_start();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// CSRF check
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    http_response_code(403);
    exit('Invalid CSRF token');
}

// Recipient
define("RECIPIENT_NAME", "John Doe");
define("RECIPIENT_EMAIL", "mail@mail.com");

function clean_input($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Collect inputs
$name    = clean_input($_POST['name'] ?? '');
$email   = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$phone   = clean_input($_POST['phone'] ?? '');
$subject = clean_input($_POST['subject'] ?? 'Contact Request');
$service = clean_input($_POST['service'] ?? '');
$message = clean_input($_POST['message'] ?? '');

// Validate required
if (!$name || !$email || !$message) {
    echo json_encode(['status' => 'error','message' => 'Please fill all required fields.']);
    exit;
}

// Email body
$body  = "Name: $name\r\n";
$body .= "Email: $email\r\n";
if ($phone)   $body .= "Phone: $phone\r\n";
if ($service) $body .= "Service: $service\r\n";
$body .= "Message:\r\n$message";

// Headers
$headers = "From: $name <$email>\r\n";
$headers .= "Reply-To: $email\r\n";

// Send email
$success = mail(RECIPIENT_EMAIL, $subject, $body, $headers);

// Response
if ($success) {
    echo "Message Successfully Send";
} else {
    echo "Something went wrong";
}
