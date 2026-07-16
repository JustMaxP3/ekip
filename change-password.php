<?php
require_once __DIR__ . '/config/config.php';
require_login();
$pageTitle = 'Şifre Değiştir';
$user = current_user();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $cur   = (string)($_POST['current'] ?? '');
    $new   = (string)($_POST['new'] ?? '');
    $new2  = (string)($_POST['new2'] ?? '');

    $row = $pdo->prepare('SELECT password FROM users WHERE id = ?');
    $row->execute([$user['id']]);
    $hash = $row->fetchColumn();

    if (!password_verify($cur, $hash)) $errors[] = 'Mevcut şifre hatalı.';
    if (strlen($new) < 8) $errors[] = 'Yeni şifre en az 8 karakter olmalı.';
    if ($new !== $new2) $errors[] = 'Yeni şifreler eşleşmiyor.';

    if (!$errors) {
        $pdo->prepare('UPDATE users SET password=? WHERE id=?')
            ->execute([password_hash($new, PASSWORD_DEFAULT), $user['id']]);
        flash_set('success', 'Şifreniz güncellendi.');
        redirect('profile.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<h1 class="mb-4">Şifre Değiştir</h1>
<div class="row"><div class="col-lg-6">
<?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" class="card card-body">
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Mevcut Şifre</label><input type="password" name="current" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Yeni Şifre</label><input type="password" name="new" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Yeni Şifre (Tekrar)</label><input type="password" name="new2" class="form-control" required></div>
  <button class="btn btn-primary">Şifreyi Güncelle</button>
</form>
</div></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
