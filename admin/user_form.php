<?php
require_once __DIR__ . '/../config/config.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;
$pageTitle = $isEdit ? 'Kullanıcı Düzenle' : 'Yeni Kullanıcı';
$errors = [];
$user = ['fullname'=>'','username'=>'','email'=>'','role'=>'user'];

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    if (!$user) { flash_set('danger','Kullanıcı bulunamadı.'); redirect('admin/users.php'); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $user['fullname'] = trim($_POST['fullname'] ?? '');
    $user['username'] = trim($_POST['username'] ?? '');
    $user['email']    = trim($_POST['email'] ?? '');
    $user['role']     = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
    $pass = (string)($_POST['password'] ?? '');

    if (mb_strlen($user['fullname']) < 3) $errors[] = 'Ad Soyad en az 3 karakter.';
    if (!preg_match('/^[a-zA-Z0-9_.]{3,60}$/', $user['username'])) $errors[] = 'Kullanıcı adı geçersiz.';
    if (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'E-posta geçersiz.';
    if (!$isEdit && strlen($pass) < 8) $errors[] = 'Şifre en az 8 karakter olmalı.';
    if ($isEdit && $pass !== '' && strlen($pass) < 8) $errors[] = 'Yeni şifre en az 8 karakter olmalı.';

    if (!$errors) {
        $chk = $pdo->prepare('SELECT id FROM users WHERE (username=? OR email=?) AND id <> ?');
        $chk->execute([$user['username'], $user['email'], $id]);
        if ($chk->fetch()) {
            $errors[] = 'Bu kullanıcı adı veya e-posta zaten var.';
        } else {
            if ($isEdit) {
                if ($pass !== '') {
                    $pdo->prepare('UPDATE users SET fullname=?,username=?,email=?,role=?,password=? WHERE id=?')
                        ->execute([$user['fullname'],$user['username'],$user['email'],$user['role'],password_hash($pass,PASSWORD_DEFAULT),$id]);
                } else {
                    $pdo->prepare('UPDATE users SET fullname=?,username=?,email=?,role=? WHERE id=?')
                        ->execute([$user['fullname'],$user['username'],$user['email'],$user['role'],$id]);
                }
                flash_set('success','Kullanıcı güncellendi.');
            } else {
                $pdo->prepare('INSERT INTO users (fullname,username,email,password,role) VALUES (?,?,?,?,?)')
                    ->execute([$user['fullname'],$user['username'],$user['email'],password_hash($pass,PASSWORD_DEFAULT),$user['role']]);
                flash_set('success','Kullanıcı eklendi.');
            }
            redirect('admin/users.php');
        }
    }
}

include __DIR__ . '/_header.php';
?>
<div class="admin-page-header">
  <div>
    <h2 class="h3 fw-bold m-0"><?= $isEdit ? 'Kullanıcıyı Düzenle' : 'Yeni Kullanıcı' ?></h2>
    <p class="text-muted small mb-0">Kullanıcı hesap bilgileri ve yetkilendirme</p>
  </div>
  <a href="<?= url('admin/users.php') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Listeye Dön</a>
</div>

<?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" class="form-card" style="max-width:640px">
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Ad Soyad</label><input name="fullname" class="form-control" value="<?= e($user['fullname']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Kullanıcı Adı</label><input name="username" class="form-control" value="<?= e($user['username']) ?>" required></div>
  <div class="mb-3"><label class="form-label">E-Posta</label><input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Rol</label>
    <select name="role" class="form-select">
      <option value="user" <?= $user['role']==='user'?'selected':'' ?>>user</option>
      <option value="admin" <?= $user['role']==='admin'?'selected':'' ?>>admin</option>
    </select>
  </div>
  <div class="mb-4">
    <label class="form-label">Şifre <?= $isEdit ? '<small class="text-muted">(değişmeyecekse boş bırakın)</small>' : '' ?></label>
    <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?>>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-primary"><i class="bi bi-save"></i> Kaydet</button>
    <a href="<?= url('admin/users.php') ?>" class="btn btn-outline-secondary">İptal</a>
  </div>
</form>
<?php include __DIR__ . '/_footer.php'; ?>
