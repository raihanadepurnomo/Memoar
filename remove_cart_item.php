<?php
// remove_cart_item.php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cart_item_id = $_POST['cart_item_id'] ?? '';
    
    if (empty($cart_item_id)) {
        echo json_encode(['success' => false, 'message' => 'Cart item ID is required']);
        exit;
    }
    
    try {
        // Get preview image and custom image before deleting
        $stmt = $conn->prepare("SELECT preview_image, custom_image FROM cart_items WHERE cart_item_id = ?");
        $stmt->bind_param("i", $cart_item_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            // Delete preview image file
            if (!empty($row['preview_image'])) {
                $preview_path = 'images/custom-candles/' . $row['preview_image'];
                if (file_exists($preview_path)) {
                    unlink($preview_path);
                }
            }
            
            // Delete custom image file
            if (!empty($row['custom_image'])) {
                $custom_path = 'uploads/custom/' . $row['custom_image'];
                if (file_exists($custom_path)) {
                    unlink($custom_path);
                }
            }
        }
        
        // Delete from database
        $delete_stmt = $conn->prepare("DELETE FROM cart_items WHERE cart_item_id = ?");
        $delete_stmt->bind_param("i", $cart_item_id);
        
        if ($delete_stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Item removed successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove item']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>