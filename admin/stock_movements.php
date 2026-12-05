<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
$pageTitle = 'Stok Hareketleri';

$q       = trim($_GET['q'] ?? '');
$type    = trim($_GET['type'] ?? '');
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 25;

$where = []; $params = [];
if ($q !== '') { $where[] = 'product_name LIKE ?'; $params[] = "%$q%"; }
if ($type !== '' && in_array($type, ['sale','purchase','adjustment','return','manual'], true)) {
    $where[] = 'movement_type = ?'; $params[] = $type;
}
$whereSql = $where ? 'WHERE '.implode(' AND ', $where) : '';

$c = $pdo->prepare("SELECT COUNT(*) FROM stock_movements $whereSql"); $c->execute($params);
$total = (int)$c->fetchColumn();
$pg = paginate($total, $perPage, $page);

$stmt = $pdo->prepare("SELECT m.*, u.username FROM stock_movements m LEFT JOIN users u ON m.user_id=u.id
  $whereSql ORDER BY m.created_at DESC LIMIT $perPage OFFSET {$pg['offset']}");
$stmt->execute($params);
$rows = $stmt->fetchAll();

$typeLabels = ['sale'=>'Satış','purchase'=>'Alış','adjustment'=>'Düzeltme','return'=>'İade','manual'=>'Manuel'];
$typeColors = ['sale'=>'danger','purchase'=>'success','adjustment'=>'warning','return'=>'info','manual'=>'secondary'];

include __DIR__ . '/_header.php';
?>
<div class="admin-page-header">
  <div>
    <h2 class="h3 fw-bold m-0">Stok Hareketleri</h2>
    <p class="text-muted small mb-0">Satış, alış ve stok düzeltme geçmişi (<?= $total ?> kayıt)</p>
  </div>
</div>

<div class="card card-body mb-3">
  <form class="row g-2 align-items-center" method="get">
    <div class="col-md-5"><input name="q" value="<?= e($q) ?>" class="form-control" placeholder="Ürün adı ara..."></div>
    <div class="col-md-3">
      <select name="type" class="form-select">
        <option value="">Tüm Hareket Türleri</option>
        <?php foreach ($typeLabels as $k=>$v): ?><option value="<?= $k ?>" <?= $type===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4 d-flex gap-2">
      <button class="btn btn-primary"><i class="bi bi-funnel"></i> Filtrele</button>
      <a href="<?= url('admin/stock_movements.php') ?>" class="btn btn-outline-secondary">Temizle</a>
    </div>
  </form>
</div>

<div class="table-card"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
  <thead><tr><th>Tarih</th><th>Ürün</th><th>Önceki</th><th>Yeni</th><th>Değişim</th><th>Tür</th><th>Kullanıcı</th><th>Not</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r):
    $tc = $typeColors[$r['movement_type']] ?? 'secondary';
    $badgeClass = $tc === 'secondary' ? 'badge-soft-neutral' : 'badge-soft-' . $tc;
  ?>
    <tr>
      <td><small class="text-muted"><?= e($r['created_at']) ?></small></td>
      <td class="fw-medium"><?= e($r['product_name']) ?></td>
      <td><?= (int)$r['previous_stock'] ?></td>
      <td class="fw-semibold"><?= (int)$r['new_stock'] ?></td>
      <td class="fw-semibold <?= $r['change_qty']<0?'text-danger':'text-success' ?>"><?= ($r['change_qty']>0?'+':'').(int)$r['change_qty'] ?></td>
      <td><span class="badge <?= $badgeClass ?> rounded-pill"><?= e($typeLabels[$r['movement_type']] ?? $r['movement_type']) ?></span></td>
      <td><small><?= e($r['username'] ?? '-') ?></small></td>
      <td><small class="text-muted"><?= e($r['note']) ?></small></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="8" class="text-center text-muted py-4">Kayıt yok.</td></tr><?php endif; ?>
  </tbody>
</table></div></div>

<?php if ($pg['totalPages'] > 1): ?>
<nav class="mt-3"><ul class="pagination pagination-sm">
  <?php for ($i=1;$i<=$pg['totalPages'];$i++):
    $qs = http_build_query(['q'=>$q,'type'=>$type,'page'=>$i]); ?>
    <li class="page-item <?= $i===$pg['page']?'active':'' ?>"><a class="page-link" href="?<?= e($qs) ?>"><?= $i ?></a></li>
  <?php endfor; ?>
</ul></nav>
<?php endif; ?>
<?php include __DIR__ . '/_footer.php'; ?>
