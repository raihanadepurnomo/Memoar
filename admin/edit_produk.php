<?php
include '../koneksi.php';

$id = $_POST['product_id'];
$name = $_POST['name'];
$description = $_POST['description'];
$qty = $_POST['qty'];
$price = $_POST['price'];

$is_seasonal = isset($_POST['is_seasonal']) ? 1 : 0;
$seasonal_theme = isset($_POST['seasonal_theme']) ? $_POST['seasonal_theme'] : null;
$seasonal_start = isset($_POST['seasonal_start']) ? $_POST['seasonal_start'] : null;
$seasonal_end = isset($_POST['seasonal_end']) ? $_POST['seasonal_end'] : null;

$image = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $targetDir = "assets/products/";
    $image = $targetDir . time() . '_' . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $image);
    $imageQuery = ", image = '$image'";
} else {
    $imageQuery = "";
}

$query = "
    UPDATE products 
    SET 
        name='$name', 
        description='$description', 
        qty='$qty', 
        price='$price',
        is_seasonal='$is_seasonal',
        seasonal_theme=" . ($seasonal_theme ? "'$seasonal_theme'" : "NULL") . ",
        seasonal_start=" . ($seasonal_start ? "'$seasonal_start'" : "NULL") . ",
        seasonal_end=" . ($seasonal_end ? "'$seasonal_end'" : "NULL") . "
        $imageQuery 
    WHERE product_id=$id
";

if (mysqli_query($conn, $query)) {
    echo "success";
} else {
    http_response_code(500);
    echo "error: " . mysqli_error($conn);
}
?>
