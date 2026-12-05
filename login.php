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
<div class="row justify-content-center py-4">
  <div class="col-sm-10 col-md-6 col-lg-5 col-xl-4">
    <div class="form-card">
      <div class="text-center mb-4">
        <div class="feature-icon mx-auto mb-3"><i class="bi bi-box-arrow-in-right"></i></div>
        <h1 class="h3 fw-bold mb-1">Giriş Yap</h1>
        <p class="text-muted small mb-0">Hesabınıza erişmek için bilgilerinizi girin.</p>
      </div>
      <?php if ($error): ?><div class="alert alert-danger d-flex align-items-center gap-2"><i class="bi bi-exclamation-triangle-fill"></i> <?= e($error) ?></div><?php endif; ?>
      <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Kullanıcı Adı veya E-Posta</label>
          <input name="login" class="form-control" required value="<?= e($_POST['login'] ?? '') ?>">
        </div>
        <div class="mb-4">
          <label class="form-label">Şifre</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary btn-lg w-100"><i class="bi bi-box-arrow-in-right me-1"></i> Giriş Yap</button>
      </form>
      <p class="text-center mt-4 mb-0 small text-muted">Hesabınız yok mu? Yeni kullanıcı hesapları yalnızca yönetici tarafından oluşturulur.</p>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
