<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// Get the raw POST data
$inputData = json_decode(file_get_contents('php://input'), true);

$name = isset($inputData['name']) ? trim($inputData['name']) : '';
$email = isset($inputData['email']) ? trim($inputData['email']) : '';
$phone = isset($inputData['phone']) ? trim($inputData['phone']) : '';
$subject = isset($inputData['subject']) ? trim($inputData['subject']) : '';
$message = isset($inputData['message']) ? trim($inputData['message']) : '';

if (empty($name) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Name, email, and message are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

require_once 'config.php';
require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port       = SMTP_PORT;

    // Recipients
    $mail->setFrom(SMTP_USER, $name);
    $mail->addAddress(CONTACT_RECEIVER_EMAIL, CONTACT_RECEIVER_NAME);
    $mail->addReplyTo($email, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = empty($subject) ? 'New Inquiry from Green Lanka Website' : $subject;
    
    $bodyHtml = "<h2>New Inquiry from Website Form</h2>";
    $bodyHtml .= "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
    $bodyHtml .= "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
    $bodyHtml .= "<p><strong>Phone:</strong> " . htmlspecialchars($phone) . "</p>";
    $bodyHtml .= "<p><strong>Subject:</strong> " . htmlspecialchars($subject) . "</p>";
    $bodyHtml .= "<p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>";
    
    $mail->Body    = $bodyHtml;
    $mail->AltBody = "New Inquiry from Website Form\n\nName: $name\nEmail: $email\nPhone: $phone\nSubject: $subject\nMessage:\n$message";

    $mail->send();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"]);
}
