<?php
require_once __DIR__ . "/includes/functions.php";

$stmt = $pdo->query("SELECT * FROM products WHERE stock > 0 ORDER BY id DESC LIMIT 8");
$featuredProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT * FROM categories ORDER BY nome");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Início";
include __DIR__ . "/includes/header.php";
?>

<div class="hero-banner text-center">
  <h1 class="display-5">Equipa-te para o próximo nível</h1>
  <p class="lead mb-4">Artigos de desporto e lifestyle, entregues à tua porta.</p>
  <a href="catalog.php" class="btn btn-light btn-lg">Ver Catálogo</a>
</div>

<h2 class="mb-3">Categorias</h2>
<div class="row mb-5">
  <?php foreach ($categories as $cat): ?>
    <div class="col-6 col-md-3 mb-3">
      <a href="catalog.php?categoria=<?php echo $cat['id']; ?>" class="btn btn-outline-primary w-100 py-3">
        <?php echo sanitize($cat['nome']); ?>
      </a>
    </div>
  <?php endforeach; ?>
</div>

<h2 class="mb-3">Produtos em Destaque</h2>
<div class="row">
  <?php if (empty($featuredProducts)): ?>
    <p>Ainda não existem produtos disponíveis.</p>
  <?php endif; ?>
  <?php foreach ($featuredProducts as $product): ?>
    <div class="col-6 col-md-3 mb-4">
      <div class="card h-100 product-card shadow-sm">
        <a href="product.php?id=<?php echo $product['id']; ?>">
          <img src="<?php echo !empty($product['imagem']) ? sanitize($product['imagem']) : 'assets/img/no-image.png'; ?>" class="card-img-top" alt="<?php echo sanitize($product['nome']); ?>">
        </a>
        <div class="card-body d-flex flex-column">
          <h6 class="card-title"><a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none text-dark"><?php echo sanitize($product['nome']); ?></a></h6>
          <p class="fw-bold text-primary mb-2"><?php echo formatPrice($product['preco']); ?></p>
          <button class="btn btn-primary btn-sm mt-auto btn-add-cart" data-id="<?php echo $product['id']; ?>">Adicionar ao carrinho</button>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
