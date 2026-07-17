<?php
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$user = current_user();
// Sepet sayacı (nav için)
if (!function_exists('cart_count')) {
  require_once __DIR__ . '/cart.php';
}
$__navCartCount = cart_count();
?>
<!DOCTYPE html>
<html lang="tr" data-bs-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? SITE_NAME) ?> - <?= e(SITE_NAME) ?></title>
<meta name="description" content="<?= e($pageDescription ?? SITE_NAME . ' - ' . SITE_TAGLINE) ?>">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body sticky-top border-bottom shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= url('index.php') ?>">
      <i class="bi bi-cpu-fill text-primary"></i> <?= e(SITE_NAME) ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link <?= $currentPage==='index.php'?'active':'' ?>" href="<?= url('index.php') ?>">Anasayfa</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='hakkimizda.php'?'active':'' ?>" href="<?= url('hakkimizda.php') ?>">Hakkımızda</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='hizmetler.php'?'active':'' ?>" href="<?= url('hizmetler.php') ?>">Hizmetler</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='urunler.php'?'active':'' ?>" href="<?= url('urunler.php') ?>">Ürünler</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='projeler.php'?'active':'' ?>" href="<?= url('projeler.php') ?>">Projeler</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='iletisim.php'?'active':'' ?>" href="<?= url('iletisim.php') ?>">İletişim</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <a href="<?= url('cart.php') ?>" class="btn btn-sm btn-outline-primary position-relative" title="Sepet">
          <i class="bi bi-cart3"></i>
          <span id="navCartBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger <?= $__navCartCount===0?'d-none':'' ?>"><?= (int)$__navCartCount ?></span>
        </a>
        <button class="btn btn-sm btn-outline-secondary" id="themeToggle" type="button" title="Tema">
          <i class="bi bi-moon-stars"></i>
        </button>
        <?php if ($user): ?>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i> <?= e($user['username']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= url('profile.php') ?>"><i class="bi bi-person"></i> Profilim</a></li>
              <li><a class="dropdown-item" href="<?= url('change-password.php') ?>"><i class="bi bi-key"></i> Şifre Değiştir</a></li>
              <?php if (is_admin()): ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= url('admin/index.php') ?>"><i class="bi bi-speedometer2"></i> Yönetim Paneli</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= url('logout.php') ?>"><i class="bi bi-box-arrow-right"></i> Çıkış</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a href="<?= url('login.php') ?>" class="btn btn-sm btn-outline-primary">Giriş</a>
          <a href="<?= url('register.php') ?>" class="btn btn-sm btn-primary">Kayıt Ol</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
<?= render_flash() ?>
</main>
