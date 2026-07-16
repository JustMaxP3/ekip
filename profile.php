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
<h1 class="mb-4">Profilim</h1>
<div class="row">
  <div class="col-lg-8">
    <?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post" class="card card-body">
      <?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Kullanıcı Adı</label><input class="form-control" value="<?= e($user['username']) ?>" disabled></div>
      <div class="mb-3"><label class="form-label">Ad Soyad</label><input name="fullname" class="form-control" value="<?= e($user['fullname']) ?>" required></div>
      <div class="mb-3"><label class="form-label">E-Posta</label><input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Rol</label><input class="form-control" value="<?= e($user['role']) ?>" disabled></div>
      <div class="mb-3"><label class="form-label">Kayıt Tarihi</label><input class="form-control" value="<?= e($user['created_at']) ?>" disabled></div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary">Kaydet</button>
        <a href="<?= url('change-password.php') ?>" class="btn btn-outline-secondary">Şifre Değiştir</a>
      </div>
    </form>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
