<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/db.php';

$month = $_GET['month'] ?? date('Y-m');
$emp = (int)($_GET['emp'] ?? 0);

$employees = $pdo->query('SELECT emp_id, emp_code FROM employees ORDER BY emp_code')->fetchAll();

$conditions = [];$params=[];
if ($emp) { $conditions[] = 'pe.emp_id=?'; $params[]=$emp; }
if ($month) { $conditions[] = "DATE_FORMAT(payroll_period,'%Y-%m')=?"; $params[]=$month; }
$where = $conditions ? ('WHERE '.implode(' AND ',$conditions)) : '';

$sql = "SELECT pe.*, u.full_name, e.emp_code FROM payroll_entries pe JOIN employees e ON e.emp_id=pe.emp_id JOIN users u ON u.user_id=e.user_id $where ORDER BY payroll_period ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

if (isset($_GET['export']) && $_GET['export']==='csv') {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="payroll_report_'.$month.'.csv"');
  $out = fopen('php://output','w');
  fputcsv($out, ['Period','Emp Code','Name','Base','OT','Abs','SSS','Tax','Other','Net']);
  foreach ($rows as $r) {
    fputcsv($out, [$r['payroll_period'],$r['emp_code'],$r['full_name'],$r['base_salary'],$r['overtime'],$r['absences'],$r['sss'],$r['tax'],$r['other_deductions'],$r['net_salary']]);
  }
  fclose($out);
  exit;
}

ob_start();
?>
<div class="card">
  <h3>Reports</h3>
  <form method="get" class="form-grid" style="margin:12px 0;">
    <select class="input" name="emp">
      <option value="">All Employees</option>
      <?php foreach ($employees as $e): ?>
        <option value="<?= (int)$e['emp_id'] ?>" <?= $emp==$e['emp_id']?'selected':'' ?>><?= htmlspecialchars($e['emp_code']) ?></option>
      <?php endforeach; ?>
    </select>
    <input class="input" type="month" name="month" value="<?= htmlspecialchars($month) ?>" />
    <div style="grid-column:1/-1;display:flex;gap:10px;">
      <button class="btn-primary" type="submit">Filter</button>
      <a class="btn" href="?month=<?= urlencode($month) ?>&emp=<?= (int)$emp ?>&export=csv">Export CSV</a>
    </div>
  </form>

  <div style="overflow:auto;">
    <table class="table">
      <thead>
        <tr><th>Period</th><th>Emp Code</th><th>Name</th><th>Base</th><th>OT</th><th>Abs</th><th>SSS</th><th>Tax</th><th>Other</th><th>Net</th></tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['payroll_period']) ?></td>
          <td><?= htmlspecialchars($r['emp_code']) ?></td>
          <td><?= htmlspecialchars($r['full_name']) ?></td>
          <td>₱<?= number_format($r['base_salary'],2) ?></td>
          <td>₱<?= number_format($r['overtime'],2) ?></td>
          <td>₱<?= number_format($r['absences'],2) ?></td>
          <td>₱<?= number_format($r['sss'],2) ?></td>
          <td>₱<?= number_format($r['tax'],2) ?></td>
          <td>₱<?= number_format($r['other_deductions'],2) ?></td>
          <td><strong>₱<?= number_format($r['net_salary'],2) ?></strong></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../includes/layout.php'; ?>
