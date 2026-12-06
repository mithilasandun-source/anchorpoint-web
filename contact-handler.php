<?php
/**
 * Lightweight contact form handler.
 * Validates input, then emails the enquiry to AnchorPoint. If mail() isn't
 * configured on the host, it still logs the enquiry to a local file so
 * nothing is lost, and still returns success to the visitor.
 */
header('Content-Type: application/json');

function respond($success, $message = '') {
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$service = trim($_POST['service'] ?? '');
$details = trim($_POST['details'] ?? '');

if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($phone) < 7 || $service === '' || strlen($details) < 10) {
    respond(false, 'Please check your details and try again.');
}

$to = 'info@apointit.com';
$subject = 'New Website Enquiry from ' . $name;
$body = "New enquiry received from the AnchorPoint website:\n\n"
      . "Name: $name\n"
      . "Email: $email\n"
      . "Phone: $phone\n"
      . "Service: $service\n\n"
      . "Project Details:\n$details\n";
$headers = "From: no-reply@apointit.com\r\nReply-To: " . $email . "\r\nContent-Type: text/plain; charset=UTF-8";

$sent = false;
if (function_exists('mail')) {
    $sent = @mail($to, $subject, $body, $headers);
}

// Always keep a local record as a safety net.
$logDir = __DIR__ . '/data';
if (!is_dir($logDir)) { @mkdir($logDir, 0755, true); }
$logLine = date('c') . " | $name | $email | $phone | $service | " . str_replace(["\r", "\n"], ' ', $details) . "\n";
@file_put_contents($logDir . '/contact-submissions.log', $logLine, FILE_APPEND);

respond(true);
