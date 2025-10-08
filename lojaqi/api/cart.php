<?php
require_once __DIR__ . '/../src/models/Cart.php';
require_once __DIR__ . '/../src/models/CartItem.php';
require_once __DIR__ . '/../src/models/Product.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? null;

$cartModel = new Cart();
$cartItemModel = new CartItem();
$productModel = new Product();

// Helper to get or create a cart for a session (symbolic)
session_start();
$cart_id = $_SESSION['cart_id'] ?? null;
if (!$cart_id) {
    $cart_id = $cartModel->create(null);
    $_SESSION['cart_id'] = $cart_id;
}

try {
    if ($method === 'GET' && $action === 'items') {
        $items = $cartItemModel->getByCart($cart_id);
        echo json_encode(['success' => true, 'items' => $items]);
        exit;
    }

    if ($method === 'POST' && $action === 'add') {
        $data = json_decode(file_get_contents('php://input'), true);
        $product_id = $data['product_id'] ?? null;
        $quantity = $data['quantity'] ?? 1;

        $product = $productModel->find($product_id);
        if (!$product) throw new Exception('Produto não encontrado');

        $price = $product['price'];
        $result = $cartItemModel->add($cart_id, $product_id, $quantity, $price);
        if ($result === 'updated') {
            echo json_encode(['success' => true, 'action' => 'updated', 'message' => 'Quantidade atualizada']);
        } elseif ($result === 'inserted') {
            echo json_encode(['success' => true, 'action' => 'inserted', 'message' => 'Produto adicionado ao carrinho']);
        } else {
            echo json_encode(['success' => false, 'action' => null]);
        }
        exit;
    }

    if ($method === 'PUT' && $action === 'update') {
        parse_str(file_get_contents('php://input'), $putVars);
        $id = $putVars['id'] ?? null;
        $quantity = $putVars['quantity'] ?? null;
        if (!$id || !$quantity) throw new Exception('Missing params');
        $ok = $cartItemModel->update($id, $quantity);
        echo json_encode(['success' => $ok]);
        exit;
    }

    if ($method === 'DELETE' && $action === 'delete') {
        parse_str(file_get_contents('php://input'), $delVars);
        $id = $delVars['id'] ?? null;
        if (!$id) throw new Exception('Missing id');
        $ok = $cartItemModel->delete($id);
        echo json_encode(['success' => $ok]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Action not found']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
