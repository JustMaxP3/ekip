<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
$pageTitle = 'Kategoriler';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') { flash_set('warning','Kategori adı gerekli.'); }
        else {
            try {
                $pdo->prepare('INSERT INTO categories (name) VALUES (?)')->execute([$name]);
                flash_set('success','Kategori eklendi.');
            } catch (PDOException $e) { flash_set('danger','Bu kategori zaten mevcut.'); }
        }
    } elseif ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        if ($id > 0 && $name !== '') {
            $pdo->prepare('UPDATE categories SET name=? WHERE id=?')->execute([$name,$id]);
            flash_set('success','Kategori güncellendi.');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM categories WHERE id=?')->execute([$id]);
        flash_set('success','Kategori silindi.');
    }
    redirect('admin/categories.php');
}

$cats = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id=c.id) AS product_count FROM categories c ORDER BY c.name')->fetchAll();

include __DIR__ . '/_header.php';
?>
<h2 class="mb-4">Kategoriler</h2>
<div class="row g-4">
  <div class="col-lg-4">
    <div class="card card-body">
      <h5>Yeni Kategori</h5>
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <div class="mb-3"><input name="name" class="form-control" placeholder="Kategori adı" required></div>
        <button class="btn btn-primary w-100"><i class="bi bi-plus"></i> Ekle</button>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card"><div class="table-responsive"><table class="table table-hover align-middle m-0">
      <thead><tr><th>#</th><th>Ad</th><th>Ürün</th><th>Oluşturma</th><th class="text-end">İşlem</th></tr></thead>
      <tbody>
      <?php foreach ($cats as $c): ?>
        <tr>
          <td><?= (int)$c['id'] ?></td>
          <td>
            <form method="post" class="d-flex gap-2">
              <?= csrf_field() ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <input name="name" class="form-control form-control-sm" value="<?= e($c['name']) ?>">
              <button class="btn btn-sm btn-outline-primary"><i class="bi bi-check"></i></button>
            </form>
          </td>
          <td><?= (int)$c['product_count'] ?></td>
          <td><small><?= e($c['created_at']) ?></small></td>
          <td class="text-end">
            <form method="post" class="d-inline" data-confirm="Bu kategoriyi silmek istediğinize emin misiniz?">
              <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div></div>
  </div>
</div>
<?php include __DIR__ . '/_footer.php'; ?>
