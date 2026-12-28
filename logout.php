<?php
require 'includes/init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
check_csrf();
$_SESSION = [];
$p = session_get_cookie_params();
unset($p['lifetime']);
setcookie(session_name(), '', ['expires' => time() - 3600] + $p);
session_destroy();
header('Location: login.php');
exit;