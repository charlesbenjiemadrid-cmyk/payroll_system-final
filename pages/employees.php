<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/db.php';

$action = $_GET['action'] ?? 'list';

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $full_name = trim($_POST['full_name']);
  $email = trim($_POST['email']);
  $position = trim($_POST['position']);
  $rate = (float)($_POST['rate'] ?? 0);
  try {
    $pdo->beginTransaction();
    $password = bin2hex(random_bytes(4));
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare('INSERT INTO users(full_name,email,password,role) VALUES(?,?,?,\'employee\')');
    $stmt->execute([$full_name, $email, $hash]);
    $userId = (int)$pdo->lastInsertId();
    $empCode = 'EMP-' . strtoupper(bin2hex(random_bytes(3)));
    $stmt2 = $pdo->prepare('INSERT INTO employees(user_id, emp_code, position, rate) VALUES(?,?,?,?)');
    $stmt2->execute([$userId, $empCode, $position, $rate]);
    $pdo->commit();
    header('Location: /pages/employees.php?created=1');
    exit;
  } catch (Throwable $e) {
    $pdo->rollBack();
    $error = 'Failed to create employee';
  }
}

if ($action === 'delete' && isset($_GET['id'])) {
  $empId = (int)$_GET['id'];
  // delete employee and linked user (ON DELETE CASCADE from employees -> users won't cascade up, so handle manually)
  $pdo->beginTransaction();
  try {
    $userId = $pdo->prepare('SELECT user_id FROM employees WHERE emp_id=?');
    $userId->execute([$empId]);
    $uid = (int)$userId->fetchColumn();
    $pdo->prepare('DELETE FROM employees WHERE emp_id=?')->execute([$empId]);
    if ($uid) { $pdo->prepare('DELETE FROM users WHERE user_id=?')->execute([$uid]); }
    $pdo->commit();
  } catch (Throwable $e) {
    $pdo->rollBack();
  }
  header('Location: employees.php?deleted=1');
  exit;
}

if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $empId = (int)$_POST['emp_id'];
  $position = trim($_POST['position']);
  $rate = (float)$_POST['rate'];
  $stmt = $pdo->prepare('UPDATE employees SET position=?, rate=? WHERE emp_id=?');
  $stmt->execute([$position, $rate, $empId]);
  header('Location: /pages/employees.php?updated=1');
  exit;
}

ob_start();
?>
<div class="card">
  <h3>Employees</h3>
  <form method="post" action="?action=create" class="form-grid" style="margin:12px 0;">
    <input class="input" name="full_name" placeholder="Full Name" required />
    <input class="input" name="email" type="email" placeholder="Email" required />
    <input class="input" name="position" placeholder="Position" required />
    <input class="input" name="rate" type="number" step="0.01" placeholder="Rate" required />
    <div style="grid-column:1/-1"><button class="btn-primary" type="submit">Add Employee</button></div>
  </form>

  <div style="overflow:auto;">
    <table class="table">
      <thead><tr><th>Code</th><th>Name</th><th>Position</th><th>Rate</th><th>Actions</th></tr></thead>
      <tbody>
        <?php
        $rows = $pdo->query('SELECT e.emp_id, e.emp_code, e.position, e.rate, u.full_name FROM employees e JOIN users u ON u.user_id=e.user_id ORDER BY e.created_at DESC');
        foreach ($rows as $row): ?>
        <tr>
          <td><?= htmlspecialchars($row['emp_code']) ?></td>
          <td><?= htmlspecialchars($row['full_name']) ?></td>
          <td>
            <form method="post" action="?action=update" style="display:flex;gap:8px;align-items:center;">
              <input type="hidden" name="emp_id" value="<?= (int)$row['emp_id'] ?>" />
              <input class="input" style="max-width:160px" name="position" value="<?= htmlspecialchars($row['position']) ?>" />
          </td>
          <td><input class="input" style="max-width:120px" type="number" step="0.01" name="rate" value="<?= htmlspecialchars($row['rate']) ?>" /></td>
          <td>
              <button class="btn-primary" type="submit">Save</button>
              <a class="btn" style="margin-left:6px" href="?action=delete&id=<?= (int)$row['emp_id'] ?>" onclick="return confirm('Delete employee?')">Delete</a>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../includes/layout.php'; ?>
