<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
$pageTitle = 'Giderler';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    if (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM expenses WHERE id=?')->execute([(int)($_POST['id'] ?? 0)]);
        flash_set('success','Gider silindi.');
    }
    redirect('admin/expenses.php');
}

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$total = (int)$pdo->query('SELECT COUNT(*) FROM expenses')->fetchColumn();
$pg = paginate($total, $perPage, $page);
$sumAll = (float)$pdo->query('SELECT COALESCE(SUM(amount),0) FROM expenses')->fetchColumn();
$sumMonth = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM expenses WHERE MONTH(expense_date)=MONTH(CURDATE()) AND YEAR(expense_date)=YEAR(CURDATE())")->fetchColumn();

$rows = $pdo->query("SELECT * FROM expenses ORDER BY expense_date DESC, id DESC LIMIT $perPage OFFSET {$pg['offset']}")->fetchAll();

include __DIR__ . '/_header.php';
?>
<div class="admin-page-header">
  <div>
    <h2 class="h3 fw-bold m-0">Giderler</h2>
    <p class="text-muted small mb-0">Kira, fatura, personel ve diğer işletme giderleri</p>
  </div>
  <a href="<?= url('admin/expense_form.php') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Yeni Gider</a>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-6"><div class="card stat-card stat-warning h-100"><div class="card-body"><small class="text-muted fw-medium">Toplam Gider</small><div class="fs-4 fw-bold text-warning mt-1"><?= format_price($sumAll) ?></div></div></div></div>
  <div class="col-md-6"><div class="card stat-card stat-danger h-100"><div class="card-body"><small class="text-muted fw-medium">Bu Ay</small><div class="fs-4 fw-bold text-warning mt-1"><?= format_price($sumMonth) ?></div></div></div></div>
</div>

<div class="table-card"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
  <thead><tr><th>Tarih</th><th>Başlık</th><th>Kategori</th><th class="text-end">Tutar</th><th class="text-end">İşlem</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><small class="text-muted"><?= e($r['expense_date']) ?></small></td>
      <td><span class="fw-medium"><?= e($r['title']) ?></span><?php if ($r['description']): ?><br><small class="text-muted"><?= e(mb_substr($r['description'],0,80)) ?></small><?php endif; ?></td>
      <td><span class="badge badge-soft-neutral rounded-pill"><?= e($r['category'] ?? '-') ?></span></td>
      <td class="text-end fw-semibold"><?= format_price((float)$r['amount']) ?></td>
      <td class="text-end table-actions">
        <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/expense_form.php?id='.(int)$r['id']) ?>" title="Düzenle"><i class="bi bi-pencil"></i></a>
        <form method="post" class="d-inline" data-confirm="Bu gideri silmek istediğinize emin misiniz?">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <button class="btn btn-sm btn-outline-danger" title="Sil"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" class="text-center text-muted py-4">Kayıt yok.</td></tr><?php endif; ?>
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
