<?php
/**
 * The public shopping cart has been retired.
 * The POS / barcode sales system now lives in the admin panel.
 */
require_once __DIR__ . '/config/config.php';
if (is_admin()) {
    redirect('admin/pos.php');
}
flash_set('info', 'Satış / kasa modülü yalnızca yönetici panelinde kullanılabilir.');
redirect('login.php');
