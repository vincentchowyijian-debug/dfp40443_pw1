<?php
require_once __DIR__ . '/../src/functions.php';
date_default_timezone_set('Asia/Kuala_Lumpur');

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Strict',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

if (isset($_SESSION['last']) && time() - $_SESSION['last'] > 900) { 
    session_unset();
    session_regenerate_id(true);
    $_SESSION['timeout'] = true;
}
$_SESSION['last'] = time();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function check_csrf(): void {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Invalid request.');
    }
}
function require_login(): void {
    if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}