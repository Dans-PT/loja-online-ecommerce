<?php
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCsrfToken($_POST['csrf_token'] ?? '')) {
    redirectWithMessage("products.php", "Pedido inválido.", "danger");
}

$productId = isset($_POST['id']) ? (int) $_POST['id'] : 0;

$stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$productId]);

redirectWithMessage("products.php", "Produto eliminado com sucesso.", "success");
