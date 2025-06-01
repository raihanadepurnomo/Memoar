<?php
include 'koneksi.php';
date_default_timezone_set('Asia/Jakarta');

$name     = $_POST['name'];
$email    = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$phone    = $_POST['phone'] ?? '';
$address  = $_POST['address'] ?? '';
$created  = date('Y-m-d H:i:s');

// Cek email sudah terdaftar
$cek = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
if (mysqli_num_rows($cek) > 0) {
    showAlert('error', 'Registrasi Gagal', 'Email sudah terdaftar!', 'registration.php');
    exit;
}

// Insert user baru
$query = "INSERT INTO users (name, email, password, phone, address, created_at) VALUES ('$name', '$email', '$password', '$phone', '$address', '$created')";
if (mysqli_query($conn, $query)) {
    showAlert('success', 'Registrasi Berhasil', 'Silakan login dengan akun Anda', 'login.php');
} else {
    showAlert('error', 'Registrasi Gagal', 'Terjadi kesalahan saat menyimpan data', 'registration.php');
}

// Fungsi reusable untuk menampilkan SweetAlert
function showAlert($icon, $title, $text, $redirect) {
    echo "
    <html>
    <head><script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script></head>
    <body>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: '$icon',
                title: '$title',
                text: '$text',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '$redirect';
            });
        });
    </script>
    </body>
    </html>";
    exit;
}
?>
