<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
$pageTitle = 'Ayarlar';
include __DIR__ . '/_header.php';
?>
<div class="admin-page-header">
  <div>
    <h2 class="h3 fw-bold m-0">Ayarlar</h2>
    <p class="text-muted small mb-0">Sistem ve uygulama yapılandırma bilgileri</p>
  </div>
</div>

<div class="form-card" style="max-width:680px">
  <div class="d-flex align-items-center gap-2 mb-3">
    <span class="kpi-icon badge-soft-primary"><i class="bi bi-gear"></i></span>
    <div>
      <h5 class="fw-bold m-0">Sistem Bilgisi</h5>
      <p class="text-muted small m-0">Site adı, iletişim bilgileri gibi ayarlar burada yönetilebilir. Şu anda örnek amaçlıdır.</p>
    </div>
  </div>
  <hr class="my-3">
  <dl class="row mb-0 gy-2">
    <dt class="col-sm-4 text-muted fw-medium">Site Adı</dt><dd class="col-sm-8 fw-semibold"><?= e(SITE_NAME) ?></dd>
    <dt class="col-sm-4 text-muted fw-medium">PHP Sürümü</dt><dd class="col-sm-8"><span class="badge badge-soft-info rounded-pill"><?= e(PHP_VERSION) ?></span></dd>
    <dt class="col-sm-4 text-muted fw-medium">Veritabanı</dt><dd class="col-sm-8"><span class="badge badge-soft-neutral"><?= e(DB_NAME) ?> @ <?= e(DB_HOST) ?></span></dd>
  </dl>
</div>
<?php include __DIR__ . '/_footer.php'; ?>
