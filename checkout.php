<?php 
include 'koneksi.php'; 
include 'header.php'; 

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$query = "SELECT name, email, phone, address FROM users WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Error query user: " . mysqli_error($conn));
}
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header('Location: login.php');
    exit();
}

// Ambil data cart user
$query = "SELECT cart_id FROM cart WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Error query cart: " . mysqli_error($conn));
}
$cart = mysqli_fetch_assoc($result);

if (!$cart) {
    header('Location: cart-page.php');
    exit();
}

$cart_id = $cart['cart_id'];

// Ambil semua item di cart beserta detail produk
$query = "
    SELECT 
        ci.cart_item_id,
        ci.product_id,
        ci.qty,
        ci.item_price,
        ci.preview_image,
        ci.custom_text,
        p.name as product_name,
        p.image as product_image
    FROM cart_items ci
    LEFT JOIN products p ON ci.product_id = p.product_id
    WHERE ci.cart_id = '$cart_id'
";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Error query cart items: " . mysqli_error($conn));
}

$cart_items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
}

// Hitung subtotal
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['item_price'] * $item['qty'];
}

$ongkir = 10000; // Ongkos kirim default
$total = $subtotal + $ongkir;
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Checkout</h4>
                </div>
                <div class="card-body">
                    <form id="checkoutForm" method="POST" action="process_payment.php">
                        <!-- Informasi Pembeli -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-user me-2"></i>Informasi Pembeli
                                </h5>
                                <div class="bg-light p-3 rounded">
                                    <p class="mb-2"><strong>Nama:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                                    <p class="mb-2"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                                    <p class="mb-2"><strong>No. HP:</strong> <?php echo htmlspecialchars($user['phone'] ?? 'Belum diisi'); ?></p>
                                    <p class="mb-0"><strong>Alamat:</strong> <?php echo htmlspecialchars($user['address'] ?? 'Belum diisi'); ?></p>
                                </div>
                            </div>
                            
                            <!-- Ringkasan Pesanan -->
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-shopping-cart me-2"></i>Ringkasan Pesanan
                                </h5>
                                <div class="bg-light p-3 rounded">
                                    <?php foreach ($cart_items as $item): ?>
                                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                        <div class="me-3">
                                            <?php if ($item['product_image']): ?>
                                                <img src="admin/<?php echo htmlspecialchars($item['product_image']); ?>" 
                                                     alt="Product" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                                     style="width: 60px; height: 60px;">
                                                    <i class="fas fa-image text-white"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                            <?php if ($item['custom_text']): ?>
                                                <small class="text-muted">Custom: <?php echo htmlspecialchars($item['custom_text']); ?></small><br>
                                            <?php endif; ?>
                                            <?php if ($item['preview_image']): ?>
                                                <button type="button" class="btn btn-sm btn-outline-primary mt-1" 
                                                        data-bs-toggle="modal" data-bs-target="#previewModal<?php echo $item['cart_item_id']; ?>">
                                                    <i class="fas fa-eye me-1"></i>Lihat Custom
                                                </button>
                                            <?php endif; ?>
                                            <div class="d-flex justify-content-between align-items-center mt-1">
                                                <span class="text-muted">Qty: <?php echo $item['qty']; ?></span>
                                                <span class="fw-bold">Rp <?php echo number_format($item['item_price'] * $item['qty'], 0, ',', '.'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    
                                    <!-- Total Summary -->
                                    <div class="mt-3">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Subtotal:</span>
                                            <span>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Ongkos Kirim:</span>
                                            <span>Rp <?php echo number_format($ongkir, 0, ',', '.'); ?></span>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between fw-bold fs-5">
                                            <span>Total:</span>
                                            <span class="text-primary">Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Metode Pembayaran -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-credit-card me-2"></i>Metode Pembayaran
                            </h5>
                            <div class="bg-light p-3 rounded">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="qris" value="qris" required>
                                    <label class="form-check-label d-flex align-items-center" for="qris">
                                        <i class="fas fa-qrcode me-2 text-success"></i>
                                        <span class="fw-bold">QRIS</span>
                                        <small class="text-muted ms-2">- Bayar dengan scan QR Code</small>
                                    </label>
                                </div>
                                <div id="payment-error" class="text-danger mt-2" style="display: none;">
                                    <small><i class="fas fa-exclamation-circle me-1"></i>Silakan pilih metode pembayaran terlebih dahulu</small>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden inputs untuk data yang akan dikirim -->
                        <input type="hidden" name="cart_id" value="<?php echo $cart_id; ?>">
                        <input type="hidden" name="subtotal" value="<?php echo $subtotal; ?>">
                        <input type="hidden" name="ongkir" value="<?php echo $ongkir; ?>">
                        <input type="hidden" name="total" value="<?php echo $total; ?>">

                        <!-- Button Bayar -->
                        <div class="text-center">
                            <button type="button" class="btn btn-success btn-lg px-5" id="payButton" data-bs-toggle="modal" data-bs-target="#qrisModal">
                                <i class="fas fa-credit-card me-2"></i>Bayar Sekarang
                                <span class="ms-2">- Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal QRIS Payment -->
<div class="modal fade" id="qrisModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-qrcode me-2"></i>Pembayaran QRIS
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <h6 class="text-primary">Total Pembayaran</h6>
                    <h4 class="fw-bold text-success">Rp <?php echo number_format($total, 0, ',', '.'); ?></h4>
                </div>
                
                <div class="mb-4">
                    <img src="images/qris.jpg" alt="QRIS Payment" class="img-fluid rounded border" style="max-width: 300px;">
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Cara Pembayaran:</strong><br>
                    1. Buka aplikasi e-wallet/mobile banking<br>
                    2. Scan QR Code di atas<br>
                    3. Masukkan nominal: <strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong><br>
                    4. Konfirmasi pembayaran<br>
                    5. Klik "Sudah Dibayar" setelah transfer berhasil
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-success" id="confirmPaymentBtn">
                    <i class="fas fa-check me-1"></i>Sudah Dibayar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Preview Image -->
<?php foreach ($cart_items as $item): ?>
    <?php if ($item['preview_image']): ?>
        <!-- Modal Preview Image -->
        <div class="modal fade" id="previewModal<?php echo $item['cart_item_id']; ?>" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Custom Design - <?php echo htmlspecialchars($item['product_name']); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="images/custom-candles/<?php echo htmlspecialchars($item['preview_image']); ?>" 
                             alt="Custom Design" class="img-fluid rounded" style="max-height: 500px;">
                        <?php if ($item['custom_text']): ?>
                            <div class="mt-3">
                                <h6>Custom Text:</h6>
                                <p class="text-muted"><?php echo htmlspecialchars($item['custom_text']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>

<?php include 'footer.php'; ?>

<script src="js/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="js/plugins.js"></script>
<script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
<script type="text/javascript" src="js/script.js"></script>

<script>
$(document).ready(function() {
    // Validasi form sebelum membuka modal QRIS
    $('#payButton').on('click', function(e) {
        const paymentMethod = $('input[name="payment_method"]:checked').val();
        
        if (!paymentMethod) {
            e.preventDefault();
            $('#payment-error').show();
            $('html, body').animate({
                scrollTop: $('#payment-error').offset().top - 100
            }, 500);
        } else {
            $('#payment-error').hide();

            // Jika metode QRIS dipilih, buka modal
            if (paymentMethod === 'qris') {
                $('#qrisModal').modal('show');
            } else {
                // Redirect atau aksi lain jika metode selain QRIS
            }
        }
    });

    // Hide error saat user memilih payment method
    $('input[name="payment_method"]').on('change', function() {
        $('#payment-error').hide();
    });

    // Handle konfirmasi pembayaran QRIS
    $('#confirmPaymentBtn').on('click', function() {
        const btn = $(this);
        const originalText = btn.html();

        btn.prop('disabled', true);
        btn.html('<i class="fas fa-spinner fa-spin me-1"></i>Memproses...');

        $.ajax({
            url: 'process_payment.php',
            type: 'POST',
            dataType: 'json',
            data: {
                cart_id: '<?php echo $cart_id; ?>',
                user_id: '<?php echo $user_id; ?>',
                subtotal: '<?php echo $subtotal; ?>',
                ongkir: '<?php echo $ongkir; ?>',
                total: '<?php echo $total; ?>',
                payment_method: 'qris',
                action: 'confirm_payment'
            },
            success: function(response) {
                if (response.success) {
                    alert('Pembayaran berhasil dikonfirmasi! Pesanan Anda sedang menunggu konfirmasi penjual.');
                    window.location.href = 'orders.php';
                } else {
                    alert('Terjadi kesalahan: ' + response.message);
                    btn.prop('disabled', false);
                    btn.html(originalText);
                }
            },
            error: function(xhr, status, error) {
                alert('Terjadi kesalahan koneksi: ' + error);
                btn.prop('disabled', false);
                btn.html(originalText);
            }
        });
    });
});
</script>

</body>
</html>