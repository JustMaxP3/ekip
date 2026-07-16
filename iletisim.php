<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'İletişim';
include __DIR__ . '/includes/header.php';
?>
<h1 class="mb-4">İletişim</h1>
<div class="row g-4">
  <div class="col-md-6">
    <div class="p-4 rounded-3 bg-body-tertiary h-100">
      <h5><i class="bi bi-geo-alt text-primary"></i> Adres</h5>
      <p class="text-muted">Örnek Mahallesi, Örnek Cad. No:1<br>Şehir / Türkiye</p>
      <h5 class="mt-3"><i class="bi bi-telephone text-primary"></i> Telefon</h5>
      <p class="text-muted">+90 (000) 000 00 00</p>
      <h5 class="mt-3"><i class="bi bi-envelope text-primary"></i> E-Posta</h5>
      <p class="text-muted mb-0">info@ekipbilgisayar.com</p>
    </div>
  </div>
  <div class="col-md-6">
    <div class="p-4 rounded-3 bg-body-tertiary h-100">
      <h5>Bize Yazın</h5>
      <form>
        <div class="mb-3"><input class="form-control" placeholder="Adınız"></div>
        <div class="mb-3"><input type="email" class="form-control" placeholder="E-Posta"></div>
        <div class="mb-3"><textarea class="form-control" rows="4" placeholder="Mesajınız"></textarea></div>
        <button type="button" class="btn btn-primary">Gönder</button>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
