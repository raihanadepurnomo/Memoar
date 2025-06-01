<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Anda harus login']);
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_item_id = intval($_POST['cart_item_id'] ?? 0);
$custom_text = trim($_POST['custom_text'] ?? '');

if ($cart_item_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak valid']);
    exit;
}

// Cek apakah cart_item milik user
$sqlCheck = "
    SELECT ci.cart_item_id, ci.custom_image
    FROM cart_items ci
    JOIN cart c ON ci.cart_id = c.cart_id
    WHERE ci.cart_item_id = ? AND c.user_id = ?
";
$stmt = $conn->prepare($sqlCheck);
$stmt->bind_param("ii", $cart_item_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Item tidak ditemukan']);
    exit;
}

$item = $result->fetch_assoc();
$old_image = $item['custom_image'];

// Upload custom image jika ada
$upload_dir = 'uploads/custom/';
$custom_image_name = $old_image;

if (isset($_FILES['custom_image']) && $_FILES['custom_image']['error'] === UPLOAD_ERR_OK) {
    $tmpName = $_FILES['custom_image']['tmp_name'];
    $fileName = basename($_FILES['custom_image']['name']);
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($fileExt, $allowedExt)) {
        echo json_encode(['status' => 'error', 'message' => 'Format gambar tidak diperbolehkan']);
        exit;
    }

    // Buat nama unik untuk gambar baru
    $newFileName = 'custom_' . $cart_item_id . '_' . time() . '.' . $fileExt;
    $destPath = $upload_dir . $newFileName;

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (move_uploaded_file($tmpName, $destPath)) {
        // Hapus file lama jika ada
        if ($old_image && file_exists($upload_dir . $old_image)) {
            unlink($upload_dir . $old_image);
        }
        $custom_image_name = $newFileName;
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal upload gambar']);
        exit;
    }
}

// Update data di DB
$sqlUpdate = "UPDATE cart_items SET custom_text = ?, custom_image = ? WHERE cart_item_id = ?";
$stmtUpdate = $conn->prepare($sqlUpdate);
$stmtUpdate->bind_param("ssi", $custom_text, $custom_image_name, $cart_item_id);
$stmtUpdate->execute();

$custom_image_url = $custom_image_name ? $upload_dir . $custom_image_name : null;

echo json_encode(['status' => 'success', 'custom_image_url' => $custom_image_url]);
