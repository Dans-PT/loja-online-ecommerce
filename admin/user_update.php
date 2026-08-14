<?php
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCsrfToken($_POST['csrf_token'] ?? '')) {
    redirectWithMessage("users.php", "Pedido inválido.", "danger");
}

$userId = (int) ($_POST['user_id'] ?? 0);
$tipo = $_POST['tipo_utilizador'] ?? '';

if ($userId === (int) $_SESSION['user_id']) {
    redirectWithMessage("users.php", "Não pode alterar o seu próprio tipo de utilizador.", "danger");
}

if (!in_array($tipo, ['cliente', 'admin'])) {
    redirectWithMessage("users.php", "Tipo de utilizador inválido.", "danger");
}

$stmt = $pdo->prepare("UPDATE users SET tipo_utilizador = ? WHERE id = ?");
$stmt->execute([$tipo, $userId]);

redirectWithMessage("users.php", "Utilizador atualizado com sucesso.", "success");
