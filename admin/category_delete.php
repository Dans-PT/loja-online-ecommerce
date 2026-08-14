<?php
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCsrfToken($_POST['csrf_token'] ?? '')) {
    redirectWithMessage("categories.php", "Pedido inválido.", "danger");
}

$categoryId = isset($_POST['id']) ? (int) $_POST['id'] : 0;

$stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE categoria_id = ?");
$stmt->execute([$categoryId]);
$count = $stmt->fetchColumn();

if ($count > 0) {
    redirectWithMessage("categories.php", "Não é possível eliminar: existem produtos associados a esta categoria.", "danger");
}

$stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
$stmt->execute([$categoryId]);

redirectWithMessage("categories.php", "Categoria eliminada com sucesso.", "success");
