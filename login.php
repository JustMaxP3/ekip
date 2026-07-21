<?php
require_once __DIR__ . '/config/config.php';
if (is_logged_in()) redirect('index.php');
$pageTitle = 'Giriş';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $login = trim($_POST['login'] ?? '');
    $pass  = (string)($_POST['password'] ?? '');
    if ($login === '' || $pass === '') {
        $error = 'Kullanıcı adı ve şifre gereklidir.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();
        if ($user && password_verify($pass, $user['password'])) {
            login_user((int)$user['id']);
            flash_set('success', 'Hoş geldiniz, ' . $user['fullname'] . '!');
            redirect($user['role'] === 'admin' ? 'admin/index.php' : 'index.php');
        } else {
            $error = 'Kullanıcı adı veya şifre hatalı.';
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-4 text-center"><i class="bi bi-box-arrow-in-right text-primary"></i> Giriş Yap</h3>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" novalidate>
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Kullanıcı Adı veya E-Posta</label>
            <input name="login" class="form-control" required value="<?= e($_POST['login'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Şifre</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-primary w-100">Giriş Yap</button>
        </form>
        <p class="text-center mt-3 mb-0 small">Hesabınız yok mu? <span class="text-muted">Yeni kullanıcı hesapları yalnızca yönetici tarafından oluşturulur.</span></p>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
