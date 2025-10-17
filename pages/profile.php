<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';
$user = current_user();
$stmt = $pdo->prepare('SELECT e.*, u.full_name, u.email FROM employees e JOIN users u ON u.user_id=e.user_id WHERE e.user_id=? LIMIT 1');
$stmt->execute([$user['user_id']]);
$emp = $stmt->fetch();

ob_start();
?>
<div class="card" style="max-width:680px;">
  <h3>My Profile</h3>
  <?php if ($emp): ?>
  <div class="form-grid" style="margin-top:12px;">
    <div>
      <div class="stat-title">Employee Code</div>
      <div class="stat-value"><?= htmlspecialchars($emp['emp_code']) ?></div>
    </div>
    <div>
      <div class="stat-title">Name</div>
      <div class="stat-value"><?= htmlspecialchars($emp['full_name']) ?></div>
    </div>
    <div>
      <div class="stat-title">Email</div>
      <div class="stat-value"><?= htmlspecialchars($emp['email']) ?></div>
    </div>
    <div>
      <div class="stat-title">Position</div>
      <div class="stat-value"><?= htmlspecialchars($emp['position']) ?></div>
    </div>
    <div>
      <div class="stat-title">Rate</div>
      <div class="stat-value">₱<?= number_format($emp['rate'],2) ?></div>
    </div>
  </div>
  <?php else: ?>
    <p>No employee profile found.</p>
  <?php endif; ?>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../includes/layout.php'; ?>
