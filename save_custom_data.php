<?php
// File: save_custom_data.php
include 'koneksi.php';

header('Content-Type: application/json');

if ($_POST['cart_item_id']) {
    $cart_item_id = intval($_POST['cart_item_id']);
    $custom_text = $_POST['custom_text'] ?? '';
    
    $custom_image_filename = null;
    
    // Handle file upload
    if (isset($_FILES['custom_image']) && $_FILES['custom_image']['error'] == 0) {
        $upload_dir = 'uploads/custom/';
        
        // Create directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['custom_image']['name'], PATHINFO_EXTENSION);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array(strtolower($file_extension), $allowed_extensions)) {
            $custom_image_filename = 'custom_' . $cart_item_id . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $custom_image_filename;
            
            if (!move_uploaded_file($_FILES['custom_image']['tmp_name'], $upload_path)) {
                echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
                exit;
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid file format']);
            exit;
        }
    }
    
    // Update database
    if ($custom_image_filename) {
        $sql = "UPDATE cart_items SET custom_text = ?, custom_image = ? WHERE cart_item_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $custom_text, $custom_image_filename, $cart_item_id);
    } else {
        $sql = "UPDATE cart_items SET custom_text = ? WHERE cart_item_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $custom_text, $cart_item_id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Custom data saved successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Missing cart_item_id']);
}
?>