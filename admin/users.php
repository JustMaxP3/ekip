<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
$pageTitle = 'Kullanıcılar';

// İşlemler: sil, şifre sıfırla, rol değiştir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $me = current_user();

    if ($action === 'delete' && $id > 0) {
        if ($id === (int)$me['id']) {
            flash_set('warning', 'Kendi hesabınızı silemezsiniz.');
        } else {
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
            flash_set('success', 'Kullanıcı silindi.');
        }
    } elseif ($action === 'reset' && $id > 0) {
        $newPass = bin2hex(random_bytes(4)); // 8 karakter
        $pdo->prepare('UPDATE users SET password=? WHERE id=?')
            ->execute([password_hash($newPass, PASSWORD_DEFAULT), $id]);
        flash_set('info', 'Yeni şifre: ' . $newPass . ' (kullanıcıya iletin)');
    } elseif ($action === 'role' && $id > 0) {
        $role = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'user';
        if ($id === (int)$me['id'] && $role !== 'admin') {
            flash_set('warning', 'Kendi rolünüzü düşüremezsiniz.');
        } else {
            $pdo->prepare('UPDATE users SET role=? WHERE id=?')->execute([$role, $id]);
            flash_set('success', 'Kullanıcı rolü güncellendi.');
        }
    }
    redirect('admin/users.php');
}

$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;

$where = ''; $params = [];
if ($q !== '') {
    $where = 'WHERE fullname LIKE ? OR username LIKE ? OR email LIKE ?';
    $like = "%$q%"; $params = [$like,$like,$like];
}
$total = (int)$pdo->prepare("SELECT COUNT(*) FROM users $where")->execute($params) ? (function() use($pdo,$where,$params){
    $s = $pdo->prepare("SELECT COUNT(*) FROM users $where"); $s->execute($params); return $s->fetchColumn();
})() : 0;

$pg = paginate($total, $perPage, $page);
$sql = "SELECT * FROM users $where ORDER BY id DESC LIMIT $perPage OFFSET {$pg['offset']}";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$users = $stmt->fetchAll();

include __DIR__ . '/_header.php';
?>
<div class="admin-page-header">
  <div>
    <h2 class="h3 fw-bold m-0">Kullanıcılar</h2>
    <p class="text-muted small mb-0">Toplam <?= $total ?> kayıtlı kullanıcı</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <form class="d-flex gap-2" method="get">
      <input class="form-control form-control-sm" name="q" value="<?= e($q) ?>" placeholder="Ad, kullanıcı adı veya e-posta...">
      <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
    </form>
    <a href="<?= url('admin/user_form.php') ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Yeni Kullanıcı</a>
  </div>
</div>

<div class="table-card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead><tr>
    <th>#</th><th>Ad Soyad</th><th>Kullanıcı Adı</th><th>E-Posta</th><th>Rol</th><th>Kayıt</th><th>Son Giriş</th><th class="text-end">İşlem</th>
  </tr></thead>
  <tbody>
  <?php foreach ($users as $u): ?>
    <tr>
      <td class="text-muted">#<?= (int)$u['id'] ?></td>
      <td class="fw-semibold"><?= e($u['fullname']) ?></td>
      <td><span class="badge badge-soft-neutral">@<?= e($u['username']) ?></span></td>
      <td><small><?= e($u['email']) ?></small></td>
      <td>
        <form method="post" class="d-inline">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="role">
          <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
          <select name="role" class="form-select form-select-sm" style="width:auto;display:inline-block" onchange="this.form.submit()">
            <option value="user" <?= $u['role']==='user'?'selected':'' ?>>user</option>
            <option value="admin" <?= $u['role']==='admin'?'selected':'' ?>>admin</option>
          </select>
        </form>
      </td>
      <td><small class="text-muted"><?= e($u['created_at']) ?></small></td>
      <td><small class="text-muted"><?= e($u['last_login'] ?? '-') ?></small></td>
      <td class="text-end table-actions">
        <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/user_form.php?id=' . (int)$u['id']) ?>" title="Düzenle"><i class="bi bi-pencil"></i></a>
        <form method="post" class="d-inline" data-confirm="Bu kullanıcı için yeni şifre üretilsin mi?">
          <?= csrf_field() ?><input type="hidden" name="action" value="reset"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
          <button class="btn btn-sm btn-outline-warning" title="Şifre sıfırla"><i class="bi bi-key"></i></button>
        </form>
        <form method="post" class="d-inline" data-confirm="Bu kullanıcıyı silmek istediğinize emin misiniz?">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
          <button class="btn btn-sm btn-outline-danger" title="Sil"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$users): ?><tr><td colspan="8" class="text-center text-muted py-4">Kullanıcı bulunamadı.</td></tr><?php endif; ?>
  </tbody>
</table></div></div>

<?php if ($pg['totalPages'] > 1): ?>
<nav class="mt-3"><ul class="pagination pagination-sm">
  <?php for ($i=1; $i <= $pg['totalPages']; $i++): ?>
    <li class="page-item <?= $i===$pg['page']?'active':'' ?>"><a class="page-link" href="?q=<?= urlencode($q) ?>&page=<?= $i ?>"><?= $i ?></a></li>
  <?php endfor; ?>
</ul></nav>
<?php endif; ?>

<?php include __DIR__ . '/_footer.php'; ?>
