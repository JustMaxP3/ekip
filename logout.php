<?php
require_once __DIR__ . '/config/config.php';
logout_user();
// yeni bir oturum başlat, flash mesaj için
session_start();
$_SESSION['flash'][] = ['type'=>'success','message'=>'Çıkış yapıldı.'];
header('Location: ' . BASE_URL . 'index.php');
exit;
