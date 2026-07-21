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
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="m-0">Giderler</h2>
  <a href="<?= url('admin/expense_form.php') ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Yeni Gider</a>
</div>

<div class="row g-2 mb-3">
  <div class="col-md-6"><div class="p-3 bg-body-tertiary rounded"><small class="text-muted">Toplam Gider</small><div class="fs-4 fw-bold text-warning"><?= format_price($sumAll) ?></div></div></div>
  <div class="col-md-6"><div class="p-3 bg-body-tertiary rounded"><small class="text-muted">Bu Ay</small><div class="fs-4 fw-bold text-warning"><?= format_price($sumMonth) ?></div></div></div>
</div>

<div class="card"><div class="table-responsive"><table class="table table-hover m-0 align-middle">
  <thead><tr><th>Tarih</th><th>Başlık</th><th>Kategori</th><th class="text-end">Tutar</th><th class="text-end">İşlem</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><small><?= e($r['expense_date']) ?></small></td>
      <td><?= e($r['title']) ?><?php if ($r['description']): ?><br><small class="text-muted"><?= e(mb_substr($r['description'],0,80)) ?></small><?php endif; ?></td>
      <td><span class="badge bg-secondary-subtle text-secondary-emphasis"><?= e($r['category'] ?? '-') ?></span></td>
      <td class="text-end fw-semibold"><?= format_price((float)$r['amount']) ?></td>
      <td class="text-end table-actions">
        <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/expense_form.php?id='.(int)$r['id']) ?>"><i class="bi bi-pencil"></i></a>
        <form method="post" class="d-inline" data-confirm="Bu gideri silmek istediğinize emin misiniz?">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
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
