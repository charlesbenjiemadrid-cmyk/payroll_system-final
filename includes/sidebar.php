<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user = $_SESSION['user'] ?? null;
$role = $user['role'] ?? 'guest';
$current = $_SERVER['REQUEST_URI'] ?? '';
function is_active($filename) {
    $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $filename = ltrim($filename, '/');
    return $script === $filename ? 'active' : '';
}
?>
<aside class="sidebar">
  <div class="sidebar-inner">
    <a class="nav-item <?= is_active('dashboard.php') ?>" href="dashboard.php">
      <span>Dashboard</span>
    </a>
    <?php if ($role === 'admin'): ?>
    <a class="nav-item <?= is_active('employees.php') ?>" href="employees.php">
      <span>Employees</span>
    </a>
    <a class="nav-item <?= is_active('payroll.php') ?>" href="payroll.php">
      <span>Payroll</span>
    </a>
    <a class="nav-item <?= is_active('reports.php') ?>" href="reports.php">
      <span>Reports</span>
    </a>
    <?php else: ?>
    <a class="nav-item <?= is_active('profile.php') ?>" href="profile.php">
      <span>My Profile</span>
    </a>
    <a class="nav-item <?= is_active('my_payroll.php') ?>" href="my_payroll.php">
      <span>My Payroll</span>
    </a>
    <?php endif; ?>
    <a class="nav-item" href="logout.php">
      <span>Logout</span>
    </a>
  </div>
</aside>
