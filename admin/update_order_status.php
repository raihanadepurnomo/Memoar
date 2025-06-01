<?php
// Start output buffering untuk mencegah output yang tidak diinginkan
ob_start();

// Disable error reporting ke browser untuk mencegah HTML error
ini_set('display_errors', 0);
error_reporting(E_ALL);

session_start();

// Clear any previous output
if (ob_get_length()) {
    ob_clean();
}

// Set header untuk JSON response
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');

// Include koneksi dengan error handling
try {
    if (!file_exists('../koneksi.php')) {
        throw new Exception('File koneksi.php tidak ditemukan');
    }
    
    // Capture any output from include
    ob_start();
    include '../koneksi.php';
    $include_output = ob_get_clean();
    
    // Log jika ada output dari include
    if (!empty(trim($include_output))) {
        error_log("Warning: koneksi.php produced output: " . $include_output);
    }
    
} catch (Exception $e) {
    // Clean output buffer dan kirim error JSON
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $e->getMessage(),
        'error_code' => 'DB_CONNECTION_ERROR'
    ]);
    exit();
}

// Fungsi untuk log error
function logError($message, $error = null) {
    $log_message = date('Y-m-d H:i:s') . " - " . $message;
    if ($error) {
        $log_message .= " - " . $error;
    }
    error_log($log_message . "\n", 3, __DIR__ . '/error.log');
}

