</main>
<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <a class="navbar-brand mb-2" href="<?= url('index.php') ?>">
          <span class="brand-mark"><i class="bi bi-cpu-fill"></i></span>
          <span><?= e(SITE_NAME) ?></span>
        </a>
        <p class="text-muted small mb-0 mt-2"><?= e(SITE_TAGLINE) ?>. Kurumsal ve bireysel müşterilere donanım, ağ, güvenlik ve teknik servis çözümleri sunuyoruz.</p>
      </div>
      <div class="col-6 col-lg-2">
        <h6>Kurumsal</h6>
        <ul class="list-unstyled small mb-0">
          <li><a href="<?= url('hakkimizda.php') ?>">Hakkımızda</a></li>
          <li><a href="<?= url('hizmetler.php') ?>">Hizmetler</a></li>
          <li><a href="<?= url('projeler.php') ?>">Projeler</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6>Mağaza</h6>
        <ul class="list-unstyled small mb-0">
          <li><a href="<?= url('urunler.php') ?>">Ürünler</a></li>
          <li><a href="<?= url('cart.php') ?>">Sepet</a></li>
          <li><a href="<?= url('iletisim.php') ?>">İletişim</a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <h6>İletişim</h6>
        <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-2">
          <li class="d-flex align-items-center gap-2"><i class="bi bi-geo-alt text-primary"></i><span>Örnek Mah. Örnek Cad. No:1, Şehir</span></li>
          <li class="d-flex align-items-center gap-2"><i class="bi bi-telephone text-primary"></i><span>+90 (000) 000 00 00</span></li>
          <li class="d-flex align-items-center gap-2"><i class="bi bi-envelope text-primary"></i><span>info@ekipbilgisayar.com</span></li>
          <li class="d-flex align-items-center gap-2"><i class="bi bi-clock text-primary"></i><span>Pzt-Cmt 09:00 - 18:00</span></li>
        </ul>
      </div>
    </div>
    <hr class="my-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-muted small">
      <span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?> - Tüm hakları saklıdır.</span>
      <span>Güvenilir Bilişim &amp; Teknik Servis Ortağınız</span>
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= url('assets/js/script.js') ?>"></script>
</body>
</html>
