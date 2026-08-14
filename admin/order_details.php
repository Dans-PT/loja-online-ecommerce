<?php
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

$orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT o.*, u.nome, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: orders.php");
    exit;
}

$stmt = $pdo->prepare("SELECT oi.*, p.nome FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Encomenda #$orderId";
require_once __DIR__ . "/includes/admin_header.php";
?>

<h2 class="mb-4">Encomenda #<?php echo $order['id']; ?></h2>

<div class="row">
  <div class="col-md-6 mb-4">
    <div class="card shadow-sm">
      <div class="card-header">Dados do Cliente</div>
      <div class="card-body">
        <p><strong>Nome:</strong> <?php echo sanitize($order['nome']); ?></p>
        <p><strong>Email:</strong> <?php echo sanitize($order['email']); ?></p>
        <p><strong>Morada de Envio:</strong> <?php echo sanitize($order['morada_envio']); ?></p>
        <p><strong>Telefone:</strong> <?php echo sanitize($order['telefone_envio']); ?></p>
        <p><strong>Estado:</strong> <span class="badge badge-status-<?php echo $order['estado']; ?>"><?php echo ucfirst($order['estado']); ?></span></p>
      </div>
    </div>
  </div>
  <div class="col-md-6 mb-4">
    <div class="card shadow-sm">
      <div class="card-header">Produtos</div>
      <ul class="list-group list-group-flush">
        <?php foreach ($items as $item): ?>
          <li class="list-group-item d-flex justify-content-between">
            <span><?php echo sanitize($item['nome']); ?> x<?php echo $item['quantidade']; ?></span>
            <span><?php echo formatPrice($item['subtotal']); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="card-body">
        <h5 class="text-end">Total: <?php echo formatPrice($order['total']); ?></h5>
      </div>
    </div>
  </div>
</div>

<a href="orders.php" class="btn btn-outline-secondary">Voltar</a>

<?php require_once __DIR__ . "/includes/admin_footer.php"; ?>
