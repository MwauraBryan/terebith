<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function contactFormRespond(int $status, string $message, int $httpStatus): void
{
    http_response_code($httpStatus);
    echo json_encode(['status' => $status, 'msg' => $message]);
    exit;
}

function verifyContactRecaptcha(string $secret, string $token, ?string $remoteAddress): ?bool
{
    $parameters = ['secret' => $secret, 'response' => $token];
    if ($remoteAddress !== null && $remoteAddress !== '') {
        $parameters['remoteip'] = $remoteAddress;
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($parameters, '', '&', PHP_QUERY_RFC3986),
            'timeout' => 8,
            'ignore_errors' => true,
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);

    $response = @file_get_contents(
        'https://www.google.com/recaptcha/api/siteverify',
        false,
        $context
    );
    if ($response === false) {
        return null;
    }

    $result = json_decode($response, true);
    if (!is_array($result) || !isset($result['success']) || !is_bool($result['success'])) {
        return null;
    }

    return $result['success'];
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    contactFormRespond(0, 'Use the contact form to send a message.', 405);
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$postedToken = $_POST['csrf_token'] ?? '';
$sessionToken = $_SESSION['contact_form_token'] ?? '';
if (!is_string($postedToken) || !is_string($sessionToken) || $sessionToken === ''
    || !hash_equals($sessionToken, $postedToken)) {
    contactFormRespond(0, 'Your form session has expired. Reload the page and try again.', 403);
}

$honeypot = $_POST['website'] ?? '';
if (!is_string($honeypot) || trim($honeypot) !== '') {
    contactFormRespond(0, 'The form could not be submitted. Please reload the page and try again.', 422);
}

$recaptchaSiteKey = trim((string) (getenv('RECAPTCHA_SITE_KEY') ?: ''));
$recaptchaSecret = trim((string) (getenv('RECAPTCHA_SECRET_KEY') ?: ''));
if (($recaptchaSiteKey === '') !== ($recaptchaSecret === '')) {
    error_log('Contact form reCAPTCHA configuration is incomplete.');
    contactFormRespond(0, 'The contact form is temporarily unavailable. Please email info@terebinth-safaris.com or call +254 791 152 713.', 503);
}

if ($recaptchaSecret !== '') {
    $recaptchaToken = $_POST['g-recaptcha-response'] ?? '';
    if (!is_string($recaptchaToken) || $recaptchaToken === '') {
        contactFormRespond(0, 'Please complete the anti-spam check and try again.', 422);
    }

    $verification = verifyContactRecaptcha(
        $recaptchaSecret,
        $recaptchaToken,
        isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : null
    );
    if ($verification === null) {
        error_log('Contact form reCAPTCHA service returned no valid response.');
        contactFormRespond(0, 'The anti-spam check is temporarily unavailable. Please try again later.', 503);
    }

    if (!$verification) {
        contactFormRespond(0, 'Please complete the anti-spam check and try again.', 422);
    }
}

$name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
$email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
$phone = trim(is_string($_POST['phone'] ?? null) ? $_POST['phone'] : '');
$subject = trim(is_string($_POST['subject'] ?? null) ? $_POST['subject'] : '');
$message = trim(is_string($_POST['message'] ?? null) ? $_POST['message'] : '');
$travelMonth = trim(is_string($_POST['travel_month'] ?? null) ? $_POST['travel_month'] : '');
$groupSize = trim(is_string($_POST['group_size'] ?? null) ? $_POST['group_size'] : '');

if ($travelMonth !== '' && !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $travelMonth)) {
    contactFormRespond(0, 'Choose a valid travel month or leave it blank.', 422);
}
if ($groupSize !== '' && (!ctype_digit($groupSize) || (int) $groupSize < 1 || (int) $groupSize > 999)) {
    contactFormRespond(0, 'Enter a group size between 1 and 999, or leave it blank.', 422);
}

