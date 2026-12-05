<?php
/**
 * Public registration is disabled.
 * New user accounts can only be created by an administrator via the admin panel.
 */
require_once __DIR__ . '/config/config.php';
flash_set('info', 'Yeni müşteri kaydı kapalıdır. Hesap oluşturmak için lütfen yöneticiyle iletişime geçin.');
redirect('login.php');
