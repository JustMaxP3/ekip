<?php
require_admin();
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="tr" data-bs-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Yönetim') ?> - <?= e(SITE_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar bg-body border-bottom sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="<?= url('admin/index.php') ?>">
      <i class="bi bi-speedometer2 text-primary"></i> Yönetim Paneli
    </a>
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-sm btn-outline-secondary" id="themeToggle" title="Tema"><i class="bi bi-moon-stars"></i></button>
      <a href="<?= url('admin/pos.php') ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-cart3"></i> Yeni Satış</a>
      <a href="<?= url('index.php') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-house"></i> Site</a>
      <a href="<?= url('logout.php') ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Çıkış</a>
    </div>
  </div>
</nav>
<div class="container-fluid">
  <div class="row">
    <aside class="col-md-3 col-lg-2 admin-sidebar bg-body-tertiary p-3 border-end">
      <ul class="nav flex-column gap-1">
        <li class="text-uppercase small text-muted px-2 mt-2">Genel</li>
        <li><a class="nav-link <?= $currentPage==='index.php'?'active':'' ?>" href="<?= url('admin/index.php') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        <li><a class="nav-link <?= $currentPage==='pos.php'?'active':'' ?>" href="<?= url('admin/pos.php') ?>"><i class="bi bi-upc-scan"></i> POS / Satış</a></li>
        <li><a class="nav-link <?= $currentPage==='finance.php'?'active':'' ?>" href="<?= url('admin/finance.php') ?>"><i class="bi bi-graph-up-arrow"></i> Gelir & Gider</a></li>

        <li class="text-uppercase small text-muted px-2 mt-3">Satış</li>
        <li><a class="nav-link <?= $currentPage==='sales.php'||$currentPage==='sale_view.php'?'active':'' ?>" href="<?= url('admin/sales.php') ?>"><i class="bi bi-receipt"></i> Satış Geçmişi</a></li>
        <li><a class="nav-link <?= $currentPage==='stock_movements.php'?'active':'' ?>" href="<?= url('admin/stock_movements.php') ?>"><i class="bi bi-arrow-left-right"></i> Stok Hareketleri</a></li>
        <li><a class="nav-link <?= $currentPage==='expenses.php'||$currentPage==='expense_form.php'?'active':'' ?>" href="<?= url('admin/expenses.php') ?>"><i class="bi bi-cash-stack"></i> Giderler</a></li>
        <li><a class="nav-link <?= $currentPage==='revenues.php'||$currentPage==='revenue_form.php'?'active':'' ?>" href="<?= url('admin/revenues.php') ?>"><i class="bi bi-cash-coin"></i> Manuel Gelirler</a></li>

        <li class="text-uppercase small text-muted px-2 mt-3">Katalog</li>
        <li><a class="nav-link <?= $currentPage==='products.php'||$currentPage==='product_form.php'?'active':'' ?>" href="<?= url('admin/products.php') ?>"><i class="bi bi-box-seam"></i> Ürünler</a></li>
        <li><a class="nav-link <?= $currentPage==='categories.php'?'active':'' ?>" href="<?= url('admin/categories.php') ?>"><i class="bi bi-tags"></i> Kategoriler</a></li>

        <li class="text-uppercase small text-muted px-2 mt-3">Sistem</li>
        <li><a class="nav-link <?= $currentPage==='users.php'||$currentPage==='user_form.php'?'active':'' ?>" href="<?= url('admin/users.php') ?>"><i class="bi bi-people"></i> Kullanıcılar</a></li>
        <li><a class="nav-link <?= $currentPage==='settings.php'?'active':'' ?>" href="<?= url('admin/settings.php') ?>"><i class="bi bi-gear"></i> Ayarlar</a></li>
      </ul>
    </aside>
    <main class="col-md-9 col-lg-10 p-4">
      <?= render_flash() ?>
