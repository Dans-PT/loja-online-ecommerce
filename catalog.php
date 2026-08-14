<?php
require_once __DIR__ . "/includes/functions.php";

$categoryId = isset($_GET['categoria']) ? (int) $_GET['categoria'] : null;
$search = isset($_GET['pesquisa']) ? sanitize($_GET['pesquisa']) : '';

$sql = "SELECT p.*, c.nome AS categoria_nome FROM products p LEFT JOIN categories c ON p.categoria_id = c.id WHERE 1=1";
$params = [];

if ($categoryId) {
    $sql .= " AND p.categoria_id = ?";
    $params[] = $categoryId;
}

if (!empty($search)) {
    $sql .= " AND p.nome LIKE ?";
    $params[] = "%$search%";
}

$sql .= " ORDER BY p.nome";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories = $pdo->query("SELECT * FROM categories ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Catálogo";
include __DIR__ . "/includes/header.php";
?>

<div class="row">
  <div class="col-md-3 mb-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Categorias</h5>
        <div class="list-group list-group-flush">
          <a href="catalog.php" class="list-group-item list-group-item-action <?php echo !$categoryId ? 'active' : ''; ?>">Todas</a>
          <?php foreach ($categories as $cat): ?>
            <a href="catalog.php?categoria=<?php echo $cat['id']; ?>" class="list-group-item list-group-item-action <?php echo $categoryId === (int)$cat['id'] ? 'active' : ''; ?>">
              <?php echo sanitize($cat['nome']); ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-9">
    <h2 class="mb-4"><?php echo $search ? 'Resultados para "' . $search . '"' : 'Todos os Produtos'; ?></h2>
    <div class="row">
      <?php if (empty($products)): ?>
        <p>Nenhum produto encontrado.</p>
      <?php endif; ?>
      <?php foreach ($products as $product): ?>
        <div class="col-6 col-lg-4 mb-4">
          <div class="card h-100 product-card shadow-sm">
            <a href="product.php?id=<?php echo $product['id']; ?>">
              <img src="<?php echo !empty($product['imagem']) ? sanitize($product['imagem']) : 'assets/img/no-image.png'; ?>" class="card-img-top" alt="<?php echo sanitize($product['nome']); ?>">
            </a>
            <div class="card-body d-flex flex-column">
              <span class="badge bg-secondary mb-2 align-self-start"><?php echo sanitize($product['categoria_nome'] ?? 'Sem categoria'); ?></span>
              <h6 class="card-title"><a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none text-dark"><?php echo sanitize($product['nome']); ?></a></h6>
              <p class="fw-bold text-primary mb-2"><?php echo formatPrice($product['preco']); ?></p>
              <?php if ($product['stock'] > 0): ?>
                <button class="btn btn-primary btn-sm mt-auto btn-add-cart" data-id="<?php echo $product['id']; ?>">Adicionar ao carrinho</button>
              <?php else: ?>
                <button class="btn btn-secondary btn-sm mt-auto" disabled>Sem stock</button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
