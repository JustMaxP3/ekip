<?php
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$user = current_user();
?>
<!DOCTYPE html>
<html lang="tr" data-bs-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? SITE_NAME) ?> - <?= e(SITE_NAME) ?></title>
<meta name="description" content="<?= e($pageDescription ?? SITE_NAME . ' - ' . SITE_TAGLINE) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg site-navbar sticky-top">
  <div class="container">
    <a class="navbar-brand" href="<?= url('index.php') ?>">
      <span class="brand-mark"><i class="bi bi-cpu-fill"></i></span>
      <span><?= e(SITE_NAME) ?></span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menüyü aç/kapat">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto gap-lg-1 my-2 my-lg-0">
        <li class="nav-item"><a class="nav-link <?= $currentPage==='index.php'?'active':'' ?>" href="<?= url('index.php') ?>">Anasayfa</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='hakkimizda.php'?'active':'' ?>" href="<?= url('hakkimizda.php') ?>">Hakkımızda</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='hizmetler.php'?'active':'' ?>" href="<?= url('hizmetler.php') ?>">Hizmetler</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='urunler.php'?'active':'' ?>" href="<?= url('urunler.php') ?>">Ürünler</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='projeler.php'?'active':'' ?>" href="<?= url('projeler.php') ?>">Projeler</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='iletisim.php'?'active':'' ?>" href="<?= url('iletisim.php') ?>">İletişim</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <button class="btn btn-sm btn-outline-secondary btn-icon" id="themeToggle" type="button" title="Tema" aria-label="Tema değiştir">
          <i class="bi bi-moon-stars"></i>
        </button>
        <?php if ($user): ?>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-primary dropdown-toggle d-inline-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle"></i> <?= e($user['username']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= url('profile.php') ?>"><i class="bi bi-person"></i> Profilim</a></li>
              <li><a class="dropdown-item" href="<?= url('change-password.php') ?>"><i class="bi bi-key"></i> Şifre Değiştir</a></li>
              <?php if (is_admin()): ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= url('admin/index.php') ?>"><i class="bi bi-speedometer2"></i> Yönetim Paneli</a></li>
                <li><a class="dropdown-item" href="<?= url('admin/pos.php') ?>"><i class="bi bi-upc-scan"></i> POS / Satış</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= url('logout.php') ?>"><i class="bi bi-box-arrow-right"></i> Çıkış</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a href="<?= url('login.php') ?>" class="btn btn-sm btn-primary px-3"><i class="bi bi-box-arrow-in-right me-1"></i> Giriş</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4 py-lg-5 flex-grow-1">
<?= render_flash() ?>
