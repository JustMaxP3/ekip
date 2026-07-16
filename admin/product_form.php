<?php
require_once __DIR__ . '/../config/config.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;
$pageTitle = $isEdit ? 'Ürün Düzenle' : 'Yeni Ürün';
$errors = [];
$p = ['name'=>'','description'=>'','price'=>'0','barcode'=>'','image'=>'','stock'=>'0','category_id'=>null];

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id=?');
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    if (!$p) { flash_set('danger','Ürün bulunamadı.'); redirect('admin/products.php'); }
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $p['name']        = trim($_POST['name'] ?? '');
    $p['description'] = trim($_POST['description'] ?? '');
    $p['price']       = str_replace(',', '.', trim($_POST['price'] ?? '0'));
    $p['barcode']     = trim($_POST['barcode'] ?? '');
    $p['stock']       = (int)($_POST['stock'] ?? 0);
    $p['category_id'] = (int)($_POST['category_id'] ?? 0) ?: null;

    if (mb_strlen($p['name']) < 2) $errors[] = 'Ürün adı en az 2 karakter.';
    if (!is_numeric($p['price']) || (float)$p['price'] < 0) $errors[] = 'Geçerli bir fiyat girin.';

    // Görsel yükleme
    $newImage = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        if ($file['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Görsel 5MB\'ı geçemez.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
            if (!isset($allowed[$mime])) {
                $errors[] = 'Sadece JPG, PNG, WEBP, GIF yüklenebilir.';
            } else {
                if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
                $newImage = 'p_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
                if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $newImage)) {
                    $errors[] = 'Görsel yüklenemedi.';
                    $newImage = null;
                }
            }
        }
    }

    if (!$errors) {
        if ($newImage) {
            // eski resmi sil
            if (!empty($p['image']) && file_exists(UPLOAD_DIR . '/' . $p['image'])) {
                @unlink(UPLOAD_DIR . '/' . $p['image']);
            }
            $p['image'] = $newImage;
        }
        if ($isEdit) {
            $pdo->prepare('UPDATE products SET name=?,description=?,price=?,barcode=?,image=?,stock=?,category_id=? WHERE id=?')
                ->execute([$p['name'],$p['description'],$p['price'],$p['barcode'],$p['image'],$p['stock'],$p['category_id'],$id]);
            flash_set('success','Ürün güncellendi.');
        } else {
            $pdo->prepare('INSERT INTO products (name,description,price,barcode,image,stock,category_id) VALUES (?,?,?,?,?,?,?)')
                ->execute([$p['name'],$p['description'],$p['price'],$p['barcode'],$p['image'],$p['stock'],$p['category_id']]);
            flash_set('success','Ürün eklendi.');
        }
        redirect('admin/products.php');
    }
}

include __DIR__ . '/_header.php';
?>
<h2 class="mb-4"><?= $isEdit ? 'Ürünü Düzenle' : 'Yeni Ürün' ?></h2>
<?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" enctype="multipart/form-data" class="row g-3">
  <?= csrf_field() ?>
  <div class="col-lg-8">
    <div class="card card-body">
      <div class="mb-3"><label class="form-label">Ürün Adı</label><input name="name" class="form-control" value="<?= e($p['name']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Açıklama</label><textarea name="description" rows="5" class="form-control"><?= e($p['description']) ?></textarea></div>
      <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Fiyat (₺)</label><input name="price" class="form-control" value="<?= e($p['price']) ?>" required></div>
        <div class="col-md-4 mb-3"><label class="form-label">Stok</label><input type="number" min="0" name="stock" class="form-control" value="<?= e((string)$p['stock']) ?>"></div>
        <div class="col-md-4 mb-3"><label class="form-label">Barkod</label><input name="barcode" class="form-control" value="<?= e($p['barcode']) ?>"></div>
      </div>
      <div class="mb-3"><label class="form-label">Kategori</label>
        <select name="category_id" class="form-select">
          <option value="0">- Seçiniz -</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= (int)$p['category_id']===(int)$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card card-body">
      <label class="form-label">Ürün Görseli</label>
      <?php if (!empty($p['image'])): ?>
        <img src="<?= e(url(UPLOAD_URL.'/'.$p['image'])) ?>" class="img-fluid rounded mb-2" alt="">
      <?php endif; ?>
      <input type="file" name="image" accept="image/*" class="form-control">
      <small class="text-muted mt-1">JPG/PNG/WEBP, max 5MB</small>
    </div>
    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-primary"><i class="bi bi-save"></i> Kaydet</button>
      <a href="<?= url('admin/products.php') ?>" class="btn btn-outline-secondary">İptal</a>
    </div>
  </div>
</form>
<?php include __DIR__ . '/_footer.php'; ?>
