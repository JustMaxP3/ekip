<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Anasayfa';

$featured = $pdo->query('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.created_at DESC LIMIT 4')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="hero mb-5">
  <div class="row align-items-center g-4">
    <div class="col-lg-7">
      <span class="hero-badge mb-3"><i class="bi bi-cpu"></i> Bilişim Çözümleri</span>
      <h1 class="display-4 fw-bold mb-3">İşinizi Büyüten <span class="text-primary">Teknoloji Ortağı</span></h1>
      <p class="lead mb-4 text-secondary">Donanım tedariğinden ağ altyapısına, güvenlik sistemlerinden 7/24 teknik desteğe kadar tüm bilişim ihtiyaçlarınız için tek adres.</p>
      <div class="d-flex gap-2 flex-wrap">
        <a href="<?= url('urunler.php') ?>" class="btn btn-primary btn-lg"><i class="bi bi-box-seam me-1"></i> Ürünleri Keşfedin</a>
        <a href="<?= url('cart.php') ?>" class="btn btn-success btn-lg"><i class="bi bi-upc-scan me-1"></i> Barkodla Satış</a>
        <a href="<?= url('iletisim.php') ?>" class="btn btn-outline-primary btn-lg"><i class="bi bi-chat-dots me-1"></i> İletişim</a>
      </div>
      <div class="d-flex gap-3 mt-4 text-muted small flex-wrap">
        <span class="badge badge-soft-success rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Hızlı teslimat</span>
        <span class="badge badge-soft-primary rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Uygun fiyat garantisi</span>
        <span class="badge badge-soft-info rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Yerinde servis</span>
      </div>
    </div>
    <div class="col-lg-5 text-center d-none d-lg-block">
      <div class="card card-elevated p-4 text-start border-0">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="feature-icon mb-0"><i class="bi bi-pc-display"></i></div>
          <div>
            <div class="fw-bold">Kurumsal BT Altyapısı</div>
            <small class="text-muted">Uçtan uca donanım &amp; servis yönetimi</small>
          </div>
        </div>
        <div class="row g-2 text-center">
          <div class="col-6">
            <div class="p-3 rounded-3 bg-body-tertiary">
              <div class="h4 fw-bold text-primary mb-0">15+</div>
              <small class="text-muted">Yıl Deneyim</small>
            </div>
          </div>
          <div class="col-6">
            <div class="p-3 rounded-3 bg-body-tertiary">
              <div class="h4 fw-bold text-primary mb-0">500+</div>
              <small class="text-muted">Kurumsal Müşteri</small>
            </div>
          </div>
          <div class="col-6">
            <div class="p-3 rounded-3 bg-body-tertiary">
              <div class="h4 fw-bold text-primary mb-0">1200+</div>
              <small class="text-muted">Tamamlanan Proje</small>
            </div>
          </div>
          <div class="col-6">
            <div class="p-3 rounded-3 bg-body-tertiary">
              <div class="h4 fw-bold text-primary mb-0">7/24</div>
              <small class="text-muted">Kesintisiz Destek</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="mb-5">
  <div class="section-header text-center">
    <span class="section-eyebrow mb-2"><i class="bi bi-grid"></i> Hizmetlerimiz</span>
    <h2 class="section-title h2">Öne Çıkan Hizmetlerimiz</h2>
    <p class="section-subtitle mx-auto mb-0">Bilişim altyapınızın her katmanında yanınızdayız.</p>
  </div>
  <div class="row g-4">
    <div class="col-md-6 col-lg-4"><div class="feature-card reveal"><div class="feature-icon"><i class="bi bi-tools"></i></div><h5 class="fw-bold">Teknik Servis</h5><p class="text-muted mb-0">Uzaktan ve yerinde profesyonel destek, aynı gün müdahale.</p></div></div>
    <div class="col-md-6 col-lg-4"><div class="feature-card reveal"><div class="feature-icon"><i class="bi bi-router"></i></div><h5 class="fw-bold">Ağ Altyapısı</h5><p class="text-muted mb-0">Kurumsal kablolu/kablosuz ağ tasarımı ve kurulumu.</p></div></div>
    <div class="col-md-6 col-lg-4"><div class="feature-card reveal"><div class="feature-icon"><i class="bi bi-shield-check"></i></div><h5 class="fw-bold">Güvenlik</h5><p class="text-muted mb-0">Firewall, IP kamera ve veri güvenliği çözümleri.</p></div></div>
    <div class="col-md-6 col-lg-4"><div class="feature-card reveal"><div class="feature-icon"><i class="bi bi-cart-check"></i></div><h5 class="fw-bold">Donanım Satışı</h5><p class="text-muted mb-0">Barkodlu stok yönetimi ile hızlı satış deneyimi.</p></div></div>
    <div class="col-md-6 col-lg-4"><div class="feature-card reveal"><div class="feature-icon"><i class="bi bi-cloud-arrow-up"></i></div><h5 class="fw-bold">Bulut &amp; Yedekleme</h5><p class="text-muted mb-0">Verilerinizi güvence altına alan bulut çözümleri.</p></div></div>
    <div class="col-md-6 col-lg-4"><div class="feature-card reveal"><div class="feature-icon"><i class="bi bi-headset"></i></div><h5 class="fw-bold">7/24 Destek</h5><p class="text-muted mb-0">Kesintisiz iş süreçleri için sürekli destek hattı.</p></div></div>
  </div>
</section>

