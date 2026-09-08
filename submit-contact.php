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

@include_once 'config.php';
if (!defined('CONTACT_RECEIVER_EMAIL')) {
    define('CONTACT_RECEIVER_EMAIL', 'info@greenlankagroup.com');
}
if (!defined('CONTACT_RECEIVER_NAME')) {
    define('CONTACT_RECEIVER_NAME', 'Green Lanka Inquiry');
}

$emailSubject = empty($subject) ? 'New Inquiry from Green Lanka Website' : $subject;
$bodyHtml = "<h2>New Inquiry from Website Form</h2>";
$bodyHtml .= "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
$bodyHtml .= "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
$bodyHtml .= "<p><strong>Phone:</strong> " . htmlspecialchars($phone) . "</p>";
$bodyHtml .= "<p><strong>Subject:</strong> " . htmlspecialchars($subject) . "</p>";
$bodyHtml .= "<p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>";

$bodyText = "New Inquiry from Website Form\n\nName: $name\nEmail: $email\nPhone: $phone\nSubject: $subject\nMessage:\n$message";

$sent = false;

// 1. Try PHPMailer via SMTP if configured
if (file_exists('vendor/autoload.php') && defined('SMTP_USER') && SMTP_USER !== 'your-email@gmail.com') {
    require_once 'vendor/autoload.php';
    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = defined('SMTP_SECURE') ? SMTP_SECURE : 'tls';
        $mail->Port       = defined('SMTP_PORT') ? SMTP_PORT : 587;

        $mail->setFrom(SMTP_USER, $name);
        $mail->addAddress(CONTACT_RECEIVER_EMAIL, CONTACT_RECEIVER_NAME);
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = $emailSubject;
        $mail->Body    = $bodyHtml;
        $mail->AltBody = $bodyText;

        $mail->send();
        $sent = true;
    } catch (\Exception $e) {
        error_log("PHPMailer Error: " . $e->getMessage());
    }
}

// 2. Fallback to standard PHP mail()
if (!$sent) {
    $fromHeader = (defined('SMTP_USER') && SMTP_USER !== 'your-email@gmail.com') ? SMTP_USER : 'no-reply@greenlankagroup.com';
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . addslashes($name) . " <" . $fromHeader . ">\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    if (@mail(CONTACT_RECEIVER_EMAIL, $emailSubject, $bodyHtml, $headers)) {
        $sent = true;
    }
}

// 3. Output result (allow local testing)
$isLocal = (isset($_SERVER['SERVER_NAME']) && in_array($_SERVER['SERVER_NAME'], ['localhost', '127.0.0.1'])) || 
           (isset($_SERVER['SERVER_ADDR']) && in_array($_SERVER['SERVER_ADDR'], ['127.0.0.1', '::1']));

if ($sent || $isLocal) {
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to send message right now. Please email us directly at info@greenlankagroup.com or WhatsApp +94 744 10 68 35.']);
}
