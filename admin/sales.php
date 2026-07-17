<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
$pageTitle = 'Satış Geçmişi';

$q       = trim($_GET['q'] ?? '');
$from    = trim($_GET['from'] ?? '');
$to      = trim($_GET['to'] ?? '');
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;

$where = []; $params = [];
if ($q !== '') {
    $where[] = '(s.id = ? OR EXISTS(SELECT 1 FROM sale_items si WHERE si.sale_id=s.id AND (si.product_name LIKE ? OR si.barcode LIKE ?)))';
    $like = "%$q%";
    array_push($params, (int)$q ?: 0, $like, $like);
}
if ($from !== '') { $where[] = 'DATE(s.created_at) >= ?'; $params[] = $from; }
if ($to   !== '') { $where[] = 'DATE(s.created_at) <= ?'; $params[] = $to; }
$whereSql = $where ? 'WHERE '.implode(' AND ', $where) : '';

$c = $pdo->prepare("SELECT COUNT(*) FROM sales s $whereSql"); $c->execute($params);
$total = (int)$c->fetchColumn();
$pg = paginate($total, $perPage, $page);

$sumRow = $pdo->prepare("SELECT COALESCE(SUM(total_amount),0) rev, COALESCE(SUM(item_count),0) items FROM sales s $whereSql");
$sumRow->execute($params);
$sum = $sumRow->fetch();

$stmt = $pdo->prepare("SELECT s.*, u.username FROM sales s LEFT JOIN users u ON s.user_id=u.id
  $whereSql ORDER BY s.created_at DESC LIMIT $perPage OFFSET {$pg['offset']}");
$stmt->execute($params);
$sales = $stmt->fetchAll();

include __DIR__ . '/_header.php';
?>
<h2 class="mb-3">Satış Geçmişi</h2>
<form class="row g-2 mb-3" method="get">
  <div class="col-md-4"><input name="q" value="<?= e($q) ?>" class="form-control" placeholder="Satış # / ürün adı / barkod"></div>
  <div class="col-md-2"><input type="date" name="from" value="<?= e($from) ?>" class="form-control"></div>
  <div class="col-md-2"><input type="date" name="to" value="<?= e($to) ?>" class="form-control"></div>
  <div class="col-md-4">
    <button class="btn btn-primary"><i class="bi bi-search"></i> Filtrele</button>
    <a href="<?= url('admin/sales.php') ?>" class="btn btn-outline-secondary">Temizle</a>
  </div>
</form>

<div class="row g-2 mb-3">
  <div class="col-md-4"><div class="p-3 bg-body-tertiary rounded"><small class="text-muted">Kayıt</small><div class="fs-4 fw-bold"><?= $total ?></div></div></div>
  <div class="col-md-4"><div class="p-3 bg-body-tertiary rounded"><small class="text-muted">Ürün Adedi</small><div class="fs-4 fw-bold"><?= (int)$sum['items'] ?></div></div></div>
  <div class="col-md-4"><div class="p-3 bg-body-tertiary rounded"><small class="text-muted">Ciro</small><div class="fs-4 fw-bold text-primary"><?= format_price((float)$sum['rev']) ?></div></div></div>
</div>

<div class="card"><div class="table-responsive"><table class="table table-hover m-0 align-middle">
  <thead><tr><th>#</th><th>Tarih</th><th>Kullanıcı</th><th class="text-end">Ürün</th><th class="text-end">Toplam</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($sales as $s): ?>
    <tr>
      <td>#<?= (int)$s['id'] ?></td>
      <td><small><?= e($s['created_at']) ?></small></td>
      <td><?= e($s['username'] ?? 'Misafir') ?></td>
      <td class="text-end"><?= (int)$s['item_count'] ?></td>
      <td class="text-end fw-semibold text-primary"><?= format_price((float)$s['total_amount']) ?></td>
      <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= url('admin/sale_view.php?id='.(int)$s['id']) ?>"><i class="bi bi-eye"></i> Detay</a></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$sales): ?><tr><td colspan="6" class="text-center text-muted py-4">Kayıt yok.</td></tr><?php endif; ?>
  </tbody>
</table></div></div>

<?php if ($pg['totalPages'] > 1): ?>
<nav class="mt-3"><ul class="pagination pagination-sm">
  <?php for ($i=1;$i<=$pg['totalPages'];$i++):
    $qs = http_build_query(['q'=>$q,'from'=>$from,'to'=>$to,'page'=>$i]); ?>
    <li class="page-item <?= $i===$pg['page']?'active':'' ?>"><a class="page-link" href="?<?= e($qs) ?>"><?= $i ?></a></li>
  <?php endfor; ?>
</ul></nav>
<?php endif; ?>

<?php include __DIR__ . '/_footer.php'; ?>
