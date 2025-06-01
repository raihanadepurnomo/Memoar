<?php
include 'koneksi.php';
session_start();

header('Content-Type: application/json');

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Anda belum login.']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Validasi input POST
$required_fields = ['cart_id', 'subtotal', 'ongkir', 'total'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field])) {
        echo json_encode(['success' => false, 'message' => "Field $field tidak ditemukan."]);
        exit();
    }
}

$cart_id = $_POST['cart_id'];
$subtotal = $_POST['subtotal'];
$ongkir = $_POST['ongkir'];
$total = $_POST['total'];

// Ambil isi cart
$query = "
    SELECT ci.*, p.price, p.qty AS stock
    FROM cart_items ci
    JOIN products p ON ci.product_id = p.product_id
    WHERE ci.cart_id = '$cart_id'
";
$result = mysqli_query($conn, $query);
if (!$result) {
    echo json_encode(['success' => false, 'message' => 'Gagal mengambil isi keranjang.']);
    exit();
}

$cart_items = [];
$recalculated_total = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $item_total = $row['item_price'] * $row['qty'];
    $recalculated_total += $item_total;
    $cart_items[] = $row;

    if ($row['qty'] > $row['stock']) {
        echo json_encode(['success' => false, 'message' => 'Stok tidak cukup untuk produk: ' . $row['product_id']]);
        exit();
    }
}

$recalculated_total += $ongkir;

if ((float)$total !== (float)$recalculated_total) {
    echo json_encode(['success' => false, 'message' => 'Total pembayaran tidak valid.']);
    exit();
}

// Transaksi dimulai
mysqli_begin_transaction($conn);

try {
    $order_query = "
        INSERT INTO orders (user_id, total_price)
        VALUES ('$user_id', '$total')
    ";
    if (!mysqli_query($conn, $order_query)) {
        throw new Exception("Gagal membuat pesanan.");
    }

    $order_id = mysqli_insert_id($conn);

    foreach ($cart_items as $item) {
        $product_id = $item['product_id'];
        $qty = $item['qty'];
        $item_price = $item['item_price'];
        $custom_text = mysqli_real_escape_string($conn, $item['custom_text']);
        $custom_image = mysqli_real_escape_string($conn, $item['custom_image']);
        $preview_image = mysqli_real_escape_string($conn, $item['preview_image']);

        $item_query = "
            INSERT INTO order_items (order_id, product_id, custom_text, custom_image, preview_image, qty, item_price)
            VALUES ('$order_id', '$product_id', '$custom_text', '$custom_image', '$preview_image', '$qty', '$item_price')
        ";
        if (!mysqli_query($conn, $item_query)) {
            throw new Exception("Gagal menyimpan item pesanan.");
        }

        $update_stock = "
            UPDATE products 
            SET qty = qty - $qty 
            WHERE product_id = $product_id AND qty >= $qty
        ";
        if (!mysqli_query($conn, $update_stock) || mysqli_affected_rows($conn) == 0) {
            throw new Exception("Stok tidak cukup untuk produk ID $product_id.");
        }
    }

    // Hapus keranjang
    mysqli_query($conn, "DELETE FROM cart_items WHERE cart_id = '$cart_id'");
    mysqli_query($conn, "DELETE FROM cart WHERE cart_id = '$cart_id'");

    mysqli_commit($conn);
    echo json_encode([
        'success' => true,
        'message' => 'Pesanan berhasil dibuat.',
        'order_id' => $order_id
    ]);
    exit();

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode([
        'success' => false,
        'message' => 'Transaksi gagal: ' . $e->getMessage()
    ]);
    exit();
}
?>
