<?php
require_once __DIR__ . "/includes/functions.php";

header("Content-Type: application/json");

if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Sessão inválida. Recarregue a página e tente novamente.']);
    exit;
}

$action = $_POST['action'] ?? '';
$productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
$quantidade = isset($_POST['quantidade']) ? (int) $_POST['quantidade'] : 1;

if (!in_array($action, ['add', 'update', 'remove'])) {
    echo json_encode(['success' => false, 'message' => 'Ação inválida.']);
    exit;
}

$stmt = $pdo->prepare("SELECT id, nome, preco, stock FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product && $action !== 'remove') {
    echo json_encode(['success' => false, 'message' => 'Produto não encontrado.']);
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

switch ($action) {
    case 'add':
        if ($product['stock'] < 1) {
            echo json_encode(['success' => false, 'message' => 'Produto sem stock.']);
            exit;
        }
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantidade'] += 1;
        } else {
            $_SESSION['cart'][$productId] = ['quantidade' => 1];
        }
        break;

    case 'update':
        if ($quantidade > $product['stock']) {
            echo json_encode(['success' => false, 'message' => 'Quantidade acima do stock disponível.']);
            exit;
        }
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantidade'] = max(1, $quantidade);
        }
        break;

    case 'remove':
        unset($_SESSION['cart'][$productId]);
        break;
}

$subtotal = ($product && isset($_SESSION['cart'][$productId]))
    ? $product['preco'] * $_SESSION['cart'][$productId]['quantidade']
    : 0;

echo json_encode([
    'success' => true,
    'cartCount' => getCartCount(),
    'cartTotal' => formatPrice(getCartTotal($pdo)),
    'subtotal' => formatPrice($subtotal)
]);
