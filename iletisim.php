<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'İletişim';
include __DIR__ . '/includes/header.php';
?>
<section class="hero mb-5 text-center">
  <h1 class="display-5 fw-bold">İletişim</h1>
  <p class="lead text-muted mb-0">Sorularınız, projeleriniz ve destek talepleriniz için bize ulaşın.</p>
</section>

<div class="row g-4 mb-5">
  <div class="col-md-4">
    <div class="feature-card h-100 text-center">
      <div class="feature-icon mx-auto"><i class="bi bi-geo-alt"></i></div>
      <h5>Adres</h5>
      <p class="text-muted mb-0">Örnek Mahallesi<br>Örnek Cad. No:1<br>Şehir / Türkiye</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="feature-card h-100 text-center">
      <div class="feature-icon mx-auto"><i class="bi bi-telephone"></i></div>
      <h5>Telefon & E-Posta</h5>
      <p class="text-muted mb-0">+90 (000) 000 00 00<br>info@ekipbilgisayar.com<br>destek@ekipbilgisayar.com</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="feature-card h-100 text-center">
      <div class="feature-icon mx-auto"><i class="bi bi-clock"></i></div>
      <h5>Çalışma Saatleri</h5>
      <p class="text-muted mb-0">Pazartesi - Cuma: 09:00 - 18:00<br>Cumartesi: 10:00 - 16:00<br>Pazar: Kapalı<br><small>Acil destek: 7/24</small></p>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="feature-card">
      <h4 class="fw-bold mb-3">Bize Yazın</h4>
      <p class="text-muted small">Formu doldurun, en kısa sürede size dönüş yapalım.</p>
      <form>
        <div class="row g-3">
          <div class="col-md-6"><input class="form-control" placeholder="Adınız Soyadınız" required></div>
          <div class="col-md-6"><input type="email" class="form-control" placeholder="E-Posta" required></div>
          <div class="col-md-6"><input class="form-control" placeholder="Telefon"></div>
          <div class="col-md-6"><input class="form-control" placeholder="Konu"></div>
          <div class="col-12"><textarea class="form-control" rows="5" placeholder="Mesajınız" required></textarea></div>
          <div class="col-12"><button type="button" class="btn btn-primary btn-lg"><i class="bi bi-send"></i> Gönder</button></div>
        </div>
      </form>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="feature-card mb-3">
      <h5><i class="bi bi-life-preserver text-primary"></i> Destek Bilgileri</h5>
      <p class="text-muted small mb-2">Teknik destek talepleriniz için destek hattımızı arayabilir veya e-posta gönderebilirsiniz.</p>
      <ul class="list-unstyled small">
        <li><strong>Uzak Destek:</strong> TeamViewer / AnyDesk</li>
        <li><strong>Yerinde Servis:</strong> Aynı gün müdahale</li>
        <li><strong>Yanıt Süresi:</strong> 1 saat içinde</li>
      </ul>
    </div>
    <div class="feature-card">
      <h5><i class="bi bi-question-circle text-primary"></i> Sık Sorulanlar</h5>
      <div class="accordion accordion-flush" id="faqC">
        <?php $faqs = [
          ['Servis için randevu almalı mıyım?','Randevu almanız beklemenizi önler ama gerekli değildir.'],
          ['Fiyat teklifi ne kadar sürede geliyor?','Standart taleplere aynı gün içinde teklif iletilir.'],
          ['Cumartesi hizmet veriyor musunuz?','Evet, 10:00-16:00 saatleri arasında açığız.'],
        ]; foreach ($faqs as $i=>$f): ?>
          <div class="accordion-item">
            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fc<?= $i ?>"><?= e($f[0]) ?></button></h2>
            <div id="fc<?= $i ?>" class="accordion-collapse collapse" data-bs-parent="#faqC"><div class="accordion-body small text-muted"><?= e($f[1]) ?></div></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
