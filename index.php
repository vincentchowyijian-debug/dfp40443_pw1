<?php
require 'includes/init.php';
require_login();
use function CourtBook\{courts, validate, e};

$error = '';
$preferred = (string)($_COOKIE['preferred_court'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (isset($_POST['remove'])) {
        unset($_SESSION['cart'][(int)$_POST['remove']]);
    } else {
        try {
            $b = validate($_POST);
            foreach ($_SESSION['cart'] ?? [] as $x) {
                if ($x['court'] === $b['court'] && $x['date'] === $b['date']
                    && $b['start'] < $x['start'] + $x['hours'] && $x['start'] < $b['start'] + $b['hours'])
                    throw new InvalidArgumentException('This time is already in your cart.');
            }
            $_SESSION['cart'][] = $b;                       
            setcookie('preferred_court', $b['court'], [    
                'expires' => time() + 30 * 86400, 'httponly' => true, 'samesite' => 'Lax',
            ]);
        } catch (InvalidArgumentException $ex) {
            $error = $ex->getMessage();
        }
    }
    if (!$error) { header('Location: index.php'); exit; }
    $preferred = (string)($_POST['court'] ?? $preferred);
}
$cart = $_SESSION['cart'] ?? [];
require 'includes/header.php';
?>
<div class="row g-4">
  <div class="col-md-4">
    <h2 class="h4">Book a court</h2>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <label class="form-label" for="c">Court</label>
      <select class="form-select mb-3" id="c" name="court" required>
        <?php foreach (courts() as $id => $c): ?>
          <option value="<?= e($id) ?>" <?= $id === $preferred ? 'selected' : '' ?>>
            <?= e($c['name']) ?> (RM<?= number_format($c['rate'], 2) ?>/hour)</option>
        <?php endforeach; ?>
      </select>
      <label class="form-label" for="d">Date</label>
      <input class="form-control mb-3" id="d" type="date" name="date" min="<?= date('Y-m-d') ?>" required>
      <label class="form-label" for="s">Start hour (8–21)</label>
      <input class="form-control mb-3" id="s" type="number" name="start" min="8" max="21" required>
      <label class="form-label" for="h">Hours (1–4)</label>
      <input class="form-control mb-3" id="h" type="number" name="hours" min="1" max="4" required>
      <button class="btn btn-success w-100">Add to cart</button>
    </form>
  </div>
  <div class="col-md-8">
    <h2 class="h4">Your cart</h2>
    <?php if (!$cart): ?>
      <p>Your cart is empty. Add a booking using the form.</p>
    <?php else: ?>
      <form method="post" class="table-responsive">
        <?= csrf_field() ?>
        <table class="table align-middle">
          <tr><th>Court</th><th>Date</th><th>Time</th><th>Fee</th><th></th></tr>
          <?php foreach ($cart as $i => $b): ?>
            <tr>
              <td><?= e(courts()[$b['court']]['name']) ?></td>
              <td><?= e($b['date']) ?></td>
              <td><?= $b['start'] ?>:00–<?= $b['start'] + $b['hours'] ?>:00</td>
              <td>RM<?= number_format($b['fee'], 2) ?></td>
              <td><button class="btn btn-outline-danger btn-sm" name="remove" value="<?= $i ?>">Remove</button></td>
            </tr>
          <?php endforeach; ?>
          <tr><th colspan="3">Total</th><th colspan="2">RM<?= number_format(array_sum(array_column($cart, 'fee')), 2) ?></th></tr>
        </table>
      </form>
    <?php endif; ?>
  </div>
</div>
</main></body></html>