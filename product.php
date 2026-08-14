<?php
require_once __DIR__ . "/includes/functions.php";

$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT p.*, c.nome AS categoria_nome FROM products p LEFT JOIN categories c ON p.categoria_id = c.id WHERE p.id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: catalog.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE categoria_id = ? AND id != ? LIMIT 4");
$stmt->execute([$product['categoria_id'], $productId]);
$relatedProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = $product['nome'];
include __DIR__ . "/includes/header.php";
?>

<div class="row">
  <div class="col-md-6 mb-4">
    <img src="<?php echo !empty($product['imagem']) ? sanitize($product['imagem']) : 'assets/img/no-image.png'; ?>" class="img-fluid rounded shadow-sm" alt="<?php echo sanitize($product['nome']); ?>">
  </div>
  <div class="col-md-6">
    <span class="badge bg-secondary mb-2"><?php echo sanitize($product['categoria_nome'] ?? 'Sem categoria'); ?></span>
    <h2><?php echo sanitize($product['nome']); ?></h2>
    <h3 class="text-primary fw-bold mb-3"><?php echo formatPrice($product['preco']); ?></h3>
    <p><?php echo nl2br(sanitize($product['descricao'])); ?></p>
    <p class="text-muted">
      <?php if ($product['stock'] > 0): ?>
        <i class="bi bi-check-circle-fill text-success"></i> Em stock (<?php echo (int)$product['stock']; ?> unidades)
      <?php else: ?>
        <i class="bi bi-x-circle-fill text-danger"></i> Sem stock
      <?php endif; ?>
    </p>
    <?php if ($product['stock'] > 0): ?>
      <button class="btn btn-primary btn-lg btn-add-cart" data-id="<?php echo $product['id']; ?>">
        <i class="bi bi-cart-plus"></i> Adicionar ao Carrinho
      </button>
    <?php else: ?>
      <button class="btn btn-secondary btn-lg" disabled>Sem stock</button>
    <?php endif; ?>
  </div>
</div>

<?php if (!empty($relatedProducts)): ?>
  <h4 class="mt-5 mb-3">Produtos Relacionados</h4>
  <div class="row">
    <?php foreach ($relatedProducts as $rp): ?>
      <div class="col-6 col-md-3 mb-4">
        <div class="card h-100 product-card shadow-sm">
          <a href="product.php?id=<?php echo $rp['id']; ?>">
            <img src="<?php echo !empty($rp['imagem']) ? sanitize($rp['imagem']) : 'assets/img/no-image.png'; ?>" class="card-img-top" alt="<?php echo sanitize($rp['nome']); ?>">
          </a>
          <div class="card-body">
            <h6><a href="product.php?id=<?php echo $rp['id']; ?>" class="text-decoration-none text-dark"><?php echo sanitize($rp['nome']); ?></a></h6>
            <p class="fw-bold text-primary"><?php echo formatPrice($rp['preco']); ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php include __DIR__ . "/includes/footer.php"; ?>
