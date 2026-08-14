<?php
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

$categoryId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$category = ['nome' => ''];
$errors = [];

if ($categoryId) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$categoryId]);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$category) {
        header("Location: categories.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = "Pedido inválido. Tente novamente.";
    }

    $nome = sanitize($_POST['nome'] ?? '');
    if (empty($nome)) $errors[] = "O nome da categoria é obrigatório.";

    if (empty($errors)) {
        if ($categoryId) {
            $stmt = $pdo->prepare("UPDATE categories SET nome = ? WHERE id = ?");
            $stmt->execute([$nome, $categoryId]);
            redirectWithMessage("categories.php", "Categoria atualizada com sucesso.", "success");
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (nome) VALUES (?)");
            $stmt->execute([$nome]);
            redirectWithMessage("categories.php", "Categoria criada com sucesso.", "success");
        }
    } else {
        $category['nome'] = $nome;
    }
}

$pageTitle = $categoryId ? "Editar Categoria" : "Nova Categoria";
require_once __DIR__ . "/includes/admin_header.php";
?>

<h2 class="mb-4"><?php echo $pageTitle; ?></h2>

<?php foreach ($errors as $error): ?>
  <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endforeach; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="post" action="category_form.php<?php echo $categoryId ? '?id=' . $categoryId : ''; ?>">
      <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
      <div class="mb-3">
        <label class="form-label" for="cat-nome">Nome</label>
        <input type="text" id="cat-nome" name="nome" class="form-control" value="<?php echo sanitize($category['nome']); ?>" required>
      </div>
      <button type="submit" class="btn btn-primary">Guardar</button>
      <a href="categories.php" class="btn btn-outline-secondary">Cancelar</a>
    </form>
  </div>
</div>

<?php require_once __DIR__ . "/includes/admin_footer.php"; ?>
