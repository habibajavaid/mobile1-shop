<?php
require __DIR__ . '/config.php';
if (!empty($_SESSION['admin'])) { header('Location: admin.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = db()->prepare('SELECT * FROM admins WHERE username = ?');
    $stmt->execute([(string) ($_POST['username'] ?? '')]);
    $admin = $stmt->fetch();
    if ($admin && password_verify((string) ($_POST['password'] ?? ''), $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = $admin['username'];
        $_SESSION['token'] = bin2hex(random_bytes(32));
        header('Location: admin.php');
        exit;
    }
    $error = 'Wrong username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include __DIR__ . '/head.php'; ?>
  <title>Admin Login</title>
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card shadow-sm mx-auto col-md-6 col-lg-4">
      <div class="card-body p-4">
        <h1 class="h4 mb-3 text-center">Admin Login</h1>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
          <label for="username" class="form-label">Username</label>
          <input class="form-control mb-3" id="username" name="username" required>
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control mb-3" id="password" name="password" required>
          <button class="btn btn-primary w-100">Login</button>
        </form>
        <a href="index.php" class="d-block text-center mt-3">Back to shop</a>
      </div>
    </div>
  </div>
</body>
</html>
