<?php
/**
 * Ortak yapılandırma - her sayfanın en başında include edilir.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Site sabitleri
define('SITE_NAME', 'Ekip Bilgisayar');
define('SITE_TAGLINE', 'Bilişim Çözümleri');

// Yükleme klasörü (public path)
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/products');
define('UPLOAD_URL', 'assets/uploads/products');

// Base URL'i otomatik türet - alt dizinde de çalışır
if (!defined('BASE_URL')) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    // /admin altındaysak bir üste çık
    if (preg_match('#/admin$#', $scriptDir)) {
        $scriptDir = preg_replace('#/admin$#', '', $scriptDir);
    }
    if ($scriptDir === '' || $scriptDir === '.') { $scriptDir = '/'; }
    if (substr($scriptDir, -1) !== '/') { $scriptDir .= '/'; }
    define('BASE_URL', $scriptDir);
}

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
