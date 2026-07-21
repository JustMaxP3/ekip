<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Hizmetler';
include __DIR__ . '/includes/header.php';

$services = [
  ['bi-tools','Teknik Servis','Bilgisayar, notebook, yazıcı ve çevre birimleri için profesyonel onarım hizmeti. Anakart, ekran, klavye, batarya değişimi ve yazılım kurulumu.',['Aynı gün müdahale','İşçilik garantisi','Orijinal parça']],
  ['bi-router','Ağ Kurulumu','Kablolu ve kablosuz kurumsal ağ tasarımı, yapılandırma, VLAN, VPN ve firewall entegrasyonu.',['Cisco / MikroTik / Ubiquiti','Yapılandırma dokümanı','Uzak yönetim']],
  ['bi-shield-lock','Güvenlik Sistemleri','IP kamera, NVR/DVR, alarm, geçiş kontrol ve firewall çözümleri ile fiziksel ve dijital güvenlik.',['Hikvision / Dahua','4K çözünürlük','Uzaktan izleme']],
  ['bi-cloud-arrow-up','Bulut & Yedekleme','Yerel ve bulut tabanlı yedekleme, felaket kurtarma planları ve Office 365 / Google Workspace kurulumu.',['Otomatik yedek','Şifreli aktarım','Felaket kurtarma']],
  ['bi-cart-check','Donanım Satışı','HP, Lenovo, Dell, Asus, MSI ve daha fazlası. Kurumsal donanım tedariği, barkodlu stok takibi.',['Yetkili bayi','Kurumsal fatura','Toplu iskonto']],
  ['bi-headset','7/24 Teknik Destek','Kesintisiz iş süreçleri için sürekli açık destek hattı, uzak masaüstü ve yerinde servis.',['SLA garantisi','TeamViewer / AnyDesk','Aylık raporlama']],
];
?>
<section class="hero mb-5 text-center">
  <h1 class="display-5 fw-bold">Hizmetlerimiz</h1>
  <p class="lead text-muted mb-0">Bilişim altyapınızın tüm katmanları için uçtan uca çözümler.</p>
</section>

<div class="row g-4">
  <?php foreach ($services as $s): ?>
    <div class="col-md-6 col-lg-4">
      <div class="feature-card h-100">
        <div class="feature-icon"><i class="bi <?= e($s[0]) ?>"></i></div>
        <h4><?= e($s[1]) ?></h4>
        <p class="text-muted"><?= e($s[2]) ?></p>
        <ul class="list-unstyled small mb-0">
          <?php foreach ($s[3] as $b): ?><li><i class="bi bi-check2 text-success"></i> <?= e($b) ?></li><?php endforeach; ?>
        </ul>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<section class="mt-5">
  <h2 class="fw-bold mb-3 text-center">Çalıştığımız Teknolojiler</h2>
  <div class="row g-3 text-center">
    <?php foreach (['HP','Lenovo','Dell','Asus','Cisco','MikroTik','Hikvision','TP-Link','Microsoft','Fortinet'] as $t): ?>
      <div class="col-6 col-md-3 col-lg-2"><div class="p-3 bg-body-tertiary rounded fw-semibold"><?= e($t) ?></div></div>
    <?php endforeach; ?>
  </div>
</section>

<section class="mt-5">
  <h2 class="fw-bold mb-3 text-center">Sıkça Sorulan Sorular</h2>
  <div class="accordion" id="faqSrv">
    <?php $faqs = [
      ['Yerinde servis ücreti var mı?','Bölge içi keşif ücretsizdir. Servis işçiliği yapılan işleme göre belirlenir.'],
      ['Sözleşmeli destek sunuyor musunuz?','Evet, aylık ve yıllık SLA garantili bakım anlaşmaları düzenliyoruz.'],
      ['Uzaktan destek verebiliyor musunuz?','TeamViewer, AnyDesk ve RDP üzerinden anlık uzak destek sunuyoruz.'],
    ]; foreach ($faqs as $i=>$f): ?>
      <div class="accordion-item">
        <h2 class="accordion-header"><button class="accordion-button <?= $i>0?'collapsed':'' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#s<?= $i ?>"><?= e($f[0]) ?></button></h2>
        <div id="s<?= $i ?>" class="accordion-collapse collapse <?= $i===0?'show':'' ?>" data-bs-parent="#faqSrv"><div class="accordion-body text-muted"><?= e($f[1]) ?></div></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
