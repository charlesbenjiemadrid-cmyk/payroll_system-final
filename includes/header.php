<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user = $_SESSION['user'] ?? null;
?>
<div class="topbar">
  <div style="display:flex;align-items:center;gap:12px;">
    <button id="sidebarToggle" class="btn" type="button" aria-label="Toggle sidebar">☰</button>
    <div class="brand">NeoPay</div>
  </div>
  <div class="top-actions">
    <?php if ($user): ?>
      <span class="user-name"><?= htmlspecialchars($user['full_name']) ?></span>
      <a class="btn" href="logout.php">Logout</a>
    <?php else: ?>
      <a class="btn" href="login.php">Login</a>
    <?php endif; ?>
  </div>
</div>
