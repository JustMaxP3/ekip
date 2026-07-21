<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
$pageTitle = 'Gelir & Gider Raporu';

function sales_sum(PDO $pdo, string $where): float {
    return (float)$pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM sales $where")->fetchColumn();
}
function rev_sum(PDO $pdo, string $where): float {
    return (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM revenues $where")->fetchColumn();
}
function exp_sum(PDO $pdo, string $where): float {
    return (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM expenses $where")->fetchColumn();
}

// Satış cirosu
$salesToday = sales_sum($pdo, "WHERE DATE(created_at)=CURDATE()");
$salesWeek  = sales_sum($pdo, "WHERE YEARWEEK(created_at,1)=YEARWEEK(CURDATE(),1)");
$salesMonth = sales_sum($pdo, "WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())");
$salesYear  = sales_sum($pdo, "WHERE YEAR(created_at)=YEAR(CURDATE())");
$salesAll   = sales_sum($pdo, "");

// Manuel gelirler
$manToday = rev_sum($pdo, "WHERE revenue_date=CURDATE()");
$manWeek  = rev_sum($pdo, "WHERE YEARWEEK(revenue_date,1)=YEARWEEK(CURDATE(),1)");
$manMonth = rev_sum($pdo, "WHERE MONTH(revenue_date)=MONTH(CURDATE()) AND YEAR(revenue_date)=YEAR(CURDATE())");
$manYear  = rev_sum($pdo, "WHERE YEAR(revenue_date)=YEAR(CURDATE())");
$manAll   = rev_sum($pdo, "");

// Toplam ciro = satış + manuel
$revToday = $salesToday + $manToday;
$revWeek  = $salesWeek  + $manWeek;
$revMonth = $salesMonth + $manMonth;
$revYear  = $salesYear  + $manYear;
$revAll   = $salesAll   + $manAll;

// Giderler
$exToday = exp_sum($pdo, "WHERE expense_date=CURDATE()");
$exMonth = exp_sum($pdo, "WHERE MONTH(expense_date)=MONTH(CURDATE()) AND YEAR(expense_date)=YEAR(CURDATE())");
$exYear  = exp_sum($pdo, "WHERE YEAR(expense_date)=YEAR(CURDATE())");
$exAll   = exp_sum($pdo, "");

$costAll     = (float)$pdo->query("SELECT COALESCE(SUM(total_cost),0) FROM sales")->fetchColumn();
$grossProfit = $revAll - $costAll;
$netProfit   = $grossProfit - $exAll;

// Son 12 ay birleşik ciro
$monthly = $pdo->query("
  SELECT ym, SUM(rev) rev, SUM(cost) cost FROM (
    SELECT DATE_FORMAT(created_at,'%Y-%m') ym, SUM(total_amount) rev, SUM(total_cost) cost
      FROM sales WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
      GROUP BY ym
    UNION ALL
    SELECT DATE_FORMAT(revenue_date,'%Y-%m') ym, SUM(amount) rev, 0 cost
      FROM revenues WHERE revenue_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
      GROUP BY ym
  ) t
  GROUP BY ym ORDER BY ym
")->fetchAll();

include __DIR__ . '/_header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="m-0">Gelir & Gider Raporu</h2>
  <div class="d-flex gap-2">
    <a href="<?= url('admin/revenues.php') ?>" class="btn btn-success"><i class="bi bi-plus-circle"></i> Manuel Gelir Ekle</a>
    <a href="<?= url('admin/expenses.php') ?>" class="btn btn-warning"><i class="bi bi-cash-stack"></i> Giderler</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card stat-card stat-primary"><div class="card-body"><small class="text-muted">Günlük Ciro</small><div class="fs-4 fw-bold"><?= format_price($revToday) ?></div><small class="text-muted">Satış: <?= format_price($salesToday) ?> · Hizmet: <?= format_price($manToday) ?></small></div></div></div>
  <div class="col-md-3"><div class="card stat-card stat-primary"><div class="card-body"><small class="text-muted">Haftalık Ciro</small><div class="fs-4 fw-bold"><?= format_price($revWeek) ?></div><small class="text-muted">Satış: <?= format_price($salesWeek) ?> · Hizmet: <?= format_price($manWeek) ?></small></div></div></div>
  <div class="col-md-3"><div class="card stat-card stat-primary"><div class="card-body"><small class="text-muted">Aylık Ciro</small><div class="fs-4 fw-bold"><?= format_price($revMonth) ?></div><small class="text-muted">Satış: <?= format_price($salesMonth) ?> · Hizmet: <?= format_price($manMonth) ?></small></div></div></div>
  <div class="col-md-3"><div class="card stat-card stat-primary"><div class="card-body"><small class="text-muted">Yıllık Ciro</small><div class="fs-4 fw-bold"><?= format_price($revYear) ?></div><small class="text-muted">Satış: <?= format_price($salesYear) ?> · Hizmet: <?= format_price($manYear) ?></small></div></div></div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card stat-card stat-warning"><div class="card-body"><small class="text-muted">Bugünkü Gider</small><div class="fs-5 fw-bold"><?= format_price($exToday) ?></div></div></div></div>
  <div class="col-md-3"><div class="card stat-card stat-warning"><div class="card-body"><small class="text-muted">Aylık Gider</small><div class="fs-5 fw-bold"><?= format_price($exMonth) ?></div></div></div></div>
  <div class="col-md-3"><div class="card stat-card stat-warning"><div class="card-body"><small class="text-muted">Yıllık Gider</small><div class="fs-5 fw-bold"><?= format_price($exYear) ?></div></div></div></div>
  <div class="col-md-3"><div class="card stat-card stat-warning"><div class="card-body"><small class="text-muted">Toplam Gider</small><div class="fs-5 fw-bold"><?= format_price($exAll) ?></div></div></div></div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card stat-card"><div class="card-body"><small class="text-muted">Toplam Ciro (Satış + Hizmet)</small><div class="fs-4 fw-bold text-primary"><?= format_price($revAll) ?></div></div></div></div>
  <div class="col-md-4"><div class="card stat-card"><div class="card-body"><small class="text-muted">Brüt Kâr (Ciro − Maliyet)</small><div class="fs-4 fw-bold"><?= format_price($grossProfit) ?></div></div></div></div>
  <div class="col-md-4"><div class="card stat-card stat-success"><div class="card-body"><small class="text-muted">Net Kâr (Brüt − Gider)</small><div class="fs-4 fw-bold <?= $netProfit<0?'text-danger':'text-success' ?>"><?= format_price($netProfit) ?></div></div></div></div>
</div>

<div class="card"><div class="card-body">
  <h5>Son 12 Ay Ciro & Maliyet</h5>
  <div class="table-responsive"><table class="table table-sm align-middle">
    <thead><tr><th>Ay</th><th class="text-end">Toplam Ciro</th><th class="text-end">Maliyet</th><th class="text-end">Brüt Kâr</th></tr></thead>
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
