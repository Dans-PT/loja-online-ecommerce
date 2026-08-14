<?php
$pageTitle = "Categorias";
require_once __DIR__ . "/includes/admin_header.php";

$categories = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.categoria_id = c.id) AS total_produtos FROM categories c ORDER BY c.nome")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>Categorias</h2>
  <a href="category_form.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nova Categoria</a>
</div>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table mb-0 align-middle">
      <thead><tr><th>Nome</th><th>Produtos Associados</th><th>Ações</th></tr></thead>
      <tbody>
        <?php foreach ($categories as $cat): ?>
          <tr>
            <td><?php echo sanitize($cat['nome']); ?></td>
            <td><?php echo (int)$cat['total_produtos']; ?></td>
            <td>
              <a href="category_form.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-primary" aria-label="Editar <?php echo sanitize($cat['nome']); ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
              <form method="post" action="category_delete.php" class="d-inline" onsubmit="return confirm('Eliminar esta categoria?');">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar <?php echo sanitize($cat['nome']); ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . "/includes/admin_footer.php"; ?>
