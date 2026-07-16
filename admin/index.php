<?php
require_once __DIR__ . '/../config/config.php';
$pageTitle = 'Dashboard';

$totalUsers      = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalProducts   = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalCategories = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$recentUsers     = $pdo->query('SELECT id, fullname, username, email, created_at FROM users ORDER BY created_at DESC LIMIT 5')->fetchAll();
$recentProducts  = $pdo->query('SELECT id, name, price, created_at FROM products ORDER BY created_at DESC LIMIT 5')->fetchAll();

include __DIR__ . '/_header.php';
?>
<h2 class="mb-4">Dashboard</h2>
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card stat-card"><div class="card-body">
      <div class="text-muted small">Toplam Kullanıcı</div>
      <div class="display-6 fw-bold"><?= $totalUsers ?></div>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card stat-card"><div class="card-body">
      <div class="text-muted small">Toplam Ürün</div>
      <div class="display-6 fw-bold"><?= $totalProducts ?></div>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card stat-card"><div class="card-body">
      <div class="text-muted small">Toplam Kategori</div>
      <div class="display-6 fw-bold"><?= $totalCategories ?></div>
    </div></div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="card"><div class="card-body">
      <h5 class="card-title">Son Kayıt Olan Kullanıcılar</h5>
      <div class="table-responsive"><table class="table table-sm">
        <thead><tr><th>Ad Soyad</th><th>Kullanıcı</th><th>Tarih</th></tr></thead>
        <tbody>
        <?php foreach ($recentUsers as $u): ?>
          <tr><td><?= e($u['fullname']) ?></td><td><?= e($u['username']) ?></td><td><?= e($u['created_at']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div></div>
  </div>
  <div class="col-lg-6">
    <div class="card"><div class="card-body">
      <h5 class="card-title">Son Eklenen Ürünler</h5>
      <div class="table-responsive"><table class="table table-sm">
        <thead><tr><th>Ürün</th><th>Fiyat</th><th>Tarih</th></tr></thead>
        <tbody>
        <?php foreach ($recentProducts as $p): ?>
          <tr><td><?= e($p['name']) ?></td><td><?= format_price((float)$p['price']) ?></td><td><?= e($p['created_at']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div></div>
  </div>
</div>
<?php include __DIR__ . '/_footer.php'; ?>