if ($name === '' || strlen($name) > 120 || preg_match('/[\r\n]/', $name)) {
    contactFormRespond(0, 'Enter your name using no more than 120 characters.', 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    contactFormRespond(0, 'Enter a valid email address.', 422);
}
if (strlen($phone) > 40 || ($phone !== '' && !preg_match('/^[+0-9().\-\s]+$/', $phone))) {
    contactFormRespond(0, 'Enter a valid phone number, or leave the phone field blank.', 422);
}
if ($subject === '' || strlen($subject) > 120 || preg_match('/[\r\n]/', $subject)) {
    contactFormRespond(0, 'Enter a subject using no more than 120 characters.', 422);
}
if ($message === '' || strlen($message) > 5000) {
    contactFormRespond(0, 'Enter a message using no more than 5,000 characters.', 422);
}

if (isset($_SESSION['contact_last_submitted']) && time() - (int) $_SESSION['contact_last_submitted'] < 30) {
    contactFormRespond(0, 'Please wait a moment before sending another message.', 429);
}

$contactEmail = trim((string) (getenv('TEREBINTH_CONTACT_EMAIL') ?: ''));
$fromName = trim((string) (getenv('TEREBINTH_FROM_NAME') ?: 'Terebinth Safaris'));
$smtpHost = trim((string) (getenv('SMTP_HOST') ?: ''));
$smtpUsername = trim((string) (getenv('SMTP_USERNAME') ?: ''));
$smtpPassword = (string) (getenv('SMTP_PASSWORD') ?: '');
$smtpFromEmail = trim((string) (getenv('SMTP_FROM_EMAIL') ?: ''));
$smtpPort = filter_var(getenv('SMTP_PORT') ?: '587', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 65535],
]);

if ($contactEmail === '' || !filter_var($contactEmail, FILTER_VALIDATE_EMAIL)
    || $fromName === '' || strlen($fromName) > 100 || preg_match('/[\r\n]/', $fromName)
    || $smtpHost === '' || $smtpUsername === '' || $smtpPassword === ''
    || !filter_var($smtpFromEmail, FILTER_VALIDATE_EMAIL) || $smtpPort === false) {
    error_log('Contact form SMTP configuration is incomplete or invalid.');
    contactFormRespond(0, 'The contact form is temporarily unavailable. Please email info@terebinth-safaris.com or call +254 791 152 713.', 503);
}

$mailerAutoload = __DIR__ . '/../assets/script/php_mail/vendor/autoload.php';
if (!is_file($mailerAutoload)) {
    error_log('Contact form mailer autoloader is missing.');
    contactFormRespond(0, 'The contact form is temporarily unavailable. Please email info@terebinth-safaris.com or call +254 791 152 713.', 503);
}

require_once $mailerAutoload;

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

try {
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUsername;
    $mail->Password = $smtpPassword;
    $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $smtpPort;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($smtpFromEmail, $fromName);
    $mail->addAddress($contactEmail, $fromName);
    $mail->addReplyTo($email, $name);
    $mail->isHTML(true);
    $mail->Subject = 'Terebinth Safaris inquiry: ' . $subject;
    $mail->Body = '<p><strong>Name:</strong> ' . $escape($name) . '</p>'
        . '<p><strong>Email:</strong> ' . $escape($email) . '</p>'
        . '<p><strong>Phone:</strong> ' . $escape($phone !== '' ? $phone : 'Not provided') . '</p>'
        . '<p><strong>Subject:</strong> ' . $escape($subject) . '</p>'
        . '<p><strong>Preferred travel month:</strong> ' . $escape($travelMonth !== '' ? $travelMonth : 'Not provided') . '</p>'
        . '<p><strong>Group size:</strong> ' . $escape($groupSize !== '' ? $groupSize : 'Not provided') . '</p>'
        . '<p><strong>Message:</strong><br>' . nl2br($escape($message), false) . '</p>';
    $mail->AltBody = "Name: {$name}\nEmail: {$email}\nPhone: "
        . ($phone !== '' ? $phone : 'Not provided')
        . "\nSubject: {$subject}\nPreferred travel month: " . ($travelMonth !== '' ? $travelMonth : 'Not provided')
        . "\nGroup size: " . ($groupSize !== '' ? $groupSize : 'Not provided') . "\n\n{$message}";
    $mail->send();
} catch (\PHPMailer\PHPMailer\Exception $exception) {
    error_log('Contact form email delivery failed: ' . $exception->getMessage());
    contactFormRespond(0, 'We could not send your message right now. Please email info@terebinth-safaris.com or call +254 791 152 713.', 503);
}

$_SESSION['contact_last_submitted'] = time();
contactFormRespond(1, 'Thank you. Your message has been sent to Terebinth Safaris.', 200);
