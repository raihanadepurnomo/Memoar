<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$productId = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;

if ($productId <= 0) {
    showAlert("ID produk tidak valid.", false);
    exit;
}

$stmt = $conn->prepare("SELECT qty, price FROM products WHERE product_id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    showAlert("Produk tidak ditemukan.", false);
    exit;
}
$product = $result->fetch_assoc();
$maxStock = $product['qty'];
$productPrice = $product['price'];
$stmt->close();

$stmt = $conn->prepare("SELECT cart_id FROM cart WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $cart = $result->fetch_assoc();
    $cartId = $cart['cart_id'];
} else {
    $stmt = $conn->prepare("INSERT INTO cart (user_id) VALUES (?)");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $cartId = $stmt->insert_id;
    $stmt->close();
}

$stmt = $conn->prepare("SELECT cart_item_id, qty FROM cart_items WHERE cart_id = ? AND product_id = ?");
$stmt->bind_param("ii", $cartId, $productId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $item = $result->fetch_assoc();
    $currentQty = $item['qty'];

    if ($currentQty < $maxStock) {
        $stmt = $conn->prepare("UPDATE cart_items SET qty = qty + 1 WHERE cart_item_id = ?");
        $stmt->bind_param("i", $item['cart_item_id']);
        $stmt->execute();
        showAlert("Produk berhasil ditambahkan ke keranjang.", true);
    } else {
        showAlert("Stok produk maksimal telah tercapai di keranjang.", false);
    }
} else {
    if ($maxStock > 0) {
        $stmt = $conn->prepare("INSERT INTO cart_items (cart_id, product_id, qty, item_price) VALUES (?, ?, 1, ?)");
        $stmt->bind_param("iid", $cartId, $productId, $productPrice);
        $stmt->execute();
        showAlert("Produk berhasil ditambahkan ke keranjang.", true);
    } else {
        showAlert("Produk sedang tidak tersedia.", false);
    }
}

$stmt->close();
$conn->close();

// Fungsi SweetAlert
function showAlert($message, $success) {
    $icon = $success ? 'success' : 'error';
    echo "
    <html><head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head><body>
        <script>
        Swal.fire({
            icon: '$icon',
            title: '".($success ? "Berhasil" : "Gagal")."',
            text: '$message',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = 'index.php';
        });
        </script>
    </body></html>";
    exit;
}
?>