try {
    // Cek apakah admin sudah login
    if (!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false, 
            'message' => 'Sesi admin tidak valid. Silakan login kembali.',
            'error_code' => 'SESSION_INVALID'
        ]);
        exit();
    }

    // Cek apakah request method adalah POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'success' => false, 
            'message' => 'Method tidak diizinkan. Gunakan POST method.',
            'error_code' => 'METHOD_NOT_ALLOWED'
        ]);
        exit();
    }

    // Cek koneksi database dengan pengecekan yang lebih detail
    if (!isset($conn)) {
        throw new Exception('Variabel koneksi tidak terdefinisi. Periksa file koneksi.php');
    }
    
    if (!$conn || mysqli_connect_errno()) {
        $error_msg = mysqli_connect_error() ?: 'Koneksi database tidak tersedia';
        throw new Exception('Koneksi database gagal: ' . $error_msg);
    }
    
    // Test koneksi dengan query sederhana
    if (!mysqli_ping($conn)) {
        throw new Exception('Koneksi database terputus: ' . mysqli_error($conn));
    }

    // Ambil data dari POST dengan validasi - FIXED: Replace deprecated FILTER_SANITIZE_STRING
    $order_id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
    $status_raw = filter_input(INPUT_POST, 'status', FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH);
    $status = htmlspecialchars(trim($status_raw ?? ''), ENT_QUOTES, 'UTF-8');
    
    // Validasi dan ambil admin_id dari session dengan pengecekan lebih ketat
    if (!isset($_SESSION['admin_id'])) {
        throw new Exception('Admin ID tidak ditemukan dalam session');
    }
    
    $admin_id = $_SESSION['admin_id'];
    
    // Validasi admin_id harus berupa integer
    if (!is_numeric($admin_id) || (int)$admin_id <= 0) {
        throw new Exception('Admin ID tidak valid: ' . var_export($admin_id, true));
    }
    
    $admin_id = (int)$admin_id;
    
    // Log untuk debugging
    error_log("DEBUG: Admin ID from session: " . $admin_id . " (type: " . gettype($admin_id) . ")");

    // Validasi input order_id
    if ($order_id === false || $order_id === null || $order_id <= 0) {
        echo json_encode([
            'success' => false, 
            'message' => 'Order ID tidak valid atau tidak ditemukan',
            'error_code' => 'INVALID_ORDER_ID'
        ]);
        exit();
    }

    // Validasi status
    $allowed_statuses = ['Diproses', 'Ditolak'];
    if (empty($status) || !in_array($status, $allowed_statuses)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Status tidak valid. Hanya boleh "Diproses" atau "Ditolak"',
            'error_code' => 'INVALID_STATUS',
            'allowed_statuses' => $allowed_statuses
        ]);
        exit();
    }

    // Set autocommit false untuk transaction
    mysqli_autocommit($conn, false);

    // Cek apakah order ada dan statusnya masih "Menunggu Konfirmasi Penjual"
    $check_query = "SELECT order_id, status, user_id, total_price FROM orders WHERE order_id = ? AND status = 'Menunggu Konfirmasi Penjual'";
    $check_stmt = mysqli_prepare($conn, $check_query);
    
    if (!$check_stmt) {
        throw new Exception('Gagal menyiapkan query check: ' . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($check_stmt, "i", $order_id);
    
    if (!mysqli_stmt_execute($check_stmt)) {
        throw new Exception('Gagal menjalankan query check: ' . mysqli_stmt_error($check_stmt));
    }
    
    $check_result = mysqli_stmt_get_result($check_stmt);
    
    if (mysqli_num_rows($check_result) == 0) {
        mysqli_stmt_close($check_stmt);
        mysqli_rollback($conn);
        
        // Cek apakah order ada dengan status lain
        $check_any_query = "SELECT order_id, status FROM orders WHERE order_id = ?";
        $check_any_stmt = mysqli_prepare($conn, $check_any_query);
        mysqli_stmt_bind_param($check_any_stmt, "i", $order_id);
        mysqli_stmt_execute($check_any_stmt);
        $check_any_result = mysqli_stmt_get_result($check_any_stmt);
        
        if (mysqli_num_rows($check_any_result) > 0) {
            $existing_order = mysqli_fetch_assoc($check_any_result);
            echo json_encode([
                'success' => false, 
                'message' => 'Pesanan sudah diproses sebelumnya dengan status: ' . $existing_order['status'],
                'error_code' => 'ORDER_ALREADY_PROCESSED',
                'current_status' => $existing_order['status']
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'message' => 'Pesanan tidak ditemukan',
                'error_code' => 'ORDER_NOT_FOUND'
            ]);
        }
        
        mysqli_stmt_close($check_any_stmt);
        exit();
    }
    
    $order_data = mysqli_fetch_assoc($check_result);
    mysqli_stmt_close($check_stmt);
    
    // FIXED: Update status order tanpa updated_at column
    $update_query = "UPDATE orders SET status = ? WHERE order_id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    
    if (!$update_stmt) {
        throw new Exception('Gagal menyiapkan query update: ' . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($update_stmt, "si", $status, $order_id);
    
    if (!mysqli_stmt_execute($update_stmt)) {
        throw new Exception('Gagal mengupdate status pesanan: ' . mysqli_stmt_error($update_stmt));
    }
    
    $affected_rows = mysqli_stmt_affected_rows($update_stmt);
    mysqli_stmt_close($update_stmt);
    
    if ($affected_rows == 0) {
        throw new Exception('Tidak ada data yang diupdate. Pesanan mungkin sudah berubah status.');
    }
    
    // Insert ke order_status_log - FIXED: sesuaikan dengan struktur tabel yang benar
    $log_query = "INSERT INTO order_status_log (order_id, status, updated_at, updated_by_admin) VALUES (?, ?, NOW(), ?)";
    $log_stmt = mysqli_prepare($conn, $log_query);
    
    if (!$log_stmt) {
        throw new Exception('Gagal menyiapkan query log: ' . mysqli_error($conn));
    }
    
    // Debug: log nilai sebelum binding
    error_log("DEBUG before binding - order_id: $order_id, status: $status, admin_id: $admin_id");
    
    mysqli_stmt_bind_param($log_stmt, "isi", $order_id, $status, $admin_id);
    
    if (!mysqli_stmt_execute($log_stmt)) {
        throw new Exception('Gagal menyimpan log status: ' . mysqli_stmt_error($log_stmt));
    }
    
    mysqli_stmt_close($log_stmt);
    
    // Commit transaction
    if (!mysqli_commit($conn)) {
        throw new Exception('Gagal commit transaction: ' . mysqli_error($conn));
    }
    
    // Response sukses
    $response = [
        'success' => true, 
        'message' => 'Status pesanan berhasil diubah menjadi "' . $status . '"',
        'data' => [
            'order_id' => $order_id,
            'previous_status' => 'Menunggu Konfirmasi Penjual',
            'new_status' => $status,
            'updated_by' => $admin_id,
            'updated_at' => date('Y-m-d H:i:s'),
            'user_id' => $order_data['user_id'],
            'total_price' => $order_data['total_price']
        ]
    ];
    
    // Log aktivitas sukses ke file, bukan output
    error_log("SUCCESS: Order status updated - Order ID: {$order_id}, Status: {$status}, Admin: {$admin_id}");
    
    // Clear output buffer dan kirim response bersih
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    // Rollback transaction jika terjadi error
    if (isset($conn) && $conn) {
        @mysqli_rollback($conn);
    }
    
    // Log error ke file dengan informasi lebih detail
    $error_message = "Error updating order status: " . $e->getMessage() . 
                    " | File: " . $e->getFile() . 
                    " | Line: " . $e->getLine();
    
    // Tambahkan info POST data untuk debugging
    $post_data = [
        'order_id' => $_POST['order_id'] ?? 'not_set',
        'status' => $_POST['status'] ?? 'not_set'
    ];
    $error_message .= " | POST data: " . json_encode($post_data);
    
    // Tambahkan info session untuk debugging
    $session_info = [
        'admin_id' => $_SESSION['admin_id'] ?? 'not_set',
        'session_keys' => array_keys($_SESSION ?? [])
    ];
    $error_message .= " | Session info: " . json_encode($session_info);
    
    error_log($error_message);
    
    // Clear output buffer jika ada
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    // Response error JSON yang bersih dengan info lebih detail untuk debugging
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.',
        'error_code' => 'SYSTEM_ERROR',
        'timestamp' => date('Y-m-d H:i:s'),
        'debug_info' => [
            'file' => basename($e->getFile()),
            'line' => $e->getLine(),
            'error_message' => $e->getMessage(),
            'post_data' => $post_data,
            'session_admin_id' => $_SESSION['admin_id'] ?? 'not_set'
        ]
    ], JSON_UNESCAPED_UNICODE);
    
} finally {
    // Cleanup: tutup statement dan koneksi
    if (isset($check_stmt) && $check_stmt) {
        @mysqli_stmt_close($check_stmt);
    }
    if (isset($update_stmt) && $update_stmt) {
        @mysqli_stmt_close($update_stmt);
    }
    if (isset($log_stmt) && $log_stmt) {
        @mysqli_stmt_close($log_stmt);
    }
    if (isset($conn) && $conn) {
        @mysqli_close($conn);
    }
    
    // End output buffering dan flush
    if (ob_get_level()) {
        ob_end_flush();
    }
}
?>