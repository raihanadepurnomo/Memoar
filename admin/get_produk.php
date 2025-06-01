<?php
include '../koneksi.php';
$id = $_GET['product_id'];
$query = mysqli_query($conn, "SELECT * FROM products WHERE product_id = $id");
echo json_encode(mysqli_fetch_assoc($query));
?>
