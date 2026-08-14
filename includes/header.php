<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? $pageTitle . " - Dicathlon" : "Dicathlon"; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<meta name="csrf-token" content="<?php echo generateCsrfToken(); ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php">Dicathlon</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
        <li class="nav-item"><a class="nav-link" href="catalog.php">Catálogo</a></li>
      </ul>
      <form class="d-flex me-3" action="catalog.php" method="get" role="search">
        <label for="pesquisa-input" class="visually-hidden">Pesquisar produtos</label>
        <input class="form-control me-2" type="search" id="pesquisa-input" name="pesquisa" placeholder="Pesquisar produtos" value="<?php echo isset($_GET['pesquisa']) ? sanitize($_GET['pesquisa']) : ''; ?>">
        <button class="btn btn-outline-light" type="submit" aria-label="Pesquisar"><i class="bi bi-search" aria-hidden="true"></i></button>
      </form>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="cart.php"><i class="bi bi-cart3"></i> Carrinho
            <span class="badge bg-primary" id="cart-count"><?php echo getCartCount(); ?></span>
          </a>
        </li>
        <?php if (isLoggedIn()): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i> <?php echo sanitize($_SESSION['nome']); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="profile.php">O meu perfil</a></li>
              <li><a class="dropdown-item" href="orders.php">As minhas encomendas</a></li>
              <?php if (isAdmin()): ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="admin/dashboard.php">Área de administração</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php">Terminar sessão</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Entrar</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php">Registar</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container my-4">
<?php showFlashMessage(); ?>
