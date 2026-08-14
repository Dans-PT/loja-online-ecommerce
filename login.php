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

    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errors[] = "Preencha o email e a password.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nome'] = $user['nome'];
            $_SESSION['tipo_utilizador'] = $user['tipo_utilizador'];

            if ($user['tipo_utilizador'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $errors[] = "Email ou password incorretos.";
        }
    }
}

$pageTitle = "Entrar";
include __DIR__ . "/includes/header.php";
?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-4 text-center">Iniciar Sessão</h3>

        <?php foreach ($errors as $error): ?>
          <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endforeach; ?>

        <form method="post" action="login.php" novalidate>
          <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
          <div class="mb-3">
            <label class="form-label" for="login-email">Email</label>
            <input type="email" id="login-email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label" for="login-password">Password</label>
            <input type="password" id="login-password" name="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>
        <p class="text-center mt-3 mb-0">Ainda não tem conta? <a href="register.php">Registar</a></p>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
