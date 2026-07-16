<?php
/**
 * MySQL bağlantısı (PDO)
 * Sunucunuza göre kullanıcı adı / parola / veritabanı adını düzenleyin.
 */

define('DB_HOST', 'tokaido.proxy.rlwy.net:38432');
define('DB_NAME', 'railway');
define('DB_USER', 'root');
define('DB_PASS', 'FGouNLRCXHUUHjBMzeMjHxTmWbyFBMWJ');
define('DB_CHARSET', 'utf8mb4_unicode_ci');

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    die('Veritabanı bağlantı hatası: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
