<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Hizmetler';
include __DIR__ . '/includes/header.php';
$services = [
  ['icon'=>'bi-tools','title'=>'Teknik Servis','desc'=>'Bilgisayar, yazıcı ve çevre birimleri onarımı.'],
  ['icon'=>'bi-router','title'=>'Ağ Kurulumu','desc'=>'Kablolu / kablosuz ağ tasarımı ve kurulumu.'],
  ['icon'=>'bi-shield-lock','title'=>'Güvenlik Sistemleri','desc'=>'Firewall, IP kamera, alarm sistemleri.'],
  ['icon'=>'bi-cloud-arrow-up','title'=>'Bulut Çözümleri','desc'=>'Yedekleme ve bulut altyapı hizmetleri.'],
  ['icon'=>'bi-cart-check','title'=>'Donanım Satışı','desc'=>'Kurumsal donanım ve yazılım tedariği.'],
  ['icon'=>'bi-headset','title'=>'7/24 Destek','desc'=>'Uzaktan ve yerinde teknik destek.'],
];
?>
<h1 class="mb-4">Hizmetlerimiz</h1>
<div class="row g-4">
  <?php foreach ($services as $s): ?>
    <div class="col-md-6 col-lg-4">
      <div class="p-4 rounded-3 bg-body-tertiary h-100">
        <i class="bi <?= e($s['icon']) ?> display-5 text-primary"></i>
        <h4 class="mt-3"><?= e($s['title']) ?></h4>
        <p class="text-muted mb-0"><?= e($s['desc']) ?></p>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
