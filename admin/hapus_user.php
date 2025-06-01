<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $delete = mysqli_query($conn, "DELETE FROM users WHERE user_id = '$id'");

    if ($delete) {
        header("Location: pengguna.php?status=deleted");
    } else {
        header("Location: pengguna.php?status=error");
    }
}
?>
