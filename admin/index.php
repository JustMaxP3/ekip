<?php
require_once __DIR__ . '/../config/config.php';
$pageTitle = 'Dashboard';

$totalUsers      = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalProducts   = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalCategories = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();

// Finansal
$revenueTotal = (float)$pdo->query('SELECT COALESCE(SUM(total_amount),0) FROM sales')->fetchColumn()
              + (float)$pdo->query('SELECT COALESCE(SUM(amount),0) FROM revenues')->fetchColumn();
$costTotal    = (float)$pdo->query('SELECT COALESCE(SUM(total_cost),0) FROM sales')->fetchColumn();
$expenseTotal = (float)$pdo->query('SELECT COALESCE(SUM(amount),0) FROM expenses')->fetchColumn();
$grossProfit  = $revenueTotal - $costTotal;
$netProfit    = $grossProfit - $expenseTotal;

$revenueToday = (float)$pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM sales WHERE DATE(created_at)=CURDATE()")->fetchColumn()
              + (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM revenues WHERE revenue_date=CURDATE()")->fetchColumn();
$salesToday   = (int)$pdo->query("SELECT COUNT(*) FROM sales WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$lowStock     = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE stock <= 5')->fetchColumn();

$recentSales    = $pdo->query('SELECT s.*, u.username FROM sales s LEFT JOIN users u ON s.user_id=u.id ORDER BY s.created_at DESC LIMIT 5')->fetchAll();
$recentProducts = $pdo->query('SELECT id, name, price, stock, created_at FROM products ORDER BY created_at DESC LIMIT 5')->fetchAll();

include __DIR__ . '/_header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="m-0">Dashboard</h2>
  <a href="<?= url('admin/pos.php') ?>" class="btn btn-success"><i class="bi bi-upc-scan"></i> Barkod ile Satış</a>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3 col-sm-6">
    <div class="card stat-card stat-primary"><div class="card-body">
      <div class="d-flex justify-content-between"><span class="text-muted small">Toplam Ciro</span><i class="bi bi-graph-up text-primary"></i></div>
      <div class="fs-3 fw-bold"><?= format_price($revenueTotal) ?></div>
      <small class="text-muted">Bugün: <?= format_price($revenueToday) ?></small>
    </div></div>
  </div>
  <div class="col-md-3 col-sm-6">
    <div class="card stat-card stat-success"><div class="card-body">
      <div class="d-flex justify-content-between"><span class="text-muted small">Net Kâr</span><i class="bi bi-cash-coin text-success"></i></div>
      <div class="fs-3 fw-bold <?= $netProfit<0?'text-danger':'' ?>"><?= format_price($netProfit) ?></div>
      <small class="text-muted">Brüt: <?= format_price($grossProfit) ?></small>
    </div></div>
  </div>
  <div class="col-md-3 col-sm-6">
    <div class="card stat-card stat-warning"><div class="card-body">
      <div class="d-flex justify-content-between"><span class="text-muted small">Toplam Gider</span><i class="bi bi-cash-stack text-warning"></i></div>
      <div class="fs-3 fw-bold"><?= format_price($expenseTotal) ?></div>
      <small class="text-muted">Maliyet + gider</small>
    </div></div>
  </div>
  <div class="col-md-3 col-sm-6">
    <div class="card stat-card stat-danger"><div class="card-body">
      <div class="d-flex justify-content-between"><span class="text-muted small">Bugünkü Satış</span><i class="bi bi-receipt text-danger"></i></div>
      <div class="fs-3 fw-bold"><?= $salesToday ?></div>
      <small class="text-muted">Düşük stok: <?= $lowStock ?></small>
    </div></div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card"><div class="card-body">
    <div class="text-muted small">Toplam Kullanıcı</div><div class="display-6 fw-bold"><?= $totalUsers ?></div>
  </div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body">
    <div class="text-muted small">Toplam Ürün</div><div class="display-6 fw-bold"><?= $totalProducts ?></div>
  </div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body">
    <div class="text-muted small">Toplam Kategori</div><div class="display-6 fw-bold"><?= $totalCategories ?></div>
  </div></div></div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card"><div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="card-title m-0">Son Satışlar</h5>
        <a href="<?= url('admin/sales.php') ?>" class="btn btn-sm btn-outline-primary">Tümü</a>
      </div>
      <div class="table-responsive"><table class="table table-sm align-middle">
        <thead><tr><th>#</th><th>Tarih</th><th>Kullanıcı</th><th class="text-end">Adet</th><th class="text-end">Toplam</th></tr></thead>
        <tbody>
        <?php foreach ($recentSales as $s): ?>
          <tr>
            <td><a href="<?= url('admin/sale_view.php?id='.(int)$s['id']) ?>">#<?= (int)$s['id'] ?></a></td>
            <td><small><?= e($s['created_at']) ?></small></td>
            <td><?= e($s['username'] ?? 'Misafir') ?></td>
            <td class="text-end"><?= (int)$s['item_count'] ?></td>
            <td class="text-end fw-semibold"><?= format_price((float)$s['total_amount']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$recentSales): ?><tr><td colspan="5" class="text-center text-muted py-4">Henüz satış yok.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div></div>
  </div>
  <div class="col-lg-5">
    <div class="card"><div class="card-body">
      <h5 class="card-title">Son Eklenen Ürünler</h5>
      <div class="table-responsive"><table class="table table-sm align-middle">
        <thead><tr><th>Ürün</th><th class="text-end">Fiyat</th><th class="text-end">Stok</th></tr></thead>
        <tbody>
        <?php foreach ($recentProducts as $p): ?>
          <tr>
            <td><?= e($p['name']) ?></td>
            <td class="text-end"><?= format_price((float)$p['price']) ?></td>
            <td class="text-end"><span class="badge bg-<?= $p['stock']<=5?'danger':'secondary' ?>"><?= (int)$p['stock'] ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div></div>
  </div>
</div>
<?php include __DIR__ . '/_footer.php'; ?>
