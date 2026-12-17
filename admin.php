<?php
require __DIR__ . '/config.php';
// The admin page opens only after login
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include __DIR__ . '/head.php'; ?>
  <meta name="token" content="<?= e($_SESSION['token']) ?>">
  <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <title>Admin - Products</title>
</head>
<body class="bg-light">
  <nav class="navbar bg-dark" data-bs-theme="dark">
    <div class="container-fluid">
      <span class="navbar-brand fw-bold"><i class="bi bi-box-seam-fill text-primary me-2"></i>Product Manager</span>
      <div class="d-flex align-items-center gap-2">
        <span class="text-secondary small fw-semibold">Inventory Admin</span>
        <span class="badge rounded-pill text-bg-secondary p-2">PM</span>
      </div>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row min-vh-100">
      <aside class="col-md-3 col-lg-2 bg-white border-end p-2">
        <nav class="nav nav-pills flex-column gap-1">
          <span class="nav-link disabled"><i class="bi bi-speedometer2 me-2"></i>Dashboard</span>
          <a class="nav-link active" href="admin.php"><i class="bi bi-box me-2"></i>Products</a>
          <span class="nav-link disabled"><i class="bi bi-tag me-2"></i>Categories</span>
          <span class="nav-link disabled"><i class="bi bi-gear me-2"></i>Settings</span>
          <hr class="my-1">
          <a class="nav-link link-secondary" href="index.php" target="_blank"><i class="bi bi-shop me-2"></i>View Shop</a>
          <a class="nav-link link-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
        </nav>
      </aside>

      <main class="col-md-9 col-lg-10 p-3">
        <div id="alertBox"></div>
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-start mb-3">
              <div>
                <h1 class="h4 fw-bold mb-0">Products</h1>
                <p class="text-secondary small mb-0">Manage mobile phones, pricing, and stock.</p>
              </div>
              <button type="button" class="btn btn-primary" id="addBtn"><i class="bi bi-plus-lg me-1"></i>Add Product</button>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <div class="input-group w-auto">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" id="search" placeholder="Search products" aria-label="Search products">
              </div>
              <span class="text-secondary small" id="count"></span>
            </div>
            <table id="productTable" class="table table-hover align-middle w-100">
              <thead class="table-light small text-uppercase">
                <tr><th>ID</th><th>Product</th><th>Brand</th><th>Specs</th><th>Price</th><th>Stock</th><th class="text-end">Actions</th></tr>
              </thead>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
  <script src="app.js"></script>
</body>
</html>
