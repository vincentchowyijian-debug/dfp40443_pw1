<?php
require 'includes/init.php';

$users = ['student' => password_hash('Court@123', PASSWORD_DEFAULT)];
$error = '';
if (!empty($_SESSION['timeout'])) {
    $error = 'Session expired. Please log in again.';
    unset($_SESSION['timeout']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name = trim((string)($_POST['username'] ?? ''));
    $wait = ($_SESSION['lock_until'] ?? 0) - time();
    if ($wait > 0) {
        $error = "Account locked. Try again in $wait seconds.";
    } elseif (isset($users[$name]) && password_verify((string)($_POST['password'] ?? ''), $users[$name])) {
        unset($_SESSION['fails'], $_SESSION['lock_until']);
        session_regenerate_id(true);
        $_SESSION['user'] = $name;
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
        $error = 'Wrong username or password.';
        if ($_SESSION['fails'] >= 3) {
            $_SESSION['lock_until'] = time() + 60;
            $_SESSION['fails'] = 0;
            $error = 'Too many attempts. Locked for 60 seconds.';
        }
    }
}
require 'includes/header.php';
?>
<form method="post" class="mx-auto" style="max-width:360px">
  <h1 class="h3">Log in</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <label class="form-label" for="u">Username</label>
  <input class="form-control mb-3" id="u" name="username" required>
  <label class="form-label" for="p">Password</label>
  <input class="form-control mb-3" id="p" type="password" name="password" required>
  <button class="btn btn-success w-100">Log in</button>
</form>
</main></body></html>