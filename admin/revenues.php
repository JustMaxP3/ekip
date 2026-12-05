<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
$pageTitle = 'Manuel Gelirler';

// Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $pdo->prepare('DELETE FROM revenues WHERE id=?')->execute([$id]);
        flash_set('success', 'Gelir kaydı silindi.');
    }
    redirect('admin/revenues.php');
}

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$total = (int)$pdo->query('SELECT COUNT(*) FROM revenues')->fetchColumn();
$pg = paginate($total, $perPage, $page);

$sumAll   = (float)$pdo->query('SELECT COALESCE(SUM(amount),0) FROM revenues')->fetchColumn();
$sumMonth = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM revenues WHERE MONTH(revenue_date)=MONTH(CURDATE()) AND YEAR(revenue_date)=YEAR(CURDATE())")->fetchColumn();

$rows = $pdo->query("SELECT r.*, u.username FROM revenues r LEFT JOIN users u ON u.id=r.user_id
                     ORDER BY r.revenue_date DESC, r.id DESC
                     LIMIT $perPage OFFSET {$pg['offset']}")->fetchAll();

include __DIR__ . '/_header.php';
?>
<div class="admin-page-header">
  <div>
    <h2 class="h3 fw-bold m-0">Manuel Gelirler</h2>
    <p class="text-muted small mb-0">Hizmet gelirleri, tamir gelirleri gibi satış dışı gelirleri buradan ekleyin.</p>
  </div>
  <a href="<?= url('admin/revenue_form.php') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Yeni Gelir</a>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-6"><div class="card stat-card stat-success h-100"><div class="card-body"><small class="text-muted fw-medium">Toplam Manuel Gelir</small><div class="fs-4 fw-bold text-success mt-1"><?= format_price($sumAll) ?></div></div></div></div>
  <div class="col-md-6"><div class="card stat-card stat-primary h-100"><div class="card-body"><small class="text-muted fw-medium">Bu Ay</small><div class="fs-4 fw-bold text-success mt-1"><?= format_price($sumMonth) ?></div></div></div></div>
</div>

<div class="table-card"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
  <thead><tr><th>Tarih</th><th>Başlık</th><th>Kategori</th><th>Ekleyen</th><th class="text-end">Tutar</th><th class="text-end">İşlem</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><small class="text-muted"><?= e($r['revenue_date']) ?></small></td>
      <td><span class="fw-medium"><?= e($r['title']) ?></span><?php if ($r['description']): ?><br><small class="text-muted"><?= e(mb_substr($r['description'],0,80)) ?></small><?php endif; ?></td>
      <td><span class="badge badge-soft-success rounded-pill"><?= e($r['category'] ?? '-') ?></span></td>
      <td><small><?= e($r['username'] ?? '-') ?></small></td>
      <td class="text-end fw-semibold text-success"><?= format_price((float)$r['amount']) ?></td>
      <td class="text-end table-actions">
        <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/revenue_form.php?id='.(int)$r['id']) ?>" title="Düzenle"><i class="bi bi-pencil"></i></a>
        <form method="post" class="d-inline" data-confirm="Bu gelir kaydını silmek istediğinize emin misiniz?">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <button class="btn btn-sm btn-outline-danger" title="Sil"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-muted py-4">Kayıt yok.</td></tr><?php endif; ?>
  </tbody>
</table></div></div>

<?php if ($pg['totalPages'] > 1): ?>
<nav class="mt-3"><ul class="pagination pagination-sm">
  <?php for ($i=1;$i<=$pg['totalPages'];$i++): ?>
    <li class="page-item <?= $i===$pg['page']?'active':'' ?>"><a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a></li>
  <?php endfor; ?>
</ul></nav>
<?php endif; ?>
<?php include __DIR__ . '/_footer.php'; ?>
