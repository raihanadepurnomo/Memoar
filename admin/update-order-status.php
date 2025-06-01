<?php
session_start();
require_once '../koneksi.php'; // Adjust the path to your database connection file

// Set response header to JSON
header('Content-Type: application/json');

// Check if user is logged in as admin (adjust this according to your auth system)
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Validate request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get POST data
$order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
$new_status = isset($_POST['new_status']) ? $_POST['new_status'] : '';

// Validate input
if ($order_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid order ID']);
    exit;
}

// Validate new status
$valid_statuses = ['Diproses', 'Pengiriman', 'Selesai'];
if (!in_array($new_status, $valid_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

// Get current order status
$check_query = "SELECT status FROM orders WHERE order_id = ?";
$check_stmt = mysqli_prepare($conn, $check_query);
mysqli_stmt_bind_param($check_stmt, 'i', $order_id);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($check_result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

$current_order = mysqli_fetch_assoc($check_result);
$current_status = $current_order['status'];

// Validate status transition
$valid_transitions = [
    'Diproses' => ['Pengiriman', 'Selesai'],
    'Pengiriman' => ['Selesai'],
    'Selesai' => [] // No transitions allowed from completed status
];

if (!isset($valid_transitions[$current_status]) || !in_array($new_status, $valid_transitions[$current_status])) {
    echo json_encode(['success' => false, 'message' => 'Invalid status transition']);
    exit;
}

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Update order status
    $update_query = "UPDATE orders SET status = ? WHERE order_id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, 'si', $new_status, $order_id);
    
    if (!mysqli_stmt_execute($update_stmt)) {
        throw new Exception('Failed to update order status');
    }

    // Insert status log
    $admin_id = $_SESSION['admin_id'];
    $log_query = "INSERT INTO order_status_log (order_id, status, updated_by_admin) VALUES (?, ?, ?)";
    $log_stmt = mysqli_prepare($conn, $log_query);
    mysqli_stmt_bind_param($log_stmt, 'isi', $order_id, $new_status, $admin_id);
    
    if (!mysqli_stmt_execute($log_stmt)) {
        throw new Exception('Failed to insert status log');
    }

    // Commit transaction
    mysqli_commit($conn);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Order status updated successfully',
        'order_id' => $order_id,
        'new_status' => $new_status
    ]);

} catch (Exception $e) {
    // Rollback transaction
    mysqli_rollback($conn);
    
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

// Close prepared statements
if (isset($check_stmt)) mysqli_stmt_close($check_stmt);
if (isset($update_stmt)) mysqli_stmt_close($update_stmt);
if (isset($log_stmt)) mysqli_stmt_close($log_stmt);

// Close database connection
mysqli_close($conn);
?>