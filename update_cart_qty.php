<?php
// update_cart_qty.php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cart_item_id = $_POST['cart_item_id'] ?? '';
    $qty = $_POST['qty'] ?? 0;
    
    if (empty($cart_item_id) || $qty < 1) {
        echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE cart_items SET qty = ? WHERE cart_item_id = ?");
    $stmt->bind_param("ii", $qty, $cart_item_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Quantity updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update quantity']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>