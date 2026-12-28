<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['contact_form_token'])) {
    $_SESSION['contact_form_token'] = bin2hex(random_bytes(32));
}

$contactFormToken = $_SESSION['contact_form_token'];
$contactRecaptchaSiteKey = trim((string) (getenv('RECAPTCHA_SITE_KEY') ?: ''));
$contactRecaptchaSecretKey = trim((string) (getenv('RECAPTCHA_SECRET_KEY') ?: ''));
$contactRecaptchaEnabled = $contactRecaptchaSiteKey !== '' && $contactRecaptchaSecretKey !== '';
