<?php
require_once __DIR__ . '/../config/config.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;
$pageTitle = $isEdit ? 'Gider Düzenle' : 'Yeni Gider';
$errors = [];
$e = ['title'=>'','description'=>'','amount'=>'0','category'=>'Genel','expense_date'=>date('Y-m-d')];

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM expenses WHERE id=?');
    $stmt->execute([$id]);
    $e = $stmt->fetch();
    if (!$e) { flash_set('danger','Gider bulunamadı.'); redirect('admin/expenses.php'); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $e['title']       = trim($_POST['title'] ?? '');
    $e['description'] = trim($_POST['description'] ?? '');
    $e['amount']      = str_replace(',', '.', trim($_POST['amount'] ?? '0'));
    $e['category']    = trim($_POST['category'] ?? '');
    $e['expense_date']= trim($_POST['expense_date'] ?? date('Y-m-d'));

    if ($e['title'] === '') $errors[] = 'Başlık zorunlu.';
    if (!is_numeric($e['amount']) || (float)$e['amount'] <= 0) $errors[] = 'Geçerli bir tutar girin.';

    if (!$errors) {
        if ($isEdit) {
            $pdo->prepare('UPDATE expenses SET title=?,description=?,amount=?,category=?,expense_date=? WHERE id=?')
                ->execute([$e['title'],$e['description'],$e['amount'],$e['category'],$e['expense_date'],$id]);
            flash_set('success','Gider güncellendi.');
        } else {
            $pdo->prepare('INSERT INTO expenses (title,description,amount,category,expense_date) VALUES (?,?,?,?,?)')
                ->execute([$e['title'],$e['description'],$e['amount'],$e['category'],$e['expense_date']]);
            flash_set('success','Gider eklendi.');
        }
        redirect('admin/expenses.php');
    }
}

include __DIR__ . '/_header.php';
?>
<div class="admin-page-header">
  <div>
    <h2 class="h3 fw-bold m-0"><?= $isEdit ? 'Gideri Düzenle' : 'Yeni Gider' ?></h2>
    <p class="text-muted small mb-0">İşletme gideri bilgilerini girin</p>
  </div>
  <a href="<?= url('admin/expenses.php') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Listeye Dön</a>
</div>

<?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" class="row g-4">
  <?= csrf_field() ?>
  <div class="col-lg-8">
    <div class="form-card">
      <div class="mb-3"><label class="form-label">Başlık</label><input name="title" class="form-control" value="<?= e($e['title']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Açıklama</label><textarea name="description" rows="3" class="form-control"><?= e($e['description']) ?></textarea></div>
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Tutar (₺)</label><input name="amount" class="form-control" value="<?= e((string)$e['amount']) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Kategori</label>
          <input name="category" class="form-control" value="<?= e($e['category']) ?>" list="expCats">
          <datalist id="expCats"><option>Kira</option><option>Fatura</option><option>Personel</option><option>Malzeme</option><option>Vergi</option><option>Pazarlama</option><option>Genel</option></datalist>
        </div>
        <div class="col-md-4"><label class="form-label">Tarih</label><input type="date" name="expense_date" class="form-control" value="<?= e($e['expense_date']) ?>" required></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="form-card">
      <p class="text-muted small mb-3">Kaydettiğinizde gider raporu ve net kâr hesabı otomatik güncellenir.</p>
      <div class="d-grid gap-2">
        <button class="btn btn-primary"><i class="bi bi-save"></i> Kaydet</button>
        <a href="<?= url('admin/expenses.php') ?>" class="btn btn-outline-secondary">İptal</a>
      </div>
    </div>
  </div>
</form>
<?php include __DIR__ . '/_footer.php'; ?>
