<?php
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

$estadosValidos = ['pendente', 'processamento', 'enviado', 'entregue', 'cancelado'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validateCsrfToken($_POST['csrf_token'] ?? '')) {
    $orderId = (int) ($_POST['order_id'] ?? 0);
    $estado = $_POST['estado'] ?? '';

    if (in_array($estado, $estadosValidos)) {
        $stmt = $pdo->prepare("UPDATE orders SET estado = ? WHERE id = ?");
        $stmt->execute([$estado, $orderId]);
        redirectWithMessage("orders.php", "Estado da encomenda #$orderId atualizado.", "success");
    }
}

redirectWithMessage("orders.php", "Não foi possível atualizar a encomenda.", "danger");
