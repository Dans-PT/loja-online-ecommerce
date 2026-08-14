<?php
$pageTitle = "Produtos";
require_once __DIR__ . "/includes/admin_header.php";

$stmt = $pdo->query("SELECT p.*, c.nome AS categoria_nome FROM products p LEFT JOIN categories c ON p.categoria_id = c.id ORDER BY p.id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>Produtos</h2>
  <a href="product_form.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo Produto</a>
</div>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table mb-0 align-middle">
      <thead>
        <tr><th>Imagem</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Stock</th><th>Ações</th></tr>
      </thead>
      <tbody>
        <?php foreach ($products as $product): ?>
          <tr>
            <td><img src="<?php echo !empty($product['imagem']) ? '../' . sanitize($product['imagem']) : '../assets/img/no-image.png'; ?>" width="50" height="50" style="object-fit:cover" class="rounded" alt="<?php echo sanitize($product['nome']); ?>"></td>
            <td><?php echo sanitize($product['nome']); ?></td>
            <td><?php echo sanitize($product['categoria_nome'] ?? '-'); ?></td>
            <td><?php echo formatPrice($product['preco']); ?></td>
            <td><?php echo (int)$product['stock']; ?></td>
            <td>
              <a href="product_form.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary" aria-label="Editar <?php echo sanitize($product['nome']); ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
              <form method="post" action="product_delete.php" class="d-inline" onsubmit="return confirm('Eliminar este produto?');">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar <?php echo sanitize($product['nome']); ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . "/includes/admin_footer.php"; ?>
