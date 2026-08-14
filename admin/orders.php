<?php
$pageTitle = "Encomendas";
require_once __DIR__ . "/includes/admin_header.php";

$stmt = $pdo->query("SELECT o.*, u.nome, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.data DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$estados = ['pendente', 'processamento', 'enviado', 'entregue', 'cancelado'];
?>

<h2 class="mb-4">Encomendas</h2>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table mb-0 align-middle">
      <thead><tr><th>#</th><th>Cliente</th><th>Data</th><th>Total</th><th>Estado</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
          <tr>
            <td><?php echo $order['id']; ?></td>
            <td><?php echo sanitize($order['nome']); ?><br><small class="text-muted"><?php echo sanitize($order['email']); ?></small></td>
            <td><?php echo date("d/m/Y H:i", strtotime($order['data'])); ?></td>
            <td><?php echo formatPrice($order['total']); ?></td>
            <td>
              <form method="post" action="order_update.php" class="d-flex gap-2">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                <select name="estado" class="form-select form-select-sm">
                  <?php foreach ($estados as $estado): ?>
                    <option value="<?php echo $estado; ?>" <?php echo $order['estado'] === $estado ? 'selected' : ''; ?>><?php echo ucfirst($estado); ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Atualizar</button>
              </form>
            </td>
            <td>
              <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-secondary" aria-label="Ver detalhes da encomenda #<?php echo $order['id']; ?>"><i class="bi bi-eye" aria-hidden="true"></i></a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . "/includes/admin_footer.php"; ?>
