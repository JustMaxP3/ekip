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
<div class="admin-page-header">
  <div>
    <h2 class="h3 fw-bold m-0">Dashboard</h2>
    <p class="text-muted small mb-0">Genel durum, finansal özet ve son hareketler</p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= url('admin/finance.php') ?>" class="btn btn-outline-primary"><i class="bi bi-graph-up-arrow"></i> Raporlar</a>
    <a href="<?= url('admin/pos.php') ?>" class="btn btn-success"><i class="bi bi-upc-scan"></i> Barkod ile Satış</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-6 col-xl-3">
    <div class="card stat-card stat-primary h-100"><div class="card-body d-flex align-items-start justify-content-between gap-2">
      <div>
        <span class="text-muted small fw-medium">Toplam Ciro</span>
        <div class="fs-3 fw-bold mt-1"><?= format_price($revenueTotal) ?></div>
        <small class="text-muted">Bugün: <?= format_price($revenueToday) ?></small>
      </div>
      <span class="kpi-icon badge-soft-primary"><i class="bi bi-graph-up"></i></span>
    </div></div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="card stat-card stat-success h-100"><div class="card-body d-flex align-items-start justify-content-between gap-2">
      <div>
        <span class="text-muted small fw-medium">Net Kâr</span>
        <div class="fs-3 fw-bold mt-1 <?= $netProfit<0?'text-danger':'' ?>"><?= format_price($netProfit) ?></div>
        <small class="text-muted">Brüt: <?= format_price($grossProfit) ?></small>
      </div>
      <span class="kpi-icon badge-soft-success"><i class="bi bi-cash-coin"></i></span>
    </div></div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="card stat-card stat-warning h-100"><div class="card-body d-flex align-items-start justify-content-between gap-2">
      <div>
        <span class="text-muted small fw-medium">Toplam Gider</span>
        <div class="fs-3 fw-bold mt-1"><?= format_price($expenseTotal) ?></div>
        <small class="text-muted">Maliyet + gider</small>
      </div>
      <span class="kpi-icon badge-soft-warning"><i class="bi bi-cash-stack"></i></span>
    </div></div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="card stat-card stat-danger h-100"><div class="card-body d-flex align-items-start justify-content-between gap-2">
      <div>
        <span class="text-muted small fw-medium">Bugünkü Satış</span>
        <div class="fs-3 fw-bold mt-1"><?= $salesToday ?></div>
        <small class="text-muted">Düşük stok: <span class="badge <?= $lowStock>0?'badge-soft-danger':'badge-soft-neutral' ?> rounded-pill"><?= $lowStock ?></span></small>
      </div>
      <span class="kpi-icon badge-soft-danger"><i class="bi bi-receipt"></i></span>
    </div></div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card h-100"><div class="card-body d-flex align-items-center justify-content-between">
    <div>
      <div class="text-muted small fw-medium">Toplam Kullanıcı</div>
      <div class="fs-2 fw-bold mt-1"><?= $totalUsers ?></div>
    </div>
    <a href="<?= url('admin/users.php') ?>" class="kpi-icon badge-soft-info text-decoration-none" title="Kullanıcılar"><i class="bi bi-people"></i></a>
  </div></div></div>
  <div class="col-md-4"><div class="card h-100"><div class="card-body d-flex align-items-center justify-content-between">
    <div>
      <div class="text-muted small fw-medium">Toplam Ürün</div>
      <div class="fs-2 fw-bold mt-1"><?= $totalProducts ?></div>
    </div>
    <a href="<?= url('admin/products.php') ?>" class="kpi-icon badge-soft-primary text-decoration-none" title="Ürünler"><i class="bi bi-box-seam"></i></a>
  </div></div></div>
  <div class="col-md-4"><div class="card h-100"><div class="card-body d-flex align-items-center justify-content-between">
    <div>
      <div class="text-muted small fw-medium">Toplam Kategori</div>
      <div class="fs-2 fw-bold mt-1"><?= $totalCategories ?></div>
    </div>
    <a href="<?= url('admin/categories.php') ?>" class="kpi-icon badge-soft-success text-decoration-none" title="Kategoriler"><i class="bi bi-tags"></i></a>
  </div></div></div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="table-card h-100">
      <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-bold m-0"><i class="bi bi-receipt text-primary me-1"></i> Son Satışlar</h5>
        <a href="<?= url('admin/sales.php') ?>" class="btn btn-sm btn-soft-primary">Tümü</a>
      </div>
      <div class="table-responsive"><table class="table table-hover table-sm align-middle mb-0">
        <thead><tr><th>#</th><th>Tarih</th><th>Kullanıcı</th><th class="text-end">Adet</th><th class="text-end">Toplam</th></tr></thead>
        <tbody>
        <?php foreach ($recentSales as $s): ?>
          <tr>
            <td><a class="fw-semibold text-decoration-none" href="<?= url('admin/sale_view.php?id='.(int)$s['id']) ?>">#<?= (int)$s['id'] ?></a></td>
            <td><small class="text-muted"><?= e($s['created_at']) ?></small></td>
            <td><?= e($s['username'] ?? 'Misafir') ?></td>
            <td class="text-end"><span class="badge badge-soft-neutral rounded-pill"><?= (int)$s['item_count'] ?></span></td>
            <td class="text-end fw-semibold text-primary"><?= format_price((float)$s['total_amount']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$recentSales): ?><tr><td colspan="5" class="text-center text-muted py-4">Henüz satış yok.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="table-card h-100">
      <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-bold m-0"><i class="bi bi-box-seam text-primary me-1"></i> Son Eklenen Ürünler</h5>
        <a href="<?= url('admin/products.php') ?>" class="btn btn-sm btn-soft-primary">Tümü</a>
      </div>
      <div class="table-responsive"><table class="table table-hover table-sm align-middle mb-0">
        <thead><tr><th>Ürün</th><th class="text-end">Fiyat</th><th class="text-end">Stok</th></tr></thead>
        <tbody>
        <?php foreach ($recentProducts as $p): ?>
          <tr>
            <td class="fw-medium"><?= e($p['name']) ?></td>
            <td class="text-end"><?= format_price((float)$p['price']) ?></td>
            <td class="text-end"><span class="badge rounded-pill <?= $p['stock']<=5?'badge-soft-danger':'badge-soft-success' ?>"><?= (int)$p['stock'] ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$recentProducts): ?><tr><td colspan="3" class="text-center text-muted py-4">Henüz ürün yok.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/_footer.php'; ?>
