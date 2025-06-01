<?php
session_start();
include 'koneksi.php';

$emailOrUsername = $_POST['email']; // bisa email user atau username admin
$password = $_POST['password'];

// Coba login sebagai user terlebih dahulu
$queryUser = "SELECT * FROM users WHERE email = ?";
$stmtUser = mysqli_prepare($conn, $queryUser);
mysqli_stmt_bind_param($stmtUser, 's', $emailOrUsername);
mysqli_stmt_execute($stmtUser);
$resultUser = mysqli_stmt_get_result($stmtUser);

if ($row = mysqli_fetch_assoc($resultUser)) {
    // Jika ditemukan di tabel user
    if (password_verify($password, $row['password'])) {
        $_SESSION['user_id']     = $row['user_id'];
        $_SESSION['name']        = $row['name'];
        $_SESSION['email']       = $row['email'];
        $_SESSION['phone']       = $row['phone'];
        $_SESSION['address']     = $row['address'];
        $_SESSION['created_at']  = $row['created_at'];

        showAlert('success', 'Login Berhasil', 'Selamat datang kembali, ' . htmlspecialchars($row['name']) . '!', 'index.php');
    } else {
        showAlert('error', 'Login Gagal', 'Password salah!', 'login.php');
    }
} else {
    // Jika tidak ditemukan di tabel user, cek di tabel admin
    $queryAdmin = "SELECT * FROM admin WHERE username = ?";
    $stmtAdmin = mysqli_prepare($conn, $queryAdmin);
    mysqli_stmt_bind_param($stmtAdmin, 's', $emailOrUsername);
    mysqli_stmt_execute($stmtAdmin);
    $resultAdmin = mysqli_stmt_get_result($stmtAdmin);

    if ($admin = mysqli_fetch_assoc($resultAdmin)) {
        if ($password === $admin['password']) {
            $_SESSION['admin_id']   = $admin['admin_id'];
            $_SESSION['username']   = $admin['username'];
            $_SESSION['password']       = $admin['password'];

            showAlert('success', 'Login Admin Berhasil', 'Selamat datang, ' . htmlspecialchars($admin['username']) . '!', 'admin/index.php');
        } else {
            showAlert('error', 'Login Gagal', 'Password salah untuk admin!', 'login.php');
        }
    } else {
        showAlert('error', 'Login Gagal', 'Email atau username tidak ditemukan!', 'login.php');
    }
}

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
