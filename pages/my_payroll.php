<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';
$user = current_user();
$stmt = $pdo->prepare('SELECT pe.* FROM payroll_entries pe JOIN employees e ON e.emp_id=pe.emp_id WHERE e.user_id=? ORDER BY payroll_period DESC');
$stmt->execute([$user['user_id']]);
$rows = $stmt->fetchAll();

ob_start();
?>
<div class="card">
  <h3>My Payroll</h3>
  <div style="overflow:auto;">
    <table class="table">
      <thead><tr><th>Period</th><th>Base</th><th>OT</th><th>Deductions</th><th>Net</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['payroll_period']) ?></td>
          <td>₱<?= number_format($r['base_salary'],2) ?></td>
          <td>₱<?= number_format($r['overtime'],2) ?></td>
          <td>₱<?= number_format($r['absences']+$r['sss']+$r['tax']+$r['other_deductions'],2) ?></td>
          <td><strong>₱<?= number_format($r['net_salary'],2) ?></strong></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../includes/layout.php'; ?>
