<?php
require_admin();
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$adminUser   = current_user();
?>
<!DOCTYPE html>
<html lang="tr" data-bs-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Yönetim') ?> - <?= e(SITE_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-md admin-navbar sticky-top">
  <div class="container-fluid px-3 px-lg-4">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-sm btn-outline-secondary d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminSidebarNav" aria-controls="adminSidebarNav" aria-expanded="false" aria-label="Menüyü aç/kapat">
        <i class="bi bi-list fs-5"></i>
      </button>
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2 m-0" href="<?= url('admin/index.php') ?>">
        <span class="brand-mark"><i class="bi bi-speedometer2"></i></span>
        <span>Yönetim Paneli</span>
      </a>
    </div>
    <div class="d-flex align-items-center gap-2">
      <?php if ($adminUser): ?>
        <span class="badge badge-soft-neutral rounded-pill d-none d-lg-inline-flex align-items-center gap-1 px-3 py-2">
          <i class="bi bi-person-circle"></i> <?= e($adminUser['username']) ?>
        </span>
      <?php endif; ?>
      <button class="btn btn-sm btn-outline-secondary btn-icon" id="themeToggle" title="Tema Değiştir" type="button"><i class="bi bi-moon-stars"></i></button>
      <a href="<?= url('admin/pos.php') ?>" class="btn btn-sm btn-success"><i class="bi bi-upc-scan"></i> <span class="d-none d-sm-inline">Yeni Satış</span></a>
      <a href="<?= url('index.php') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-house"></i> <span class="d-none d-sm-inline">Site</span></a>
      <a href="<?= url('logout.php') ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> <span class="d-none d-sm-inline">Çıkış</span></a>
    </div>
  </div>
</nav>
<div class="container-fluid">
  <div class="row">
    <aside class="col-md-3 col-lg-2 admin-sidebar p-3">
      <div class="collapse d-md-block" id="adminSidebarNav">
        <ul class="nav flex-column gap-1">
          <li class="admin-sidebar-section">Genel</li>
          <li><a class="nav-link <?= $currentPage==='index.php'?'active':'' ?>" href="<?= url('admin/index.php') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
          <li><a class="nav-link <?= $currentPage==='pos.php'?'active':'' ?>" href="<?= url('admin/pos.php') ?>"><i class="bi bi-upc-scan"></i> POS / Satış</a></li>
          <li><a class="nav-link <?= $currentPage==='finance.php'?'active':'' ?>" href="<?= url('admin/finance.php') ?>"><i class="bi bi-graph-up-arrow"></i> Gelir &amp; Gider</a></li>

          <li class="admin-sidebar-section mt-2">Satış</li>
          <li><a class="nav-link <?= $currentPage==='sales.php'||$currentPage==='sale_view.php'?'active':'' ?>" href="<?= url('admin/sales.php') ?>"><i class="bi bi-receipt"></i> Satış Geçmişi</a></li>
          <li><a class="nav-link <?= $currentPage==='stock_movements.php'?'active':'' ?>" href="<?= url('admin/stock_movements.php') ?>"><i class="bi bi-arrow-left-right"></i> Stok Hareketleri</a></li>
          <li><a class="nav-link <?= $currentPage==='expenses.php'||$currentPage==='expense_form.php'?'active':'' ?>" href="<?= url('admin/expenses.php') ?>"><i class="bi bi-cash-stack"></i> Giderler</a></li>
          <li><a class="nav-link <?= $currentPage==='revenues.php'||$currentPage==='revenue_form.php'?'active':'' ?>" href="<?= url('admin/revenues.php') ?>"><i class="bi bi-cash-coin"></i> Manuel Gelirler</a></li>

          <li class="admin-sidebar-section mt-2">Katalog</li>
          <li><a class="nav-link <?= $currentPage==='products.php'||$currentPage==='product_form.php'?'active':'' ?>" href="<?= url('admin/products.php') ?>"><i class="bi bi-box-seam"></i> Ürünler</a></li>
          <li><a class="nav-link <?= $currentPage==='categories.php'?'active':'' ?>" href="<?= url('admin/categories.php') ?>"><i class="bi bi-tags"></i> Kategoriler</a></li>

          <li class="admin-sidebar-section mt-2">Sistem</li>
          <li><a class="nav-link <?= $currentPage==='users.php'||$currentPage==='user_form.php'?'active':'' ?>" href="<?= url('admin/users.php') ?>"><i class="bi bi-people"></i> Kullanıcılar</a></li>
          <li><a class="nav-link <?= $currentPage==='settings.php'?'active':'' ?>" href="<?= url('admin/settings.php') ?>"><i class="bi bi-gear"></i> Ayarlar</a></li>
        </ul>
      </div>
    </aside>
    <main class="col-md-9 col-lg-10 p-3 p-md-4">
      <?= render_flash() ?>
