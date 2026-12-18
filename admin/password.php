<?php require __DIR__.'/_header.php';
$notice=''; $error='';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  $current = $_POST['current_password'] ?? '';
  $new = $_POST['new_password'] ?? '';
  $confirm = $_POST['confirm_password'] ?? '';
  $admin = current_admin();
  $m = db();
  if (!$m || !$admin) $error = 'Няма връзка с базата данни.';
  elseif (strlen($new) < 10) $error = 'Новата парола трябва да е поне 10 символа.';
  elseif ($new !== $confirm) $error = 'Новата парола и потвърждението не съвпадат.';
  else {
    $stmt = $m->prepare('SELECT password_hash FROM admins WHERE id=? LIMIT 1');
    $stmt->bind_param('i', $admin['id']);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row || !password_verify($current, $row['password_hash'])) $error = 'Текущата парола е грешна.';
    else {
      $hash = password_hash($new, PASSWORD_DEFAULT);
      $up = $m->prepare('UPDATE admins SET password_hash=? WHERE id=?');
      $up->bind_param('si', $hash, $admin['id']);
      $up->execute();
      $notice = 'Паролата е сменена успешно.';
    }
  }
}
?>
<h1>Смяна на парола</h1>
<?php if($notice): ?><div class="notice"><?= e($notice) ?></div><?php endif; ?>
<?php if($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
<div class="admin-card">
<form class="admin-form" method="post">
  <label>Текуща парола</label>
  <input type="password" name="current_password" required>
  <label>Нова парола</label>
  <input type="password" name="new_password" required minlength="10">
  <label>Повтори новата парола</label>
  <input type="password" name="confirm_password" required minlength="10">
  <button class="btn btn-primary" style="margin-top:18px">Запази нова парола</button>
</form>
</div>
<?php require __DIR__.'/_footer.php'; ?>
