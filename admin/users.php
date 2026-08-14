<?php
$pageTitle = "Utilizadores";
require_once __DIR__ . "/includes/admin_header.php";

$stmt = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS total_encomendas FROM users u ORDER BY u.id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="mb-4">Utilizadores Registados</h2>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table mb-0 align-middle">
      <thead><tr><th>Nome</th><th>Email</th><th>Tipo</th><th>Encomendas</th><th>Ações</th></tr></thead>
      <tbody>
        <?php foreach ($users as $user): ?>
          <tr>
            <td><?php echo sanitize($user['nome']); ?></td>
            <td><?php echo sanitize($user['email']); ?></td>
            <td><span class="badge <?php echo $user['tipo_utilizador'] === 'admin' ? 'bg-danger' : 'bg-secondary'; ?>"><?php echo ucfirst($user['tipo_utilizador']); ?></span></td>
            <td><?php echo (int)$user['total_encomendas']; ?></td>
            <td>
              <form method="post" action="user_update.php" class="d-inline-flex gap-2">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                <label class="visually-hidden" for="tipo-<?php echo $user['id']; ?>">Tipo de utilizador de <?php echo sanitize($user['nome']); ?></label>
                <select id="tipo-<?php echo $user['id']; ?>" name="tipo_utilizador" class="form-select form-select-sm" <?php echo $user['id'] === $_SESSION['user_id'] ? 'disabled' : ''; ?>>
                  <option value="cliente" <?php echo $user['tipo_utilizador'] === 'cliente' ? 'selected' : ''; ?>>Cliente</option>
                  <option value="admin" <?php echo $user['tipo_utilizador'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>
                <button type="submit" class="btn btn-sm btn-primary" <?php echo $user['id'] === $_SESSION['user_id'] ? 'disabled' : ''; ?>>Atualizar</button>
              </form>
              <form method="post" action="user_delete.php" class="d-inline" onsubmit="return confirm('Eliminar este utilizador e todas as suas encomendas?');">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar <?php echo sanitize($user['nome']); ?>" <?php echo $user['id'] === $_SESSION['user_id'] ? 'disabled' : ''; ?>><i class="bi bi-trash" aria-hidden="true"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . "/includes/admin_footer.php"; ?>
