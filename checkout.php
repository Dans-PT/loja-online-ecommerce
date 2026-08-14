<?php
require_once __DIR__ . "/includes/functions.php";
requireLogin();

$cart = getCart();

if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

$ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$cartProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT nome, email, morada, telefone FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = "Pedido inválido. Tente novamente.";
    }

    $morada = sanitize($_POST['morada'] ?? '');
    $telefone = sanitize($_POST['telefone'] ?? '');

    if (empty($morada)) $errors[] = "A morada de envio é obrigatória.";
    if (empty($telefone)) $errors[] = "O telefone de contacto é obrigatório.";

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $total = getCartTotal($pdo);

            $stmt = $pdo->prepare("INSERT INTO orders (user_id, data, estado, morada_envio, telefone_envio, total) VALUES (?, NOW(), 'pendente', ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $morada, $telefone, $total]);
            $orderId = $pdo->lastInsertId();

            foreach ($cartProducts as $product) {
                $quantidade = $cart[$product['id']]['quantidade'];
                $subtotal = $product['preco'] * $quantidade;

                if ($product['stock'] < $quantidade) {
                    throw new Exception("Stock insuficiente para " . $product['nome']);
                }

                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantidade, preco_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$orderId, $product['id'], $quantidade, $product['preco'], $subtotal]);

                $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$quantidade, $product['id']]);
            }

            $pdo->commit();
            unset($_SESSION['cart']);

            redirectWithMessage("orders.php", "Encomenda #$orderId realizada com sucesso!", "success");

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = "Ocorreu um erro ao processar a encomenda: " . $e->getMessage();
        }
    }
}

$pageTitle = "Checkout";
include __DIR__ . "/includes/header.php";
?>

<h2 class="mb-4">Finalizar Compra</h2>

<?php foreach ($errors as $error): ?>
  <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endforeach; ?>

<div class="row">
  <div class="col-md-7 mb-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">Dados de Envio</h5>
        <form method="post" action="checkout.php">
          <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
          <div class="mb-3">
            <label class="form-label" for="checkout-nome">Nome</label>
            <input type="text" id="checkout-nome" class="form-control" value="<?php echo sanitize($userData['nome']); ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label" for="checkout-morada">Morada de Envio</label>
            <textarea id="checkout-morada" name="morada" class="form-control" rows="2" required><?php echo sanitize($userData['morada'] ?? ''); ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label" for="checkout-telefone">Telefone de Contacto</label>
            <input type="text" id="checkout-telefone" name="telefone" class="form-control" value="<?php echo sanitize($userData['telefone'] ?? ''); ?>" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Confirmar Encomenda</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">Resumo da Encomenda</h5>
        <ul class="list-group list-group-flush mb-3">
          <?php foreach ($cartProducts as $product):
            $quantidade = $cart[$product['id']]['quantidade'];
          ?>
            <li class="list-group-item d-flex justify-content-between">
              <span><?php echo sanitize($product['nome']); ?> x<?php echo $quantidade; ?></span>
              <span><?php echo formatPrice($product['preco'] * $quantidade); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
        <h5 class="d-flex justify-content-between">
          <span>Total:</span>
          <span><?php echo formatPrice(getCartTotal($pdo)); ?></span>
        </h5>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
