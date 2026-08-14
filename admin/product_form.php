<?php
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

$productId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$product = ['nome' => '', 'descricao' => '', 'preco' => '', 'imagem' => '', 'stock' => '', 'categoria_id' => ''];
$errors = [];

if ($productId) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$product) {
        header("Location: products.php");
        exit;
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = "Pedido inválido. Tente novamente.";
    }

    $nome = sanitize($_POST['nome'] ?? '');
    $descricao = sanitize($_POST['descricao'] ?? '');
    $preco = (float) str_replace(',', '.', $_POST['preco'] ?? 0);
    $stock = (int) ($_POST['stock'] ?? 0);
    $categoriaId = (int) ($_POST['categoria_id'] ?? 0);
    $imagemAtual = $product['imagem'] ?? '';

    if (empty($nome)) $errors[] = "O nome é obrigatório.";
    if ($preco <= 0) $errors[] = "O preço deve ser maior que zero.";
    if ($stock < 0) $errors[] = "O stock não pode ser negativo.";
    if (empty($categoriaId)) $errors[] = "Selecione uma categoria.";

    if (!empty($_FILES['imagem']['name'])) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($_FILES['imagem']['type'], $allowedTypes)) {
            $errors[] = "A imagem deve ser JPEG, PNG ou WEBP.";
        } else {
            $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $newFileName = uniqid('prod_') . '.' . $ext;
            $uploadPath = __DIR__ . "/../assets/img/" . $newFileName;
            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $uploadPath)) {
                $imagemAtual = "assets/img/" . $newFileName;
            } else {
                $errors[] = "Erro ao carregar a imagem.";
            }
        }
    }

    if (empty($errors)) {
        if ($productId) {
            $stmt = $pdo->prepare("UPDATE products SET nome = ?, descricao = ?, preco = ?, imagem = ?, stock = ?, categoria_id = ? WHERE id = ?");
            $stmt->execute([$nome, $descricao, $preco, $imagemAtual, $stock, $categoriaId, $productId]);
            redirectWithMessage("products.php", "Produto atualizado com sucesso.", "success");
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (nome, descricao, preco, imagem, stock, categoria_id) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nome, $descricao, $preco, $imagemAtual, $stock, $categoriaId]);
            redirectWithMessage("products.php", "Produto criado com sucesso.", "success");
        }
    } else {
        $product = ['nome' => $nome, 'descricao' => $descricao, 'preco' => $preco, 'imagem' => $imagemAtual, 'stock' => $stock, 'categoria_id' => $categoriaId];
    }
}

$pageTitle = $productId ? "Editar Produto" : "Novo Produto";
require_once __DIR__ . "/includes/admin_header.php";
?>

<h2 class="mb-4"><?php echo $pageTitle; ?></h2>

<?php foreach ($errors as $error): ?>
  <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endforeach; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="post" action="product_form.php<?php echo $productId ? '?id=' . $productId : ''; ?>" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
      <div class="mb-3">
        <label class="form-label" for="prod-nome">Nome</label>
        <input type="text" id="prod-nome" name="nome" class="form-control" value="<?php echo sanitize($product['nome']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label" for="prod-descricao">Descrição</label>
        <textarea id="prod-descricao" name="descricao" class="form-control" rows="4"><?php echo sanitize($product['descricao']); ?></textarea>
      </div>
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label" for="prod-preco">Preço (€)</label>
          <input type="text" id="prod-preco" name="preco" class="form-control" value="<?php echo $product['preco']; ?>" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label" for="prod-stock">Stock</label>
          <input type="number" id="prod-stock" name="stock" class="form-control" value="<?php echo $product['stock']; ?>" required>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label" for="prod-categoria">Categoria</label>
          <select id="prod-categoria" name="categoria_id" class="form-select" required>
            <option value="">Selecione</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?php echo $cat['id']; ?>" <?php echo $product['categoria_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo sanitize($cat['nome']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="prod-imagem">Imagem</label>
        <input type="file" id="prod-imagem" name="imagem" class="form-control" accept="image/*">
        <?php if (!empty($product['imagem'])): ?>
          <img src="../<?php echo sanitize($product['imagem']); ?>" width="80" class="mt-2 rounded" alt="Imagem atual de <?php echo sanitize($product['nome']); ?>">
        <?php endif; ?>
      </div>
      <button type="submit" class="btn btn-primary">Guardar</button>
      <a href="products.php" class="btn btn-outline-secondary">Cancelar</a>
    </form>
  </div>
</div>

<?php require_once __DIR__ . "/includes/admin_footer.php"; ?>
