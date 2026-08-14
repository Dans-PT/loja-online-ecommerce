<?php
require_once __DIR__ . "/includes/functions.php";

$cart = getCart();
$cartProducts = [];

if (!empty($cart)) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $cartProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$pageTitle = "Carrinho de Compras";
include __DIR__ . "/includes/header.php";
?>

<h2 class="mb-4">O meu Carrinho</h2>

<?php if (empty($cartProducts)): ?>
  <div class="alert alert-info">
    O seu carrinho está vazio. <a href="catalog.php">Continuar a comprar</a>.
  </div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Produto</th>
          <th>Preço Unitário</th>
          <th>Quantidade</th>
          <th>Subtotal</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cartProducts as $product):
          $quantidade = $cart[$product['id']]['quantidade'];
          $subtotal = $product['preco'] * $quantidade;
        ?>
          <tr data-id="<?php echo $product['id']; ?>">
            <td class="d-flex align-items-center gap-2">
              <img src="<?php echo !empty($product['imagem']) ? sanitize($product['imagem']) : 'assets/img/no-image.png'; ?>" width="60" height="60" style="object-fit:cover" class="rounded" alt="<?php echo sanitize($product['nome']); ?>">
              <?php echo sanitize($product['nome']); ?>
            </td>
            <td><?php echo formatPrice($product['preco']); ?></td>
            <td style="max-width:100px;">
              <input type="number" min="1" max="<?php echo (int)$product['stock']; ?>" value="<?php echo (int)$quantidade; ?>" class="form-control cart-qty-input" data-id="<?php echo $product['id']; ?>">
            </td>
            <td id="subtotal-<?php echo $product['id']; ?>"><?php echo formatPrice($subtotal); ?></td>
            <td>
              <button class="btn btn-sm btn-outline-danger btn-remove-cart" data-id="<?php echo $product['id']; ?>" aria-label="Remover <?php echo sanitize($product['nome']); ?> do carrinho">
                <i class="bi bi-trash" aria-hidden="true"></i>
              </button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-end">
    <div class="card p-3 shadow-sm" style="min-width:300px;">
      <h5 class="d-flex justify-content-between">
        <span>Total:</span>
        <span id="cart-total" class="fw-bold"><?php echo formatPrice(getCartTotal($pdo)); ?></span>
      </h5>
      <a href="checkout.php" class="btn btn-primary mt-2">Finalizar Compra</a>
      <a href="catalog.php" class="btn btn-outline-secondary mt-2">Continuar a Comprar</a>
    </div>
  </div>
<?php endif; ?>

<?php include __DIR__ . "/includes/footer.php"; ?>
