<?php
// api/cart.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Cart.php';

header('Content-Type: application/json');

if (!Database::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$cartModel = new Cart();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $cart = $cartModel->getCart();
    echo json_encode($cart);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $cartData = $input['cart'] ?? [];
    
    // Xóa giỏ cũ và thêm lại
    $cartModel->clearCart();
    foreach ($cartData as $product_id => $item) {
        if ($item['quantity'] > 0) {
            $cartModel->addItem($product_id, $item['quantity']);
        }
    }
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);