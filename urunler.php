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
<section class="page-header">
  <div class="row align-items-center g-3">
    <div class="col-md-8">
      <span class="section-eyebrow mb-2"><i class="bi bi-box-seam"></i> Donanım &amp; Aksesuar</span>
      <h1 class="h2 fw-bold m-0">Ürün Kataloğu</h1>
      <p class="text-muted mb-0 mt-1">Kurumsal ve bireysel bilişim ürünleri. Tüm ürünler garantilidir ve teknik destek dahildir.</p>
    </div>
    <div class="col-md-4 text-md-end">
      <?php if (is_admin()): ?><a href="<?= url('admin/pos.php') ?>" class="btn btn-success"><i class="bi bi-upc-scan me-1"></i> POS / Barkod ile Satış</a><?php endif; ?>
    </div>
  </div>
</section>

<div class="card p-3 mb-4">
  <form class="row g-2 align-items-center" method="get">
    <div class="col-md-4">
      <select name="cat" class="form-select">
        <option value="0">Tüm Kategoriler</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $categoryId===(int)$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6">
      <div class="input-group">
        <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search text-muted"></i></span>
        <input class="form-control border-start-0" name="q" value="<?= e($q) ?>" placeholder="Ara: ürün adı, barkod, açıklama...">
      </div>
    </div>
    <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Ara</button></div>
  </form>
</div>

<?php if (!$products): ?>
  <div class="alert alert-info d-flex align-items-center gap-2"><i class="bi bi-info-circle"></i> Ürün bulunamadı.</div>
<?php else: ?>
  <div class="row g-3">
    <?php foreach ($products as $p): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card product-card h-100">
          <?php $img = $p['image'] ? url(UPLOAD_URL . '/' . $p['image']) : 'https://placehold.co/400x300?text=Urun'; ?>
          <div class="product-img-wrap">
            <img src="<?= e($img) ?>" class="product-img card-img-top" alt="<?= e($p['name']) ?>">
          </div>
          <div class="card-body d-flex flex-column">
            <?php if ($p['category_name']): ?><span class="badge badge-soft-neutral align-self-start mb-2"><?= e($p['category_name']) ?></span><?php endif; ?>
            <h6 class="card-title mt-1 mb-2"><?= e($p['name']) ?></h6>
            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
              <span class="fw-bold text-primary"><?= format_price((float)$p['price']) ?></span>
              <span class="badge rounded-pill <?= $p['stock']>0?'badge-soft-success':'badge-soft-danger' ?>">
                <?= $p['stock']>0 ? 'Stok: '.(int)$p['stock'] : 'Tükendi' ?>
              </span>
            </div>
            <?php if ($p['barcode']): ?>
              <small class="text-muted d-block mt-2"><i class="bi bi-upc me-1"></i><?= e($p['barcode']) ?></small>
            <?php endif; ?>
            <button type="button" class="btn btn-sm btn-primary mt-3 add-cart-btn" data-id="<?= (int)$p['id'] ?>" <?= $p['stock']<=0?'disabled':'' ?>>
              <i class="bi bi-cart-plus me-1"></i> Sepete Ekle
            </button>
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

<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:1080">
  <div id="urunToast" class="toast align-items-center text-bg-success border-0" role="alert">
    <div class="d-flex"><div class="toast-body" id="urunToastMsg"></div>
    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>
  </div>
</div>

<script>
(() => {
  const CSRF = <?= json_encode(csrf_token()) ?>;
  const API  = <?= json_encode(url('api/cart.php')) ?>;
  const toastEl = document.getElementById('urunToast');
  const toastMsg = document.getElementById('urunToastMsg');
  const toast = new bootstrap.Toast(toastEl, { delay: 2000 });
  const badge = document.getElementById('navCartBadge');

  document.querySelectorAll('.add-cart-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
      const fd = new FormData();
      fd.append('action','add');
      fd.append('csrf_token', CSRF);
      fd.append('product_id', btn.dataset.id);
      const r = await fetch(API,{method:'POST',body:fd,credentials:'same-origin'}).then(r=>r.json());
      toastEl.classList.remove('text-bg-success','text-bg-danger');
      toastEl.classList.add(r.ok?'text-bg-success':'text-bg-danger');
      toastMsg.textContent = r.ok ? r.message : (r.error || 'Hata');
      toast.show();
      if (r.ok && badge) { badge.textContent = r.cart.count; badge.classList.remove('d-none'); }
    });
  });
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
