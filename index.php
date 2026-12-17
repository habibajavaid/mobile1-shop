<?php
require __DIR__ . '/config.php';
$products = db()->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include __DIR__ . '/head.php'; ?>
  <title>Mobile Shop</title>
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <span class="navbar-brand fw-bold">Mobile Shop</span>
      <a class="btn btn-outline-light btn-sm" href="login.php">Admin Login</a>
    </div>
  </nav>

  <header class="bg-primary text-white text-center py-5">
    <h1 class="display-5 fw-bold">Latest Mobile Phones</h1>
    <p class="lead mb-0">Find the phone that fits you.</p>
  </header>

  <main class="container py-4">
    <?php if (!$products): ?>
      <p class="text-center text-muted">No products yet.</p>
    <?php endif; ?>
    <div class="row g-4">
      <?php foreach ($products as $p): ?>
        <div class="col-sm-6 col-lg-4">
          <div class="card h-100 shadow-sm">
            <div class="ratio ratio-1x1">
              <img src="<?= e($p['image']) ?>" class="card-img-top object-fit-contain p-3" alt="<?= e($p['name']) ?>">
            </div>
            <div class="card-body">
              <h2 class="h5 card-title"><?= e($p['name']) ?></h2>
              <p class="text-muted mb-2"><?= e($p['brand']) ?> · <?= e($p['model']) ?></p>
              <p class="card-text"><?= e($p['description']) ?></p>
              <?php foreach (['ram', 'storage', 'color', 'battery'] as $spec): ?>
                <span class="badge text-bg-secondary"><?= e($p[$spec]) ?></span>
              <?php endforeach; ?>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center">
              <strong class="text-primary">Rs <?= number_format((float) $p['price']) ?></strong>
              <?php if ($p['stock'] > 0): ?>
                <span class="badge text-bg-success">In stock</span>
              <?php else: ?>
                <span class="badge text-bg-danger">Sold out</span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>
</body>
</html>
