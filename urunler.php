<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Ürünler';

$q          = trim($_GET['q'] ?? '');
$categoryId = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$page       = max(1, (int)($_GET['page'] ?? 1));
$perPage    = 12;

$where  = [];
$params = [];
if ($q !== '') {
    $where[] = '(p.name LIKE ? OR p.barcode LIKE ? OR p.description LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like);
}
if ($categoryId > 0) {
    $where[] = 'p.category_id = ?';
    $params[] = $categoryId;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();

$pg = paginate($total, $perPage, $page);

$sql = "SELECT p.*, c.name AS category_name FROM products p
        LEFT JOIN categories c ON p.category_id=c.id
        $whereSql ORDER BY p.created_at DESC LIMIT $perPage OFFSET {$pg['offset']}";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h1 class="m-0">Ürünler</h1>
  <form class="d-flex gap-2" method="get">
    <select name="cat" class="form-select form-select-sm" style="min-width:180px">
      <option value="0">Tüm Kategoriler</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= $categoryId===(int)$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <input class="form-control form-control-sm" name="q" value="<?= e($q) ?>" placeholder="Ara: ad, barkod...">
    <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
  </form>
</div>

<?php if (!$products): ?>
  <div class="alert alert-info">Ürün bulunamadı.</div>
<?php else: ?>
  <div class="row g-3">
    <?php foreach ($products as $p): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card product-card h-100">
          <?php $img = $p['image'] ? url(UPLOAD_URL . '/' . $p['image']) : 'https://placehold.co/400x300?text=Urun'; ?>
          <img src="<?= e($img) ?>" class="product-img card-img-top" alt="<?= e($p['name']) ?>">
          <div class="card-body">
            <?php if ($p['category_name']): ?><small class="text-muted"><?= e($p['category_name']) ?></small><?php endif; ?>
            <h6 class="card-title mt-1"><?= e($p['name']) ?></h6>
            <div class="d-flex justify-content-between align-items-center">
              <span class="fw-bold text-primary"><?= format_price((float)$p['price']) ?></span>
            </div>
            <?php if ($p['barcode']): ?>
              <small class="text-muted d-block mt-1"><i class="bi bi-upc"></i> <?= e($p['barcode']) ?></small>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if ($pg['totalPages'] > 1): ?>
    <nav class="mt-4">
      <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $pg['totalPages']; $i++):
          $qs = http_build_query(['q'=>$q,'cat'=>$categoryId,'page'=>$i]); ?>
          <li class="page-item <?= $i===$pg['page']?'active':'' ?>">
            <a class="page-link" href="?<?= e($qs) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
