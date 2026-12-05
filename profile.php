<?php
require_once __DIR__ . '/config/config.php';
require_login();
$pageTitle = 'Profilim';
$user = current_user();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');

    if (mb_strlen($fullname) < 3) $errors[] = 'Ad Soyad en az 3 karakter olmalı.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Geçerli bir e-posta girin.';

    if (!$errors) {
        $chk = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id <> ?');
        $chk->execute([$email, $user['id']]);
        if ($chk->fetch()) {
            $errors[] = 'Bu e-posta başka bir kullanıcıya ait.';
        } else {
            $pdo->prepare('UPDATE users SET fullname=?, email=? WHERE id=?')
                ->execute([$fullname, $email, $user['id']]);
            flash_set('success', 'Profil güncellendi.');
            redirect('profile.php');
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <span class="section-eyebrow mb-2"><i class="bi bi-person-circle"></i> Hesap</span>
        <h1 class="h3 fw-bold mb-0">Profilim</h1>
      </div>
      <a href="<?= url('change-password.php') ?>" class="btn btn-soft-primary"><i class="bi bi-key me-1"></i> Şifre Değiştir</a>
    </div>
    <?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post" class="form-card">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Kullanıcı Adı</label>
          <input class="form-control" value="<?= e($user['username']) ?>" disabled>
        </div>
        <div class="col-md-6">
          <label class="form-label">Rol</label>
          <input class="form-control" value="<?= e($user['role']) ?>" disabled>
        </div>
        <div class="col-md-6">
          <label class="form-label">Ad Soyad</label>
          <input name="fullname" class="form-control" value="<?= e($user['fullname']) ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">E-Posta</label>
          <input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required>
        </div>
        <div class="col-12">
          <label class="form-label">Kayıt Tarihi</label>
          <input class="form-control" value="<?= e($user['created_at']) ?>" disabled>
        </div>
      </div>
      <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i> Kaydet</button>
        <a href="<?= url('change-password.php') ?>" class="btn btn-outline-secondary"><i class="bi bi-key me-1"></i> Şifre Değiştir</a>
      </div>
    </form>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
