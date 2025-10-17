<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ob_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>NeoPay - Payroll</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/layout.css" />
  <link rel="stylesheet" href="../assets/css/dashboard.css" />
  <link rel="stylesheet" href="../assets/css/employees.css" />
  <link rel="stylesheet" href="../assets/css/attendance.css" />
  <script defer src="../assets/js/app.js"></script>
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>
  <div class="app">
    <?php if (!empty($_SESSION['user'])) { include __DIR__ . '/sidebar.php'; } ?>
    <main class="content">
      <?php echo $content ?? ''; ?>
    </main>
  </div>
</body>
</html>