<section class="mb-5">
  <div class="card card-elevated p-4 p-lg-5 reveal">
    <div class="row g-4 align-items-center">
      <div class="col-lg-7">
        <span class="section-eyebrow mb-2"><i class="bi bi-stars"></i> Avantajlarımız</span>
        <h3 class="fw-bold mb-4">Neden Ekip Bilgisayar?</h3>
        <div class="row g-3">
          <div class="col-md-6"><div class="d-flex gap-3 align-items-start"><div class="kpi-icon badge-soft-primary"><i class="bi bi-award-fill"></i></div><div><strong>15+ Yıl Deneyim</strong><div class="text-muted small">Sektörde birikimli, uzman kadro.</div></div></div></div>
          <div class="col-md-6"><div class="d-flex gap-3 align-items-start"><div class="kpi-icon badge-soft-warning"><i class="bi bi-lightning-charge-fill"></i></div><div><strong>Hızlı Çözüm</strong><div class="text-muted small">Aynı gün destek, hızlı müdahale.</div></div></div></div>
          <div class="col-md-6"><div class="d-flex gap-3 align-items-start"><div class="kpi-icon badge-soft-success"><i class="bi bi-shield-lock-fill"></i></div><div><strong>Güvenli &amp; Şeffaf</strong><div class="text-muted small">Şeffaf fiyatlandırma, tam garanti.</div></div></div></div>
          <div class="col-md-6"><div class="d-flex gap-3 align-items-start"><div class="kpi-icon badge-soft-info"><i class="bi bi-people-fill"></i></div><div><strong>500+ Mutlu Müşteri</strong><div class="text-muted small">Kurumsal ve bireysel referanslar.</div></div></div></div>
        </div>
      </div>
      <div class="col-lg-5 text-center">
        <div class="row g-3">
          <div class="col-6"><div class="card stat-card stat-primary p-3"><div class="display-6 fw-bold text-primary">15+</div><small class="text-muted">Yıl Deneyim</small></div></div>
          <div class="col-6"><div class="card stat-card stat-info p-3"><div class="display-6 fw-bold text-primary">500+</div><small class="text-muted">Müşteri</small></div></div>
          <div class="col-6"><div class="card stat-card stat-success p-3"><div class="display-6 fw-bold text-primary">1200+</div><small class="text-muted">Tamamlanan Proje</small></div></div>
          <div class="col-6"><div class="card stat-card stat-warning p-3"><div class="display-6 fw-bold text-primary">24/7</div><small class="text-muted">Destek</small></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if ($featured): ?>
<section class="mb-5">
  <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
    <div>
      <span class="section-eyebrow mb-2"><i class="bi bi-box-seam"></i> Katalog</span>
      <h2 class="h3 m-0 fw-bold">Öne Çıkan Ürünler</h2>
    </div>
    <a href="<?= url('urunler.php') ?>" class="btn btn-sm btn-soft-primary">Tümü <i class="bi bi-arrow-right ms-1"></i></a>
  </div>
  <div class="row g-3">
    <?php foreach ($featured as $p): ?>
      <div class="col-6 col-md-3">
        <div class="card product-card h-100 reveal">
          <?php $img = $p['image'] ? url(UPLOAD_URL . '/' . $p['image']) : 'https://placehold.co/400x300?text=Urun'; ?>
          <div class="product-img-wrap">
            <img src="<?= e($img) ?>" class="product-img card-img-top" alt="<?= e($p['name']) ?>">
          </div>
          <div class="card-body d-flex flex-column">
            <?php if ($p['category_name']): ?><span class="badge badge-soft-neutral align-self-start mb-2"><?= e($p['category_name']) ?></span><?php endif; ?>
            <h6 class="card-title text-truncate mt-1 mb-2"><?= e($p['name']) ?></h6>
            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
              <span class="fw-bold text-primary"><?= format_price((float)$p['price']) ?></span>
              <?php if ($p['barcode']): ?><small class="text-muted" title="<?= e($p['barcode']) ?>"><i class="bi bi-upc"></i></small><?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="mb-5">
  <div class="section-header text-center">
    <span class="section-eyebrow mb-2"><i class="bi bi-question-circle"></i> SSS</span>
    <h2 class="section-title h2">Sıkça Sorulan Sorular</h2>
  </div>
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="accordion" id="faqHome">
        <?php $faqs = [
          ['Hangi bölgelerde hizmet veriyorsunuz?','Şehir merkezi ve çevre ilçelere yerinde teknik servis, Türkiye geneline kargo ile donanım tedariği sağlıyoruz.'],
          ['Aynı gün servis mümkün mü?','Evet, mesai saatleri içinde iletilen çoğu arıza aynı gün içerisinde çözüme kavuşturulur.'],
          ['Kurumsal fatura kesiyor musunuz?','Tüm satış ve hizmetlerimiz için kurumsal e-fatura düzenliyoruz.'],
          ['Garanti süresi nedir?','Ürünlerimiz üretici garantisi altındadır. Servis işlemlerimizde işçilik garantisi sunulur.'],
        ]; foreach ($faqs as $i=>$f): ?>
          <div class="accordion-item">
            <h2 class="accordion-header"><button class="accordion-button <?= $i>0?'collapsed':'' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>"><?= e($f[0]) ?></button></h2>
            <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i===0?'show':'' ?>" data-bs-parent="#faqHome"><div class="accordion-body text-muted"><?= e($f[1]) ?></div></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="mb-2">
  <div class="cta-banner text-center reveal">
    <h3 class="fw-bold mb-2">Projeleriniz için hazır mıyız?</h3>
    <p class="mb-4 opacity-75">Bilişim ihtiyaçlarınızı birlikte planlayalım. Ücretsiz keşif ve teklif için bize ulaşın.</p>
    <a href="<?= url('iletisim.php') ?>" class="btn btn-light btn-lg fw-semibold"><i class="bi bi-telephone me-1"></i> İletişime Geç</a>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
