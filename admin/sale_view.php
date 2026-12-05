<?php
require_once __DIR__ . '/../config/config.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT s.*, u.username, u.fullname FROM sales s LEFT JOIN users u ON s.user_id=u.id WHERE s.id=?');
$stmt->execute([$id]);
$sale = $stmt->fetch();
if (!$sale) { flash_set('danger','Satış bulunamadı.'); redirect('admin/sales.php'); }

$items = $pdo->prepare('SELECT * FROM sale_items WHERE sale_id=? ORDER BY id');
$items->execute([$id]);
$items = $items->fetchAll();

$pageTitle = 'Satış #' . $id;
include __DIR__ . '/_header.php';
?>
<div class="admin-page-header">
  <div>
    <h2 class="h3 fw-bold m-0">Satış Detayı #<?= (int)$sale['id'] ?></h2>
    <p class="text-muted small mb-0">Satış kalemleri, maliyet ve kâr dökümü</p>
  </div>
  <a href="<?= url('admin/sales.php') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Listeye Dön</a>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-6 col-xl-3"><div class="card stat-card stat-info h-100"><div class="card-body"><small class="text-muted fw-medium">Tarih</small><div class="fw-semibold mt-1"><?= e($sale['created_at']) ?></div></div></div></div>
  <div class="col-md-6 col-xl-3"><div class="card stat-card stat-info h-100"><div class="card-body"><small class="text-muted fw-medium">Kullanıcı</small><div class="fw-semibold mt-1"><?= e($sale['fullname'] ?? $sale['username'] ?? 'Misafir') ?></div></div></div></div>
  <div class="col-md-6 col-xl-3"><div class="card stat-card stat-success h-100"><div class="card-body"><small class="text-muted fw-medium">Ürün Adedi</small><div class="fw-semibold mt-1"><?= (int)$sale['item_count'] ?></div></div></div></div>
  <div class="col-md-6 col-xl-3"><div class="card stat-card stat-primary h-100"><div class="card-body"><small class="text-muted fw-medium">Toplam</small><div class="fw-bold text-primary fs-5 mt-1"><?= format_price((float)$sale['total_amount']) ?></div></div></div></div>
</div>

<div class="table-card"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
  <thead><tr><th>Ürün</th><th>Barkod</th><th class="text-end">Birim</th><th class="text-end">Adet</th><th class="text-end">Ara Toplam</th></tr></thead>
  <tbody>
  <?php foreach ($items as $it): ?>
    <tr>
      <td class="fw-medium"><?= e($it['product_name']) ?></td>
      <td><span class="badge badge-soft-neutral"><i class="bi bi-upc"></i> <?= e($it['barcode'] ?: '-') ?></span></td>
      <td class="text-end"><?= format_price((float)$it['unit_price']) ?></td>
      <td class="text-end"><?= (int)$it['quantity'] ?></td>
      <td class="text-end fw-semibold"><?= format_price((float)$it['subtotal']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
  <tfoot>
    <tr><td colspan="4" class="text-end fw-bold">Toplam</td><td class="text-end fw-bold text-primary"><?= format_price((float)$sale['total_amount']) ?></td></tr>
    <tr><td colspan="4" class="text-end text-muted">Maliyet</td><td class="text-end text-muted"><?= format_price((float)$sale['total_cost']) ?></td></tr>
    <tr><td colspan="4" class="text-end text-muted">Brüt Kâr</td><td class="text-end fw-semibold text-success"><?= format_price((float)$sale['total_amount']-(float)$sale['total_cost']) ?></td></tr>
  </tfoot>
</table></div></div>

<?php include __DIR__ . '/_footer.php'; ?>
