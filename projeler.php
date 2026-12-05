<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Projeler';
include __DIR__ . '/includes/header.php';
$projects = [
  ['t'=>'Fabrika Ağ Altyapısı','d'=>'50+ kullanıcılı üretim tesisi için uçtan uca kablolu/kablosuz ağ tasarımı, VLAN segmentasyonu ve merkezi yönetim.','tech'=>'Cisco, MikroTik, Ubiquiti','res'=>'%40 hız artışı, kesintisiz üretim'],
  ['t'=>'IP Kamera Sistemi','d'=>'32 kanallı 4K IP kamera + NVR entegrasyonu, mobil izleme ve gece görüş özellikleri.','tech'=>'Hikvision, Dahua','res'=>'7/24 güvenli izleme'],
  ['t'=>'Yeni Ofis Kurulumu','d'=>'30 kişilik ofis için komple donanım tedariği, ağ, telefon, kamera ve yazılım kurulumu.','tech'=>'HP, Lenovo, Microsoft 365','res'=>'2 haftada tam kurulum'],
  ['t'=>'Sunucu Sanallaştırma','d'=>'6 adet fiziksel sunucunun Hyper-V üzerinde konsolide edilmesi, yüksek erişilebilirlik.','tech'=>'Windows Server, Hyper-V','res'=>'%60 donanım tasarrufu'],
  ['t'=>'Firewall & VPN','d'=>'Şube-merkez arası site-to-site VPN kurulumu, kurumsal firewall politikaları.','tech'=>'Fortinet, MikroTik','res'=>'Güvenli uzaktan erişim'],
  ['t'=>'Bulut Yedekleme','d'=>'Kritik verilerin şifreli bulut yedeklemesi ve otomatik felaket kurtarma planı.','tech'=>'Veeam, AWS S3','res'=>'RPO < 1 saat'],
];
?>
<section class="hero mb-5 text-center">
  <span class="hero-badge mb-3"><i class="bi bi-briefcase"></i> Referanslar</span>
  <h1 class="display-5 fw-bold mb-2">Projelerimiz</h1>
  <p class="lead text-secondary mb-0">Tamamladığımız kurumsal bilişim projelerinden seçkiler.</p>
</section>

<div class="row g-4">
  <?php foreach ($projects as $p): ?>
    <div class="col-md-6 col-lg-4">
      <div class="feature-card d-flex flex-column reveal">
        <div class="feature-icon"><i class="bi bi-diagram-3"></i></div>
        <h5 class="fw-bold"><?= e($p['t']) ?></h5>
        <p class="text-muted small"><?= e($p['d']) ?></p>
        <div class="mt-auto pt-3 border-top d-grid gap-2 small">
          <div><span class="badge badge-soft-neutral me-1">Teknoloji</span> <span class="text-secondary"><?= e($p['tech']) ?></span></div>
          <div><span class="badge badge-soft-success me-1">Sonuç</span> <span class="fw-semibold text-success"><?= e($p['res']) ?></span></div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
