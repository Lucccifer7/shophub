<?php
// ajax/add_to_cart.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to add items to cart.']);
    exit();
}

$data       = json_decode(file_get_contents('php://input'), true);
$product_id = (int)($data['product_id'] ?? 0);
$quantity   = max(1, (int)($data['quantity'] ?? 1));
$uid        = $_SESSION['user_id'];

// Check product exists and has stock
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$product_id AND is_active=1"));

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found.']);
    exit();
}

if ($product['stock'] < $quantity) {
    echo json_encode(['success' => false, 'message' => 'Not enough stock available.']);
    exit();
}

// Add or update cart
$existing = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM cart WHERE user_id=$uid AND product_id=$product_id"));

if ($existing) {
    $new_qty = min($existing['quantity'] + $quantity, $product['stock']);
    mysqli_query($conn, "UPDATE cart SET quantity=$new_qty WHERE user_id=$uid AND product_id=$product_id");
} else {
    mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($uid, $product_id, $quantity)");
}

echo json_encode(['success' => true, 'message' => 'Added to cart!']);
?>
