<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
$pageTitle = 'Ayarlar';
include __DIR__ . '/_header.php';
?>
<h2 class="mb-4">Ayarlar</h2>
<div class="card card-body" style="max-width:640px">
  <p class="text-muted">Site adı, iletişim bilgileri gibi ayarlar burada yönetilebilir. Şu anda örnek amaçlıdır.</p>
  <dl class="row mb-0">
    <dt class="col-sm-4">Site Adı</dt><dd class="col-sm-8"><?= e(SITE_NAME) ?></dd>
    <dt class="col-sm-4">PHP Sürümü</dt><dd class="col-sm-8"><?= e(PHP_VERSION) ?></dd>
    <dt class="col-sm-4">Veritabanı</dt><dd class="col-sm-8"><?= e(DB_NAME) ?> @ <?= e(DB_HOST) ?></dd>
  </dl>
</div>
<?php include __DIR__ . '/_footer.php'; ?>
