<?php
include '../koneksi.php';
date_default_timezone_set('Asia/Jakarta');

$name = $_POST['name'];
$description = $_POST['description'];
$qty = $_POST['qty'];
$price = $_POST['price'];
$is_seasonal = $_POST['is_seasonal'];
$theme = $_POST['seasonal_theme'] ?? null;
$start = $_POST['seasonal_start'] ?? null;
$end = $_POST['seasonal_end'] ?? null;
$created_at = date('Y-m-d H:i:s');

$imageName = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $targetDir = "assets/products/";
    $originalName = time() . '_' . basename($_FILES["image"]["name"]);
    $imagePath = $targetDir . $originalName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath)) {
        $imageName = $imagePath; // Simpan path lengkap ke database
    }
}

$query = "INSERT INTO products 
    (name, description, qty, price, is_seasonal, seasonal_theme, seasonal_start, seasonal_end, image, created_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);
// 'ssdisssss' menjadi 'ssidssssss'
mysqli_stmt_bind_param($stmt, 'ssidssssss', 
    $name, $description, $qty, $price, $is_seasonal, 
    $theme, $start, $end, $imageName, $created_at);

if (mysqli_stmt_execute($stmt)) {
    echo "success";
} else {
    http_response_code(500);
    echo "error";
}
?>