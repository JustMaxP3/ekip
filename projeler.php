<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Projeler';
include __DIR__ . '/includes/header.php';
?>
<h1 class="mb-4">Projelerimiz</h1>
<p class="text-muted mb-4">Tamamladığımız kurumsal projelerden bazıları.</p>
<div class="row g-4">
  <?php foreach ([
    ['t'=>'Fabrika Ağ Altyapısı','d'=>'50+ kullanıcılı üretim tesisi için uçtan uca ağ kurulumu.'],
    ['t'=>'Kamera Sistemleri','d'=>'32 kanallı IP kamera ve NVR entegrasyonu.'],
    ['t'=>'Ofis Kurulumu','d'=>'Yeni ofis için komple donanım ve yazılım kurulumu.'],
    ['t'=>'Sunucu Sanallaştırma','d'=>'Fiziksel sunucuların sanal ortama taşınması.'],
  ] as $p): ?>
    <div class="col-md-6">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-check2-square text-primary"></i> <?= e($p['t']) ?></h5>
          <p class="card-text text-muted"><?= e($p['d']) ?></p>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
