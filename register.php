<?php
require_once __DIR__ . "/includes/functions.php";

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = "Pedido inválido. Tente novamente.";
    }

    $nome = sanitize($_POST['nome'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($nome)) $errors[] = "O nome é obrigatório.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Introduza um email válido.";
    if (strlen($password) < 6) $errors[] = "A password deve ter pelo menos 6 caracteres.";
    if ($password !== $confirmPassword) $errors[] = "As passwords não coincidem.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Já existe uma conta registada com este email.";
        }
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (nome, email, password, tipo_utilizador) VALUES (?, ?, ?, 'cliente')");
        $stmt->execute([$nome, $email, $hashedPassword]);
        redirectWithMessage("login.php", "Registo efetuado com sucesso. Já pode iniciar sessão.", "success");
    }
}

$pageTitle = "Registar";
include __DIR__ . "/includes/header.php";
?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-4 text-center">Criar Conta</h3>

        <?php foreach ($errors as $error): ?>
          <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endforeach; ?>

        <form method="post" action="register.php" novalidate>
          <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
          <div class="mb-3">
            <label class="form-label" for="reg-nome">Nome</label>
            <input type="text" id="reg-nome" name="nome" class="form-control" value="<?php echo isset($nome) ? $nome : ''; ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label" for="reg-email">Email</label>
            <input type="email" id="reg-email" name="email" class="form-control" value="<?php echo isset($email) ? $email : ''; ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label" for="reg-password">Password</label>
            <input type="password" id="reg-password" name="password" class="form-control" required minlength="6">
          </div>
          <div class="mb-3">
            <label class="form-label" for="reg-confirm-password">Confirmar Password</label>
            <input type="password" id="reg-confirm-password" name="confirm_password" class="form-control" required minlength="6">
          </div>
          <button type="submit" class="btn btn-primary w-100">Registar</button>
        </form>
        <p class="text-center mt-3 mb-0">Já tem conta? <a href="login.php">Entrar</a></p>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
