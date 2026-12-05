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
<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <span class="section-eyebrow mb-2"><i class="bi bi-shield-lock"></i> Güvenlik</span>
        <h1 class="h3 fw-bold mb-0">Şifre Değiştir</h1>
      </div>
      <a href="<?= url('profile.php') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Profile Dön</a>
    </div>
    <?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post" class="form-card">
      <?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Mevcut Şifre</label><input type="password" name="current" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Yeni Şifre</label><input type="password" name="new" class="form-control" required></div>
      <div class="mb-4"><label class="form-label">Yeni Şifre (Tekrar)</label><input type="password" name="new2" class="form-control" required></div>
      <button class="btn btn-primary w-100"><i class="bi bi-check2-circle me-1"></i> Şifreyi Güncelle</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
