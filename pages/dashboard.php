<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';
$user = current_user();

// Stats for admin
$stats = [
  'employees' => 0,
  'payrolls' => 0,
  'net_this_month' => 0,
];
if ($user['role'] === 'admin') {
  $stats['employees'] = (int)$pdo->query('SELECT COUNT(*) FROM employees')->fetchColumn();
  $stats['payrolls'] = (int)$pdo->query('SELECT COUNT(*) FROM payroll_entries')->fetchColumn();
  $stats['net_this_month'] = (float)$pdo->query("SELECT IFNULL(SUM(net_salary),0) FROM payroll_entries WHERE DATE_FORMAT(payroll_period,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m')")->fetchColumn();
}

ob_start();
?>
<div class="grid">
  <div class="stat">
    <div class="stat-title">Welcome</div>
    <div class="stat-value"><?= htmlspecialchars($user['full_name']) ?> <span class="badge"><?= htmlspecialchars($user['role']) ?></span></div>
  </div>
  <?php if ($user['role'] === 'admin'): ?>
  <div class="stat">
    <div class="stat-title">Employees</div>
    <div class="stat-value"><?= $stats['employees'] ?></div>
  </div>
  <div class="stat">
    <div class="stat-title">Payroll Entries</div>
    <div class="stat-value"><?= $stats['payrolls'] ?></div>
  </div>
  <div class="stat">
    <div class="stat-title">Net Paid (This Month)</div>
    <div class="stat-value">₱<?= number_format($stats['net_this_month'],2) ?></div>
  </div>
  <?php else: ?>
  <div class="stat">
    <div class="stat-title">My Payroll (This Month)</div>
    <div class="stat-value">
      <?php
       $stmt = $pdo->prepare('SELECT SUM(net_salary) as total FROM payroll_entries pe JOIN employees e ON e.emp_id=pe.emp_id WHERE e.user_id=? AND DATE_FORMAT(payroll_period,\'%Y-%m\')=DATE_FORMAT(CURDATE(),\'%Y-%m\')');
       $stmt->execute([$user['user_id']]);
       $row = $stmt->fetch();
       echo '₱' . number_format($row['total'] ?? 0,2);
      ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<div class="section">
  <?php if ($user['role'] === 'admin'): ?>
  <div class="card">
    <h3>Quick Actions</h3>
    <div style="display:flex;gap:12px;margin-top:10px;flex-wrap:wrap;">
      <a class="btn btn-primary" href="employees.php">Manage Employees</a>
      <a class="btn btn-primary" href="payroll.php">Manage Payroll</a>
      <a class="btn btn-primary" href="reports.php">View Reports</a>
    </div>
  </div>
  <?php else: ?>
  <div class="card">
    <h3>Recent Payroll</h3>
    <div style="overflow:auto;">
      <table class="table">
        <thead><tr><th>Period</th><th>Base</th><th>Overtime</th><th>Deductions</th><th>Net</th></tr></thead>
        <tbody>
        <?php
        $stmt = $pdo->prepare('SELECT * FROM payroll_entries pe JOIN employees e ON e.emp_id=pe.emp_id WHERE e.user_id=? ORDER BY payroll_period DESC LIMIT 6');
        $stmt->execute([$user['user_id']]);
        foreach ($stmt as $row):
        ?>
          <tr>
            <td><?= htmlspecialchars($row['payroll_period']) ?></td>
            <td>₱<?= number_format($row['base_salary'],2) ?></td>
            <td>₱<?= number_format($row['overtime'],2) ?></td>
            <td>₱<?= number_format($row['absences']+$row['sss']+$row['tax']+$row['other_deductions'],2) ?></td>
            <td><strong>₱<?= number_format($row['net_salary'],2) ?></strong></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../includes/layout.php'; ?>
