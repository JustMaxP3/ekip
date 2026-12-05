<?php
require_once __DIR__ . '/../config/config.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$isEdit = $id > 0;
$pageTitle = $isEdit ? 'Gelir Düzenle' : 'Yeni Gelir';
$errors = [];
$r = ['title'=>'','description'=>'','amount'=>'0','category'=>'Hizmet Geliri','revenue_date'=>date('Y-m-d')];

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM revenues WHERE id=?');
    $stmt->execute([$id]);
    $r = $stmt->fetch();
    if (!$r) { flash_set('danger','Gelir bulunamadı.'); redirect('admin/revenues.php'); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $r['title']        = trim($_POST['title'] ?? '');
    $r['description']  = trim($_POST['description'] ?? '');
    $r['amount']       = str_replace(',', '.', trim($_POST['amount'] ?? '0'));
    $r['category']     = trim($_POST['category'] ?? '');
    $r['revenue_date'] = trim($_POST['revenue_date'] ?? date('Y-m-d'));

    if ($r['title'] === '') $errors[] = 'Başlık zorunlu.';
    if (!is_numeric($r['amount']) || (float)$r['amount'] <= 0) $errors[] = 'Geçerli bir tutar girin.';

    if (!$errors) {
        $uid = current_user()['id'] ?? null;
        if ($isEdit) {
            $pdo->prepare('UPDATE revenues SET title=?,description=?,amount=?,category=?,revenue_date=? WHERE id=?')
                ->execute([$r['title'],$r['description'],$r['amount'],$r['category'],$r['revenue_date'],$id]);
            flash_set('success','Gelir güncellendi.');
        } else {
            $pdo->prepare('INSERT INTO revenues (title,description,amount,category,revenue_date,user_id) VALUES (?,?,?,?,?,?)')
                ->execute([$r['title'],$r['description'],$r['amount'],$r['category'],$r['revenue_date'],$uid]);
            flash_set('success','Gelir eklendi.');
        }
        redirect('admin/revenues.php');
    }
}

include __DIR__ . '/_header.php';
?>
<div class="admin-page-header">
  <div>
    <h2 class="h3 fw-bold m-0"><?= $isEdit ? 'Geliri Düzenle' : 'Yeni Gelir' ?></h2>
    <p class="text-muted small mb-0">Hizmet veya satış dışı gelir bilgilerini girin</p>
  </div>
  <a href="<?= url('admin/revenues.php') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Listeye Dön</a>
</div>

<?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" class="row g-4">
  <?= csrf_field() ?>
  <div class="col-lg-8">
    <div class="form-card">
      <div class="mb-3"><label class="form-label">Başlık</label><input name="title" class="form-control" value="<?= e($r['title']) ?>" required placeholder="Örn: Bilgisayar tamiri - Ahmet Y."></div>
      <div class="mb-3"><label class="form-label">Açıklama</label><textarea name="description" rows="3" class="form-control"><?= e($r['description']) ?></textarea></div>
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Tutar (₺)</label><input name="amount" class="form-control" value="<?= e((string)$r['amount']) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Kategori</label>
          <input name="category" class="form-control" value="<?= e($r['category']) ?>" list="revCats">
          <datalist id="revCats">
            <option>Hizmet Geliri</option><option>Tamir</option><option>Kurulum</option>
            <option>Danışmanlık</option><option>Bakım Sözleşmesi</option><option>Diğer</option>
          </datalist>
        </div>
        <div class="col-md-4"><label class="form-label">Tarih</label><input type="date" name="revenue_date" class="form-control" value="<?= e($r['revenue_date']) ?>" required></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="form-card">
      <p class="text-muted small mb-3">Kaydettiğinizde gelir raporu ve toplam ciro otomatik güncellenir.</p>
      <div class="d-grid gap-2">
        <button class="btn btn-primary"><i class="bi bi-save"></i> Kaydet</button>
        <a href="<?= url('admin/revenues.php') ?>" class="btn btn-outline-secondary">İptal</a>
      </div>
    </div>
  </div>
</form>
<?php include __DIR__ . '/_footer.php'; ?>
