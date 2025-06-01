<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['cart_item_id']) || !isset($_POST['action'])) {
    http_response_code(400);
    echo "Invalid request";
    exit;
}

$userId = $_SESSION['user_id'];
$cartItemId = (int)$_POST['cart_item_id'];
$action = $_POST['action'];

// Validasi item milik user
$stmt = $conn->prepare("
    SELECT ci.qty, ci.product_id, p.qty AS stock
    FROM cart_items ci
    JOIN cart c ON ci.cart_id = c.cart_id
    JOIN products p ON ci.product_id = p.product_id
    WHERE ci.cart_item_id = ? AND c.user_id = ?
");
$stmt->bind_param("ii", $cartItemId, $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo "Item not found";
    exit;
}

$row = $result->fetch_assoc();
$currentQty = $row['qty'];
$stock = $row['stock'];

if ($action === 'increase' && $currentQty < $stock) {
    $stmt = $conn->prepare("UPDATE cart_items SET qty = qty + 1 WHERE cart_item_id = ?");
    $stmt->bind_param("i", $cartItemId);
    $stmt->execute();
} elseif ($action === 'decrease') {
    if ($currentQty > 1) {
        $stmt = $conn->prepare("UPDATE cart_items SET qty = qty - 1 WHERE cart_item_id = ?");
        $stmt->bind_param("i", $cartItemId);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("DELETE FROM cart_items WHERE cart_item_id = ?");
        $stmt->bind_param("i", $cartItemId);
        $stmt->execute();
    }
}

http_response_code(200);
echo "Updated";
