<?php
require_once __DIR__ . "/includes/functions.php";
requireLogin();

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY data DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "As Minhas Encomendas";
include __DIR__ . "/includes/header.php";
?>

<h2 class="mb-4">As Minhas Encomendas</h2>

<?php if (empty($orders)): ?>
  <div class="alert alert-info">Ainda não tem encomendas realizadas.</div>
<?php endif; ?>

<?php foreach ($orders as $order):
  $itemsStmt = $pdo->prepare("SELECT oi.*, p.nome, p.imagem FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
  $itemsStmt->execute([$order['id']]);
  $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
?>
  <div class="card shadow-sm mb-3">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
      <span>Encomenda #<?php echo $order['id']; ?> - <?php echo date("d/m/Y H:i", strtotime($order['data'])); ?></span>
      <span class="badge badge-status-<?php echo $order['estado']; ?>"><?php echo ucfirst($order['estado']); ?></span>
    </div>
    <div class="card-body">
      <ul class="list-group list-group-flush mb-3">
        <?php foreach ($items as $item): ?>
          <li class="list-group-item d-flex justify-content-between">
            <span><?php echo sanitize($item['nome']); ?> x<?php echo $item['quantidade']; ?></span>
            <span><?php echo formatPrice($item['subtotal']); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="mb-1"><strong>Morada de Envio:</strong> <?php echo sanitize($order['morada_envio']); ?></p>
      <p class="mb-1"><strong>Telefone:</strong> <?php echo sanitize($order['telefone_envio']); ?></p>
      <h6 class="text-end mt-2">Total: <?php echo formatPrice($order['total']); ?></h6>
    </div>
  </div>
<?php endforeach; ?>

<?php include __DIR__ . "/includes/footer.php"; ?>
