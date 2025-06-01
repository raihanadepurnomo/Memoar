<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['user_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $update = mysqli_query($conn, "UPDATE users SET 
        name = '$name',
        email = '$email',
        phone = '$phone',
        address = '$address'
        WHERE user_id = '$id'
    ");

    if ($update) {
        header("Location: pengguna.php?status=success");
    } else {
        header("Location: pengguna.php?status=error");
    }
}
?>
