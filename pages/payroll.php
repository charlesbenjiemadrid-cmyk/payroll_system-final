<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/db.php';

$action = $_GET['action'] ?? 'list';
$filter_emp = (int)($_GET['emp'] ?? 0);
$filter_month = $_GET['month'] ?? '';

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $emp_id = (int)$_POST['emp_id'];
  $period = $_POST['payroll_period'];
  $base = (float)$_POST['base_salary'];
  $abs = (float)$_POST['absences'];
  $ot = (float)$_POST['overtime'];
  $sss = (float)$_POST['sss'];
  $tax = (float)$_POST['tax'];
  $other = (float)$_POST['other_deductions'];
  $stmt = $pdo->prepare('INSERT INTO payroll_entries(emp_id,payroll_period,base_salary,absences,overtime,sss,tax,other_deductions) VALUES(?,?,?,?,?,?,?,?)');
  $stmt->execute([$emp_id,$period,$base,$abs,$ot,$sss,$tax,$other]);
  header('Location: /pages/payroll.php?created=1');
  exit;
}

if ($action === 'delete' && isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $pdo->prepare('DELETE FROM payroll_entries WHERE payroll_id=?')->execute([$id]);
  header('Location: /pages/payroll.php?deleted=1');
  exit;
}

if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)$_POST['payroll_id'];
  $period = $_POST['payroll_period'];
  $base = (float)$_POST['base_salary'];
  $abs = (float)$_POST['absences'];
  $ot = (float)$_POST['overtime'];
  $sss = (float)$_POST['sss'];
  $tax = (float)$_POST['tax'];
  $other = (float)$_POST['other_deductions'];
  $stmt = $pdo->prepare('UPDATE payroll_entries SET payroll_period=?, base_salary=?, absences=?, overtime=?, sss=?, tax=?, other_deductions=? WHERE payroll_id=?');
  $stmt->execute([$period,$base,$abs,$ot,$sss,$tax,$other,$id]);
  header('Location: /pages/payroll.php?updated=1');
  exit;
}

$employees = $pdo->query('SELECT emp_id, emp_code FROM employees ORDER BY emp_code')->fetchAll();

$conditions = [];$params=[];
if ($filter_emp) { $conditions[] = 'pe.emp_id=?'; $params[]=$filter_emp; }
if ($filter_month) { $conditions[] = "DATE_FORMAT(payroll_period,'%Y-%m')=?"; $params[]=$filter_month; }
$where = $conditions ? ('WHERE '.implode(' AND ',$conditions)) : '';

$sql = "SELECT pe.*, u.full_name, e.emp_code FROM payroll_entries pe JOIN employees e ON e.emp_id=pe.emp_id JOIN users u ON u.user_id=e.user_id $where ORDER BY payroll_period DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

ob_start();
?>
<div class="card">
  <h3>Payroll Entries</h3>
  <form method="get" class="form-grid" style="margin:12px 0;">
    <input type="hidden" name="action" value="list" />
    <select class="input" name="emp">
      <option value="">All Employees</option>
      <?php foreach ($employees as $e): ?>
        <option value="<?= (int)$e['emp_id'] ?>" <?= $filter_emp==$e['emp_id']?'selected':'' ?>><?= htmlspecialchars($e['emp_code']) ?></option>
      <?php endforeach; ?>
    </select>
    <input class="input" type="month" name="month" value="<?= htmlspecialchars($filter_month) ?>" />
    <div style="grid-column:1/-1"><button class="btn-primary" type="submit">Filter</button></div>
  </form>

  <form method="post" action="?action=create" class="form-grid" style="margin:12px 0;">
    <select class="input" name="emp_id" required>
      <option value="">Select Employee</option>
      <?php foreach ($employees as $e): ?>
        <option value="<?= (int)$e['emp_id'] ?>"><?= htmlspecialchars($e['emp_code']) ?></option>
      <?php endforeach; ?>
    </select>
    <input class="input" type="date" name="payroll_period" required />
    <input class="input" type="number" step="0.01" name="base_salary" placeholder="Base" required />
    <input class="input" type="number" step="0.01" name="absences" placeholder="Absences" value="0" />
    <input class="input" type="number" step="0.01" name="overtime" placeholder="Overtime" value="0" />
    <input class="input" type="number" step="0.01" name="sss" placeholder="SSS" value="0" />
    <input class="input" type="number" step="0.01" name="tax" placeholder="Tax" value="0" />
    <input class="input" type="number" step="0.01" name="other_deductions" placeholder="Other Deductions" value="0" />
    <div style="grid-column:1/-1"><button class="btn-primary" type="submit">Add Payroll</button></div>
  </form>

  <div style="overflow:auto;">
    <table class="table">
      <thead>
        <tr><th>Period</th><th>Emp Code</th><th>Name</th><th>Base</th><th>OT</th><th>Abs</th><th>SSS</th><th>Tax</th><th>Other</th><th>Net</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
          <form method="post" action="?action=update">
          <td><input class="input" type="date" name="payroll_period" value="<?= htmlspecialchars($r['payroll_period']) ?>" /></td>
          <td><?= htmlspecialchars($r['emp_code']) ?></td>
          <td><?= htmlspecialchars($r['full_name']) ?></td>
          <td><input class="input" type="number" step="0.01" name="base_salary" value="<?= htmlspecialchars($r['base_salary']) ?>" /></td>
          <td><input class="input" type="number" step="0.01" name="overtime" value="<?= htmlspecialchars($r['overtime']) ?>" /></td>
          <td><input class="input" type="number" step="0.01" name="absences" value="<?= htmlspecialchars($r['absences']) ?>" /></td>
          <td><input class="input" type="number" step="0.01" name="sss" value="<?= htmlspecialchars($r['sss']) ?>" /></td>
          <td><input class="input" type="number" step="0.01" name="tax" value="<?= htmlspecialchars($r['tax']) ?>" /></td>
          <td><input class="input" type="number" step="0.01" name="other_deductions" value="<?= htmlspecialchars($r['other_deductions']) ?>" /></td>
          <td><strong>₱<?= number_format($r['net_salary'],2) ?></strong></td>
          <td>
            <input type="hidden" name="payroll_id" value="<?= (int)$r['payroll_id'] ?>" />
            <button class="btn-primary" type="submit">Save</button>
            <a class="btn" href="?action=delete&id=<?= (int)$r['payroll_id'] ?>" onclick="return confirm('Delete entry?')">Delete</a>
            <a class="btn" href="payslip.php?id=<?= (int)$r['payroll_id'] ?>" target="_blank">Payslip</a>
          </td>
          </form>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../includes/layout.php'; ?>
