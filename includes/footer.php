</main>
<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <h5 class="fw-bold"><i class="bi bi-cpu-fill text-primary"></i> <?= e(SITE_NAME) ?></h5>
        <p class="text-muted small mb-0"><?= e(SITE_TAGLINE) ?>. Kurumsal ve bireysel müşterilere donanım, ağ, güvenlik ve teknik servis çözümleri sunuyoruz.</p>
      </div>
      <div class="col-6 col-lg-2">
        <h6>Kurumsal</h6>
        <ul class="list-unstyled small">
          <li><a href="<?= url('hakkimizda.php') ?>">Hakkımızda</a></li>
          <li><a href="<?= url('hizmetler.php') ?>">Hizmetler</a></li>
          <li><a href="<?= url('projeler.php') ?>">Projeler</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6>Mağaza</h6>
        <ul class="list-unstyled small">
          <li><a href="<?= url('urunler.php') ?>">Ürünler</a></li>
          <li><a href="<?= url('cart.php') ?>">Sepet</a></li>
          <li><a href="<?= url('iletisim.php') ?>">İletişim</a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <h6>İletişim</h6>
        <ul class="list-unstyled small text-muted">
          <li><i class="bi bi-geo-alt text-primary"></i> Örnek Mah. Örnek Cad. No:1, Şehir</li>
          <li><i class="bi bi-telephone text-primary"></i> +90 (000) 000 00 00</li>
          <li><i class="bi bi-envelope text-primary"></i> info@ekipbilgisayar.com</li>
          <li><i class="bi bi-clock text-primary"></i> Pzt-Cmt 09:00 - 18:00</li>
        </ul>
      </div>
    </div>
    <hr class="my-4">
    <div class="text-center text-muted small">
      &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?> - Tüm hakları saklıdır.
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= url('assets/js/script.js') ?>"></script>
</body>
</html>
