<?php
require_once __DIR__ . "/../../includes/functions.php";
requireAdmin();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? $pageTitle . " - Admin" : "Admin"; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <span class="navbar-brand mb-0 h1">Dicathlon - Administração</span>
    <div>
      <span class="text-light me-3"><?php echo sanitize($_SESSION['nome']); ?></span>
      <a href="../index.php" class="btn btn-outline-light btn-sm me-2">Ver Site</a>
      <a href="../logout.php" class="btn btn-outline-light btn-sm">Sair</a>
    </div>
  </div>
</nav>
<div class="d-flex">
  <div class="sidebar-admin p-3" style="width:220px;">
    <div class="list-group">
      <a href="dashboard.php" class="list-group-item list-group-item-action bg-transparent <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="products.php" class="list-group-item list-group-item-action bg-transparent <?php echo $currentPage === 'products.php' ? 'active' : ''; ?>"><i class="bi bi-box-seam"></i> Produtos</a>
      <a href="categories.php" class="list-group-item list-group-item-action bg-transparent <?php echo $currentPage === 'categories.php' ? 'active' : ''; ?>"><i class="bi bi-tags"></i> Categorias</a>
      <a href="orders.php" class="list-group-item list-group-item-action bg-transparent <?php echo $currentPage === 'orders.php' ? 'active' : ''; ?>"><i class="bi bi-receipt"></i> Encomendas</a>
      <a href="users.php" class="list-group-item list-group-item-action bg-transparent <?php echo $currentPage === 'users.php' ? 'active' : ''; ?>"><i class="bi bi-people"></i> Utilizadores</a>
    </div>
  </div>
  <div class="flex-fill p-4">
    <?php showFlashMessage(); ?>
