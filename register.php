<?php
require_once __DIR__ . '/config/config.php';
if (is_logged_in()) redirect('index.php');
$pageTitle = 'Kayıt Ol';

$errors = [];
$old = ['fullname'=>'','username'=>'','email'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $old['fullname'] = trim($_POST['fullname'] ?? '');
    $old['username'] = trim($_POST['username'] ?? '');
    $old['email']    = trim($_POST['email'] ?? '');
    $pass  = (string)($_POST['password'] ?? '');
    $pass2 = (string)($_POST['password2'] ?? '');

    if (mb_strlen($old['fullname']) < 3) $errors[] = 'Ad Soyad en az 3 karakter olmalı.';
    if (!preg_match('/^[a-zA-Z0-9_.]{3,60}$/', $old['username'])) $errors[] = 'Kullanıcı adı 3-60 karakter, harf/rakam/._ olmalı.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Geçerli bir e-posta girin.';
    if (strlen($pass) < 8) $errors[] = 'Şifre en az 8 karakter olmalı.';
    if ($pass !== $pass2) $errors[] = 'Şifreler eşleşmiyor.';

    if (!$errors) {
        $chk = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $chk->execute([$old['username'], $old['email']]);
        if ($chk->fetch()) {
            $errors[] = 'Bu kullanıcı adı veya e-posta zaten kayıtlı.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (fullname,username,email,password,role) VALUES (?,?,?,?,\'user\')');
            $stmt->execute([$old['fullname'], $old['username'], $old['email'], password_hash($pass, PASSWORD_DEFAULT)]);
            login_user((int)$pdo->lastInsertId());
            flash_set('success', 'Hesabınız oluşturuldu, hoş geldiniz!');
            redirect('index.php');
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-4 text-center"><i class="bi bi-person-plus text-primary"></i> Kayıt Ol</h3>
        <?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
        <form method="post" novalidate>
          <?= csrf_field() ?>
          <div class="mb-3"><label class="form-label">Ad Soyad</label><input name="fullname" class="form-control" value="<?= e($old['fullname']) ?>" required></div>
          <div class="mb-3"><label class="form-label">Kullanıcı Adı</label><input name="username" class="form-control" value="<?= e($old['username']) ?>" required></div>
          <div class="mb-3"><label class="form-label">E-Posta</label><input type="email" name="email" class="form-control" value="<?= e($old['email']) ?>" required></div>
          <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Şifre</label><input type="password" name="password" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Şifre (Tekrar)</label><input type="password" name="password2" class="form-control" required></div>
          </div>
          <button class="btn btn-primary w-100">Kayıt Ol</button>
        </form>
        <p class="text-center mt-3 mb-0 small">Zaten hesabınız var mı? <a href="<?= url('login.php') ?>">Giriş yapın</a></p>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
