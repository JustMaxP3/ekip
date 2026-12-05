<?php
require_once __DIR__ . '/../config/config.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;
$pageTitle = $isEdit ? 'Ürün Düzenle' : 'Yeni Ürün';
$errors = [];
$p = ['name'=>'','description'=>'','price'=>'0','purchase_price'=>'0','barcode'=>'','image'=>'','stock'=>'0','category_id'=>null];

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id=?');
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    if (!$p) { flash_set('danger','Ürün bulunamadı.'); redirect('admin/products.php'); }
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $prevStock = (int)($p['stock'] ?? 0);
    $p['name']           = trim($_POST['name'] ?? '');
    $p['description']    = trim($_POST['description'] ?? '');
    $p['price']          = str_replace(',', '.', trim($_POST['price'] ?? '0'));
    $p['purchase_price'] = str_replace(',', '.', trim($_POST['purchase_price'] ?? '0'));
    $p['barcode']        = trim($_POST['barcode'] ?? '') ?: null;
    $newStock            = (int)($_POST['stock'] ?? 0);
    $p['stock']          = $newStock;
    $p['category_id']    = (int)($_POST['category_id'] ?? 0) ?: null;

    if (mb_strlen($p['name']) < 2) $errors[] = 'Ürün adı en az 2 karakter.';
    if (!is_numeric($p['price']) || (float)$p['price'] < 0) $errors[] = 'Geçerli bir satış fiyatı girin.';
    if (!is_numeric($p['purchase_price']) || (float)$p['purchase_price'] < 0) $errors[] = 'Geçerli bir alış fiyatı girin.';

    // Görsel
    $newImage = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        if ($file['size'] > 5 * 1024 * 1024) $errors[] = 'Görsel 5MB\'ı geçemez.';
        else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
            if (!isset($allowed[$mime])) $errors[] = 'Sadece JPG, PNG, WEBP, GIF yüklenebilir.';
            else {
                if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
                $newImage = 'p_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
                if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $newImage)) {
                    $errors[] = 'Görsel yüklenemedi.'; $newImage = null;
                }
            }
        }
    }

    if (!$errors) {
        if ($newImage) {
            if (!empty($p['image']) && file_exists(UPLOAD_DIR . '/' . $p['image'])) @unlink(UPLOAD_DIR . '/' . $p['image']);
            $p['image'] = $newImage;
        }
        if ($isEdit) {
            $pdo->prepare('UPDATE products SET name=?,description=?,price=?,purchase_price=?,barcode=?,image=?,stock=?,category_id=? WHERE id=?')
                ->execute([$p['name'],$p['description'],$p['price'],$p['purchase_price'],$p['barcode'],$p['image'],$p['stock'],$p['category_id'],$id]);
            if ($newStock !== $prevStock) {
                $u = current_user();
                $pdo->prepare('INSERT INTO stock_movements (product_id,product_name,previous_stock,new_stock,change_qty,movement_type,note,user_id) VALUES (?,?,?,?,?,?,?,?)')
                    ->execute([$id,$p['name'],$prevStock,$newStock,$newStock-$prevStock,'adjustment','Ürün düzenlemesinde stok değişimi',$u['id'] ?? null]);
            }
            flash_set('success','Ürün güncellendi.');
        } else {
            $pdo->prepare('INSERT INTO products (name,description,price,purchase_price,barcode,image,stock,category_id) VALUES (?,?,?,?,?,?,?,?)')
                ->execute([$p['name'],$p['description'],$p['price'],$p['purchase_price'],$p['barcode'],$p['image'],$p['stock'],$p['category_id']]);
            $newId = (int)$pdo->lastInsertId();
            if ($newStock > 0) {
                $u = current_user();
                $pdo->prepare('INSERT INTO stock_movements (product_id,product_name,previous_stock,new_stock,change_qty,movement_type,note,user_id) VALUES (?,?,?,?,?,?,?,?)')
                    ->execute([$newId,$p['name'],0,$newStock,$newStock,'purchase','Yeni ürün açılış stoğu',$u['id'] ?? null]);
            }
            flash_set('success','Ürün eklendi.');
        }
        redirect('admin/products.php');
    }
}

include __DIR__ . '/_header.php';
?>
<div class="admin-page-header">
  <div>
    <h2 class="h3 fw-bold m-0"><?= $isEdit ? 'Ürünü Düzenle' : 'Yeni Ürün' ?></h2>
    <p class="text-muted small mb-0"><?= $isEdit ? 'Ürün bilgilerini ve stok miktarını güncelleyin' : 'Kataloğa yeni ürün ekleyin' ?></p>
  </div>
  <a href="<?= url('admin/products.php') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Ürünlere Dön</a>
</div>

<?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" enctype="multipart/form-data" class="row g-4">
  <?= csrf_field() ?>
  <div class="col-lg-8">
    <div class="form-card">
      <div class="mb-3"><label class="form-label">Ürün Adı</label><input name="name" class="form-control" value="<?= e($p['name']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Açıklama</label><textarea name="description" rows="5" class="form-control"><?= e($p['description']) ?></textarea></div>
      <div class="row g-3">
        <div class="col-md-3"><label class="form-label">Satış Fiyatı (₺)</label><input name="price" class="form-control" value="<?= e($p['price']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Alış Fiyatı (₺)</label><input name="purchase_price" class="form-control" value="<?= e($p['purchase_price']) ?>"></div>
        <div class="col-md-3"><label class="form-label">Stok</label><input type="number" min="0" name="stock" class="form-control" value="<?= e((string)$p['stock']) ?>"></div>
        <div class="col-md-3"><label class="form-label">Barkod</label><input name="barcode" class="form-control" value="<?= e((string)$p['barcode']) ?>"></div>
      </div>
      <div class="mt-3"><label class="form-label">Kategori</label>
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
    <div class="form-card">
      <label class="form-label">Ürün Görseli</label>
      <?php if (!empty($p['image'])): ?>
        <img src="<?= e(url(UPLOAD_URL.'/'.$p['image'])) ?>" class="img-fluid rounded mb-3 border" alt="">
      <?php endif; ?>
      <input type="file" name="image" accept="image/*" class="form-control">
      <small class="text-muted d-block mt-2">JPG/PNG/WEBP, max 5MB</small>
      <hr class="my-3">
      <div class="d-grid gap-2">
        <button class="btn btn-primary"><i class="bi bi-save"></i> Kaydet</button>
        <a href="<?= url('admin/products.php') ?>" class="btn btn-outline-secondary">İptal</a>
      </div>
    </div>
  </div>
</form>
<?php include __DIR__ . '/_footer.php'; ?>
