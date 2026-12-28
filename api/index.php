<?php
// Vercel entry point. The regular PHP document root remains public/.
$route = $_GET['__route'] ?? 'index.php';
unset($_GET['__route']);
$root = dirname(__DIR__) . '/public';

if (!is_string($route) || !preg_match('~\A(?:[a-zA-Z0-9-]+\.php|forms/contact\.php)\z~', $route) || !is_file($root . '/' . $route)) {
    http_response_code(404);
    require $root . '/error-404.php';
    exit;
}

$_SERVER['SCRIPT_NAME'] = '/' . $route;
$_SERVER['PHP_SELF'] = '/' . $route;
chdir($root);
require $root . '/' . $route;
