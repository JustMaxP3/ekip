<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
$pageTitle = 'Ürünler';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    if (($_POST['action'] ?? '') === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        // resmi de sil
        $img = $pdo->prepare('SELECT image FROM products WHERE id=?');
        $img->execute([$id]);
        $imgName = $img->fetchColumn();
        if ($imgName && file_exists(UPLOAD_DIR . '/' . $imgName)) {
            @unlink(UPLOAD_DIR . '/' . $imgName);
        }
        $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
        flash_set('success','Ürün silindi.');
    }
    redirect('admin/products.php');
}

$q = trim($_GET['q'] ?? '');
$cat = (int)($_GET['cat'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;

$where = []; $params = [];
if ($q !== '') { $where[]='(p.name LIKE ? OR p.barcode LIKE ?)'; $like="%$q%"; array_push($params,$like,$like); }
if ($cat > 0) { $where[]='p.category_id=?'; $params[]=$cat; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$c = $pdo->prepare("SELECT COUNT(*) FROM products p $whereSql");
$c->execute($params);
$total = (int)$c->fetchColumn();
$pg = paginate($total, $perPage, $page);

$sql = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id
        $whereSql ORDER BY p.id DESC LIMIT $perPage OFFSET {$pg['offset']}";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

include __DIR__ . '/_header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h2 class="m-0">Ürünler</h2>
  <div class="d-flex gap-2">
    <form class="d-flex gap-2" method="get">
      <select name="cat" class="form-select form-select-sm">
        <option value="0">Tüm Kategoriler</option>
        <?php foreach ($categories as $ct): ?>
          <option value="<?= (int)$ct['id'] ?>" <?= $cat===(int)$ct['id']?'selected':'' ?>><?= e($ct['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <input class="form-control form-control-sm" name="q" value="<?= e($q) ?>" placeholder="Ara...">
      <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
    </form>
    <a href="<?= url('admin/product_form.php') ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus"></i> Yeni Ürün</a>
  </div>
</div>

<div class="card"><div class="table-responsive"><table class="table table-hover align-middle m-0">
  <thead><tr><th>#</th><th>Görsel</th><th>Ad</th><th>Kategori</th><th>Fiyat</th><th>Stok</th><th>Barkod</th><th class="text-end">İşlem</th></tr></thead>
  <tbody>
  <?php foreach ($products as $p): ?>
    <tr>
      <td><?= (int)$p['id'] ?></td>
      <td><?php $img = $p['image'] ? url(UPLOAD_URL.'/'.$p['image']) : 'https://placehold.co/60x60?text=?'; ?>
        <img src="<?= e($img) ?>" style="width:48px;height:48px;object-fit:cover;border-radius:6px"></td>
      <td><?= e($p['name']) ?></td>
      <td><?= e($p['category_name'] ?? '-') ?></td>
      <td><?= format_price((float)$p['price']) ?></td>
      <td><?= (int)$p['stock'] ?></td>
      <td><small><?= e($p['barcode']) ?></small></td>
      <td class="text-end table-actions">
        <a href="<?= url('admin/product_form.php?id='.(int)$p['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
        <form method="post" class="d-inline" data-confirm="Bu ürünü silmek istediğinize emin misiniz?">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div>

<?php if ($pg['totalPages'] > 1): ?>
<nav class="mt-3"><ul class="pagination pagination-sm">
  <?php for ($i=1; $i<=$pg['totalPages']; $i++):
    $qs = http_build_query(['q'=>$q,'cat'=>$cat,'page'=>$i]); ?>
    <li class="page-item <?= $i===$pg['page']?'active':'' ?>"><a class="page-link" href="?<?= e($qs) ?>"><?= $i ?></a></li>
  <?php endfor; ?>
</ul></nav>
<?php endif; ?>

<?php include __DIR__ . '/_footer.php'; ?>
