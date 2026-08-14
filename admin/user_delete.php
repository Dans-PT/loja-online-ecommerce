<?php
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCsrfToken($_POST['csrf_token'] ?? '')) {
    redirectWithMessage("users.php", "Pedido inválido.", "danger");
}

$userId = (int) ($_POST['user_id'] ?? 0);

if ($userId === (int) $_SESSION['user_id']) {
    redirectWithMessage("users.php", "Não pode eliminar a sua própria conta.", "danger");
}

$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$userId]);

redirectWithMessage("users.php", "Utilizador eliminado com sucesso.", "success");
