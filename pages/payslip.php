<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';
$user = current_user();
$id = (int)($_GET['id'] ?? 0);

$sql = 'SELECT pe.*, u.full_name, u.email, e.emp_code FROM payroll_entries pe JOIN employees e ON e.emp_id=pe.emp_id JOIN users u ON u.user_id=e.user_id WHERE payroll_id=?';
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) { http_response_code(404); echo 'Not found'; exit; }
if ($user['role'] !== 'admin') {
  // employees can only view own payslip
  $stmt2 = $pdo->prepare('SELECT user_id FROM employees WHERE emp_id=?');
  $stmt2->execute([$row['emp_id']]);
  $owner = $stmt2->fetchColumn();
  if ((int)$owner !== (int)$user['user_id']) { http_response_code(403); echo 'Forbidden'; exit; }
}

header('Content-Type: text/html');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Payslip</title>
  <link rel="stylesheet" href="../assets/css/layout.css" />
  <style>
    body { background: white; }
    .slip { max-width: 780px; margin: 20px auto; padding: 24px; }
    @media print {
      .btn { display: none !important; }
    }
  </style>
</head>
<body>
<div class="card slip">
  <h2>Payslip</h2>
  <div style="display:flex; justify-content: space-between;">
    <div>
      <div><strong>Employee:</strong> <?= htmlspecialchars($row['full_name']) ?> (<?= htmlspecialchars($row['emp_code']) ?>)</div>
      <div><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></div>
    </div>
    <div>
      <div><strong>Period:</strong> <?= htmlspecialchars($row['payroll_period']) ?></div>
      <div><strong>Created:</strong> <?= htmlspecialchars($row['created_at']) ?></div>
    </div>
  </div>
  <hr />
  <table class="table">
    <tr><th>Base Salary</th><td>₱<?= number_format($row['base_salary'],2) ?></td></tr>
    <tr><th>Overtime</th><td>₱<?= number_format($row['overtime'],2) ?></td></tr>
    <tr><th>Absences</th><td>-₱<?= number_format($row['absences'],2) ?></td></tr>
    <tr><th>SSS</th><td>-₱<?= number_format($row['sss'],2) ?></td></tr>
    <tr><th>Tax</th><td>-₱<?= number_format($row['tax'],2) ?></td></tr>
    <tr><th>Other Deductions</th><td>-₱<?= number_format($row['other_deductions'],2) ?></td></tr>
    <tr><th>Net Salary</th><td><strong>₱<?= number_format($row['net_salary'],2) ?></strong></td></tr>
  </table>
</div>
<script>window.print()</script>
</body>
</html>
