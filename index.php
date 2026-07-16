<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Anasayfa';

// Öne çıkan ürünler
$featured = $pdo->query('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.created_at DESC LIMIT 4')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="hero mb-5">
  <div class="row align-items-center">
    <div class="col-lg-7">
      <h1 class="display-4 fw-bold mb-3"><?= e(SITE_NAME) ?></h1>
      <p class="lead mb-4">Kurumsal bilişim çözümleri, donanım tedariği, ağ altyapısı ve teknik destek hizmetleri.</p>
      <div class="d-flex gap-2">
        <a href="<?= url('urunler.php') ?>" class="btn btn-primary btn-lg"><i class="bi bi-box-seam"></i> Ürünler</a>
        <a href="<?= url('iletisim.php') ?>" class="btn btn-outline-primary btn-lg">İletişim</a>
      </div>
    </div>
    <div class="col-lg-5 text-center d-none d-lg-block">
      <i class="bi bi-pc-display" style="font-size: 12rem; color: var(--brand); opacity:.85;"></i>
    </div>
  </div>
</section>

<section class="mb-5">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="p-4 rounded-3 bg-body-tertiary h-100">
        <i class="bi bi-tools display-6 text-primary"></i>
        <h4 class="mt-3">Teknik Destek</h4>
        <p class="text-muted mb-0">Uzaktan ve yerinde profesyonel destek.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-4 rounded-3 bg-body-tertiary h-100">
        <i class="bi bi-router display-6 text-primary"></i>
        <h4 class="mt-3">Ağ Altyapısı</h4>
        <p class="text-muted mb-0">Kurumsal ağ tasarımı ve kurulumu.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-4 rounded-3 bg-body-tertiary h-100">
        <i class="bi bi-shield-check display-6 text-primary"></i>
        <h4 class="mt-3">Güvenlik</h4>
        <p class="text-muted mb-0">Firewall, kamera ve veri güvenliği.</p>
      </div>
    </div>
  </div>
</section>

<?php if ($featured): ?>
<section class="mb-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h3 m-0">Öne Çıkan Ürünler</h2>
    <a href="<?= url('urunler.php') ?>" class="btn btn-sm btn-outline-primary">Tümü <i class="bi bi-arrow-right"></i></a>
  </div>
  <div class="row g-3">
    <?php foreach ($featured as $p): ?>
      <div class="col-6 col-md-3">
        <div class="card product-card h-100">
          <?php $img = $p['image'] ? url(UPLOAD_URL . '/' . $p['image']) : 'https://placehold.co/400x300?text=Urun'; ?>
          <img src="<?= e($img) ?>" class="product-img card-img-top" alt="<?= e($p['name']) ?>">
          <div class="card-body">
            <h6 class="card-title text-truncate"><?= e($p['name']) ?></h6>
            <div class="d-flex justify-content-between align-items-center">
              <span class="fw-bold text-primary"><?= format_price((float)$p['price']) ?></span>
              <?php if ($p['barcode']): ?><small class="text-muted"><i class="bi bi-upc"></i> <?= e($p['barcode']) ?></small><?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
