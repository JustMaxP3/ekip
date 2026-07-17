<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
$pageTitle = 'Gelir & Gider Raporu';

function s(PDO $pdo, string $where): float {
    $s = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM sales $where");
    return (float)$s->fetchColumn();
}
function ex(PDO $pdo, string $where): float {
    $s = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM expenses $where");
    return (float)$s->fetchColumn();
}

$revToday = s($pdo, "WHERE DATE(created_at)=CURDATE()");
$revWeek  = s($pdo, "WHERE YEARWEEK(created_at,1)=YEARWEEK(CURDATE(),1)");
$revMonth = s($pdo, "WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())");
$revYear  = s($pdo, "WHERE YEAR(created_at)=YEAR(CURDATE())");
$revAll   = s($pdo, "");

$exToday = ex($pdo, "WHERE expense_date=CURDATE()");
$exMonth = ex($pdo, "WHERE MONTH(expense_date)=MONTH(CURDATE()) AND YEAR(expense_date)=YEAR(CURDATE())");
$exYear  = ex($pdo, "WHERE YEAR(expense_date)=YEAR(CURDATE())");
$exAll   = ex($pdo, "");

$costAll = (float)$pdo->query("SELECT COALESCE(SUM(total_cost),0) FROM sales")->fetchColumn();
$grossProfit = $revAll - $costAll;
$netProfit   = $grossProfit - $exAll;

// Son 12 ay
$monthly = $pdo->query("
  SELECT DATE_FORMAT(created_at,'%Y-%m') ym, SUM(total_amount) rev, SUM(total_cost) cost
  FROM sales WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
  GROUP BY ym ORDER BY ym
")->fetchAll();

include __DIR__ . '/_header.php';
?>
<h2 class="mb-3">Gelir & Gider Raporu</h2>

<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card stat-card stat-primary"><div class="card-body"><small class="text-muted">Günlük Ciro</small><div class="fs-4 fw-bold"><?= format_price($revToday) ?></div></div></div></div>
  <div class="col-md-3"><div class="card stat-card stat-primary"><div class="card-body"><small class="text-muted">Haftalık Ciro</small><div class="fs-4 fw-bold"><?= format_price($revWeek) ?></div></div></div></div>
  <div class="col-md-3"><div class="card stat-card stat-primary"><div class="card-body"><small class="text-muted">Aylık Ciro</small><div class="fs-4 fw-bold"><?= format_price($revMonth) ?></div></div></div></div>
  <div class="col-md-3"><div class="card stat-card stat-primary"><div class="card-body"><small class="text-muted">Yıllık Ciro</small><div class="fs-4 fw-bold"><?= format_price($revYear) ?></div></div></div></div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card stat-card stat-warning"><div class="card-body"><small class="text-muted">Bugünkü Gider</small><div class="fs-5 fw-bold"><?= format_price($exToday) ?></div></div></div></div>
  <div class="col-md-3"><div class="card stat-card stat-warning"><div class="card-body"><small class="text-muted">Aylık Gider</small><div class="fs-5 fw-bold"><?= format_price($exMonth) ?></div></div></div></div>
  <div class="col-md-3"><div class="card stat-card stat-warning"><div class="card-body"><small class="text-muted">Yıllık Gider</small><div class="fs-5 fw-bold"><?= format_price($exYear) ?></div></div></div></div>
  <div class="col-md-3"><div class="card stat-card stat-warning"><div class="card-body"><small class="text-muted">Toplam Gider</small><div class="fs-5 fw-bold"><?= format_price($exAll) ?></div></div></div></div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card stat-card"><div class="card-body"><small class="text-muted">Toplam Ciro</small><div class="fs-4 fw-bold text-primary"><?= format_price($revAll) ?></div></div></div></div>
  <div class="col-md-4"><div class="card stat-card"><div class="card-body"><small class="text-muted">Brüt Kâr (Ciro − Maliyet)</small><div class="fs-4 fw-bold"><?= format_price($grossProfit) ?></div></div></div></div>
  <div class="col-md-4"><div class="card stat-card stat-success"><div class="card-body"><small class="text-muted">Net Kâr (Brüt − Gider)</small><div class="fs-4 fw-bold <?= $netProfit<0?'text-danger':'text-success' ?>"><?= format_price($netProfit) ?></div></div></div></div>
</div>

<div class="card"><div class="card-body">
  <h5>Son 12 Ay Ciro & Maliyet</h5>
  <div class="table-responsive"><table class="table table-sm align-middle">
    <thead><tr><th>Ay</th><th class="text-end">Ciro</th><th class="text-end">Maliyet</th><th class="text-end">Brüt Kâr</th></tr></thead>
    <tbody>
    <?php foreach ($monthly as $m): $rev=(float)$m['rev']; $co=(float)$m['cost']; ?>
      <tr>
        <td><?= e($m['ym']) ?></td>
        <td class="text-end"><?= format_price($rev) ?></td>
        <td class="text-end text-muted"><?= format_price($co) ?></td>
        <td class="text-end fw-semibold text-success"><?= format_price($rev-$co) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$monthly): ?><tr><td colspan="4" class="text-center text-muted py-4">Veri yok.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div></div>
<?php include __DIR__ . '/_footer.php'; ?>
