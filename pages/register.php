<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'employee';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        try {
            $pdo->beginTransaction();
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('INSERT INTO users(full_name,email,password,role) VALUES(?,?,?,?)');
            $stmt->execute([$full_name, $email, $hash, $role]);
            $userId = (int)$pdo->lastInsertId();
            if ($role === 'employee') {
                $empCode = 'EMP-' . strtoupper(bin2hex(random_bytes(3)));
                $stmt2 = $pdo->prepare('INSERT INTO employees(user_id, emp_code, position, rate) VALUES(?,?,?,?)');
                $stmt2->execute([$userId, $empCode, 'Staff', 0]);
            }
            $pdo->commit();
            header('Location: /pages/login.php');
            exit;
        } catch (Throwable $e) {
            $pdo->rollBack();
            $error = 'Registration failed';
        }
    }
}

ob_start();
?>
<div class="card" style="max-width:520px;margin:40px auto;padding:24px;">
  <h2>Create Account</h2>
  <?php if ($error): ?><div class="badge" style="background:#fee;color:#900;"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" style="margin-top:16px;display:grid;gap:12px;">
    <input class="input" type="text" name="full_name" placeholder="Full name" required />
    <input class="input" type="email" name="email" placeholder="Email" required />
    <input class="input" type="password" name="password" placeholder="Password" required />
    <select class="input" name="role">
      <option value="employee">Employee</option>
      <option value="admin">Admin</option>
    </select>
    <button class="btn-primary" type="submit">Register</button>
  </form>
  <p style="margin-top:10px;color:var(--muted);">Have an account? <a href="login.php">Login</a></p>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../includes/layout.php'; ?>
