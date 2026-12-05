# Ekip Bilgisayar — PHP + MySQL

Türkçe kurumsal site + kullanıcı sistemi + admin paneli + ürün yönetimi.

## Özellikler

- Kayıt / Giriş / Çıkış / Profil / Şifre değiştirme
- Rol tabanlı erişim (user / admin)
- Admin paneli: Dashboard, Kullanıcılar, Ürünler, Kategoriler, Ayarlar
- Kullanıcı CRUD + rol değiştirme + şifre sıfırlama
- Ürün CRUD + görsel yükleme + kategori
- Ürünler sayfası: arama, kategori filtresi, sayfalama
- Bootstrap 5 + koyu/açık tema (localStorage kalıcı)
- Güvenlik: `password_hash()`, PDO prepared statements, CSRF token, XSS için `htmlspecialchars`, session sabitleme koruması

## Kurulum

### 1. Dosyaları yükleyin

XAMPP kullanıyorsanız klasörü şuraya çıkarın:
`C:\xampp\htdocs\ekip-bilgisayar-php`

cPanel / paylaşımlı hosting kullanıyorsanız `public_html` altına yükleyin.

### 2. Veritabanını oluşturun

1. Tarayıcıdan **phpMyAdmin**'i açın (`http://localhost/phpmyadmin`).
2. **Import** sekmesine gelin.
3. `database.sql` dosyasını seçip **Go / Kaydet** deyin.
4. `ekip_bilgisayar` veritabanı ile `users`, `products`, `categories` tabloları oluşacak.

### 3. Bağlantı ayarları

`config/database.php` dosyasını açın ve kullanıcı adı/parolayı sunucunuza göre düzenleyin:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'ekip_bilgisayar');
define('DB_USER', 'root');   // hosting kullanıcı adınız
define('DB_PASS', '');       // hosting parolanız
```

### 4. Test edin

Tarayıcıdan açın:
- `http://localhost/ekip-bilgisayar-php/`

## Varsayılan Admin

- Kullanıcı adı: **admin**
- Şifre: **Admin123!**

**⚠️ İlk girişten sonra bu şifreyi mutlaka değiştirin** (Profilim → Şifre Değiştir).

## Klasör Yapısı

```
ekip-bilgisayar-php/
├── config/
│   ├── config.php         # ortak yapılandırma + session
│   └── database.php       # MySQL/PDO bağlantısı
├── includes/
│   ├── auth.php           # login/logout/require_admin
│   ├── csrf.php           # CSRF token
│   ├── functions.php      # yardımcılar
│   ├── header.php         # public site header + navigasyon
│   └── footer.php
├── admin/
│   ├── _header.php        # admin layout (sidebar + navbar)
│   ├── _footer.php
│   ├── index.php          # Dashboard
│   ├── users.php          # kullanıcı listesi + rol/sil/reset
│   ├── user_form.php      # kullanıcı ekle/düzenle
│   ├── products.php       # ürün listesi
│   ├── product_form.php   # ürün ekle/düzenle + görsel
│   ├── categories.php     # kategori CRUD
│   └── settings.php
├── assets/
│   ├── css/style.css
│   ├── js/script.js       # tema toggle + confirm
│   └── uploads/products/  # ürün görselleri (yazılabilir olmalı)
├── index.php              # Anasayfa
├── hakkimizda.php
├── hizmetler.php
├── urunler.php            # Ürünler (arama+filtre+pagination)
├── projeler.php
├── iletisim.php
├── login.php
├── register.php
├── logout.php
├── profile.php
├── change-password.php
├── database.sql           # şema + admin seed
├── .htaccess
└── README.md
```

## Yükleme Klasörü İzinleri

`assets/uploads/products/` klasörü yazılabilir olmalı:

```bash
chmod -R 755 assets/uploads
```

## Güvenlik Notları

- Tüm sorgular PDO **prepared statement** ile çalışıyor (SQL injection'a karşı).
- Şifreler `password_hash(PASSWORD_DEFAULT)` (bcrypt) ile saklanıyor.
- Tüm POST formlarında CSRF token doğrulaması var.
- Session cookie `HttpOnly` + `SameSite=Lax`.
- Görsel yükleme MIME kontrolü + 5MB limit.
- Admin sayfaları `require_admin()` ile korunuyor.
- Yükleme klasöründe PHP çalıştırma `.htaccess` ile engelli.

Production'da mutlaka HTTPS kullanın ve `config.php` içindeki session cookie ayarına `'secure' => true` ekleyin.
