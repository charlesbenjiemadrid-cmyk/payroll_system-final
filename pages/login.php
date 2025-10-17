<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'user_id' => $user['user_id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        header('Location: /pages/dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}

ob_start();
?>
<div class="card" style="max-width:420px;margin:60px auto;padding:24px;">
  <h2>Welcome to NeoPay</h2>
  <?php if ($error): ?><div class="badge" style="background:#fee;color:#900;"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" style="margin-top:16px;display:grid;gap:12px;">
    <input class="input" type="email" name="email" placeholder="Email" required />
    <input class="input" type="password" name="password" placeholder="Password" required />
    <button class="btn-primary" type="submit">Login</button>
  </form>
  <p style="margin-top:10px;color:var(--muted);">No account? <a href="register.php">Register</a></p>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../includes/layout.php'; ?>
