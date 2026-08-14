<?php
require_once __DIR__ . "/includes/functions.php";
requireLogin();

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = "Pedido inválido. Tente novamente.";
    }

    $nome = sanitize($_POST['nome'] ?? '');
    $morada = sanitize($_POST['morada'] ?? '');
    $telefone = sanitize($_POST['telefone'] ?? '');
    $passwordAtual = $_POST['password_atual'] ?? '';
    $novaPassword = $_POST['nova_password'] ?? '';
    $confirmarPassword = $_POST['confirmar_password'] ?? '';

    if (empty($nome)) $errors[] = "O nome é obrigatório.";

    $quererAlterarPassword = !empty($passwordAtual) || !empty($novaPassword) || !empty($confirmarPassword);

    if ($quererAlterarPassword) {
        if (empty($passwordAtual) || !password_verify($passwordAtual, $user['password'])) {
            $errors[] = "A password atual está incorreta.";
        }
        if (strlen($novaPassword) < 6) {
            $errors[] = "A nova password deve ter pelo menos 6 caracteres.";
        }
        if ($novaPassword !== $confirmarPassword) {
            $errors[] = "A confirmação da nova password não coincide.";
        }
    }

    if (empty($errors)) {
        if ($quererAlterarPassword) {
            $hashedPassword = password_hash($novaPassword, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET nome = ?, morada = ?, telefone = ?, password = ? WHERE id = ?");
            $stmt->execute([$nome, $morada, $telefone, $hashedPassword, $_SESSION['user_id']]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET nome = ?, morada = ?, telefone = ? WHERE id = ?");
            $stmt->execute([$nome, $morada, $telefone, $_SESSION['user_id']]);
        }

        $_SESSION['nome'] = $nome;
        redirectWithMessage("profile.php", "Perfil atualizado com sucesso.", "success");
    }
}

$pageTitle = "O Meu Perfil";
include __DIR__ . "/includes/header.php";
?>

<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-4">O Meu Perfil</h3>

        <?php foreach ($errors as $error): ?>
          <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endforeach; ?>

        <form method="post" action="profile.php">
          <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
          <div class="mb-3">
            <label class="form-label" for="profile-nome">Nome</label>
            <input type="text" id="profile-nome" name="nome" class="form-control" value="<?php echo sanitize($user['nome']); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label" for="profile-email">Email</label>
            <input type="email" id="profile-email" class="form-control" value="<?php echo sanitize($user['email']); ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label" for="profile-morada">Morada</label>
            <textarea id="profile-morada" name="morada" class="form-control" rows="2"><?php echo sanitize($user['morada'] ?? ''); ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label" for="profile-telefone">Telefone</label>
            <input type="text" id="profile-telefone" name="telefone" class="form-control" value="<?php echo sanitize($user['telefone'] ?? ''); ?>">
          </div>

          <hr class="my-4">
          <h6>Alterar Password <small class="text-muted">(preencha só se quiser mudar a password)</small></h6>

          <div class="mb-3">
            <label class="form-label" for="profile-password-atual">Password Atual</label>
            <input type="password" id="profile-password-atual" name="password_atual" class="form-control" autocomplete="current-password">
          </div>
          <div class="mb-3">
            <label class="form-label" for="profile-nova-password">Nova Password</label>
            <input type="password" id="profile-nova-password" name="nova_password" class="form-control" minlength="6" autocomplete="new-password">
          </div>
          <div class="mb-3">
            <label class="form-label" for="profile-confirmar-password">Confirmar Nova Password</label>
            <input type="password" id="profile-confirmar-password" name="confirmar_password" class="form-control" minlength="6" autocomplete="new-password">
          </div>

          <button type="submit" class="btn btn-primary">Guardar Alterações</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
