<?php
$pageTitle = "Dashboard";
require_once __DIR__ . "/includes/admin_header.php";

$totalVendas = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE estado != 'cancelado'")->fetchColumn();
$totalEncomendas = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalProdutos = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUtilizadores = $pdo->query("SELECT COUNT(*) FROM users WHERE tipo_utilizador = 'cliente'")->fetchColumn();

$stmt = $pdo->query("SELECT o.*, u.nome FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.data DESC LIMIT 5");
$recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT p.nome, SUM(oi.quantidade) AS total_vendido FROM order_items oi JOIN products p ON oi.product_id = p.id GROUP BY oi.product_id ORDER BY total_vendido DESC LIMIT 5");
$topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="mb-4">Dashboard</h2>

<div class="row mb-4">
  <div class="col-md-3 mb-3">
    <div class="card shadow-sm text-center p-3">
      <h6 class="text-muted">Vendas Totais</h6>
      <h3 class="text-primary"><?php echo formatPrice($totalVendas); ?></h3>
    </div>
  </div>
  <div class="col-md-3 mb-3">
    <div class="card shadow-sm text-center p-3">
      <h6 class="text-muted">Encomendas</h6>
      <h3><?php echo $totalEncomendas; ?></h3>
    </div>
  </div>
  <div class="col-md-3 mb-3">
    <div class="card shadow-sm text-center p-3">
      <h6 class="text-muted">Produtos</h6>
      <h3><?php echo $totalProdutos; ?></h3>
    </div>
  </div>
  <div class="col-md-3 mb-3">
    <div class="card shadow-sm text-center p-3">
      <h6 class="text-muted">Clientes</h6>
      <h3><?php echo $totalUtilizadores; ?></h3>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-7 mb-4">
    <div class="card shadow-sm">
      <div class="card-header">Encomendas Recentes</div>
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th>#</th><th>Cliente</th><th>Data</th><th>Estado</th><th>Total</th></tr></thead>
          <tbody>
            <?php foreach ($recentOrders as $order): ?>
              <tr>
                <td><?php echo $order['id']; ?></td>
                <td><?php echo sanitize($order['nome']); ?></td>
                <td><?php echo date("d/m/Y", strtotime($order['data'])); ?></td>
                <td><span class="badge badge-status-<?php echo $order['estado']; ?>"><?php echo ucfirst($order['estado']); ?></span></td>
                <td><?php echo formatPrice($order['total']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-5 mb-4">
    <div class="card shadow-sm">
      <div class="card-header">Produtos Mais Vendidos</div>
      <ul class="list-group list-group-flush">
        <?php foreach ($topProducts as $tp): ?>
          <li class="list-group-item d-flex justify-content-between">
            <span><?php echo sanitize($tp['nome']); ?></span>
            <span class="badge bg-primary"><?php echo (int)$tp['total_vendido']; ?> vendidos</span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>

<?php require_once __DIR__ . "/includes/admin_footer.php"; ?>
