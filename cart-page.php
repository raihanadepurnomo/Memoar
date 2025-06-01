<?php
include 'koneksi.php';
include 'header.php';
?>
<style>
.cart-item {
    transition: all 0.3s ease;
}

.cart-item:hover {
    background-color: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    margin: -15px;
}

.product-image img {
    border-radius: 8px;
}

.quantity-controls .input-group {
    width: 120px;
}

.custom-section {
    border: 1px solid #e9ecef;
}

.summary-box {
    border: 2px solid #e9ecef;
}

.btn-qty-minus, .btn-qty-plus {
    width: 35px;
}

.custom-text {
    resize: vertical;
}

.preview-section {
    border: 2px dashed #dee2e6;
    background-color: #f8f9fa;
    min-height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.preview-section:hover {
    border-color: #007bff;
    background-color: #e7f1ff;
}

.preview-section.has-preview {
    border-style: solid;
    border-color: #28a745;
    background-color: #fff;
}

.preview-image {
    max-width: 100%;
    max-height: 180px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.preview-placeholder {
    text-align: center;
    color: #6c757d;
}

.preview-placeholder i {
    font-size: 3rem;
    margin-bottom: 10px;
}

@media (max-width: 768px) {
    .cart-item .row > div {
        margin-bottom: 15px;
    }
    
    .custom-section .row > div {
        margin-bottom: 15px;
    }
}

/* Modal styles */
.modal-dialog-centered {
    max-width: 90vw;
}

.modal-preview-image {
    max-width: 100%;
    max-height: 80vh;
    object-fit: contain;
}
</style>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">CART</h4>
                </div>
                <div class="card-body">
                <?php
                // Ambil user_id dari session (sesuaikan dengan sistem login Anda)
                $user_id = $_SESSION['user_id'] ?? 1; // Default untuk testing

                // Query untuk mengambil data cart beserta item-itemnya
                $sql = "SELECT ci.cart_item_id, ci.cart_id, ci.product_id, ci.custom_text, 
                            ci.custom_image, ci.preview_image, ci.qty, ci.item_price,
                            p.name as product_name, p.image as product_image, p.price as product_price
                        FROM cart c
                        JOIN cart_items ci ON c.cart_id = ci.cart_id
                        JOIN products p ON ci.product_id = p.product_id
                        WHERE c.user_id = ?
                        ORDER BY ci.added_at DESC";

                $stmt = $conn->prepare($sql);

                // Check if prepare failed
                if ($stmt === false) {
                    die("Error preparing statement: " . $conn->error);
                }

                $stmt->bind_param("i", $user_id);

                if (!$stmt->execute()) {
                    die("Error executing statement: " . $stmt->error);
                }

                $result = $stmt->get_result();

                $cart_items = [];
                $total_amount = 0;

                while ($row = $result->fetch_assoc()) {
                    $cart_items[] = $row;
                    $total_amount += ($row['item_price'] * $row['qty']);
                }
                ?>

                <?php if (empty($cart_items)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Keranjang Anda Kosong</h5>
                        <p class="text-muted">Silakan tambahkan produk ke keranjang terlebih dahulu</p>
                        <a href="products.php" class="btn btn-primary">Mulai Belanja</a>
                    </div>
                <?php else: ?>
                    <div class="cart-items">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item border-bottom pb-4 mb-4">
                                <div class="row align-items-start">
                                    <!-- Kolom Produk (Gambar, Nama, Harga) -->
                                    <div class="col-md-6">
                                        <div class="d-flex">
                                            <div class="product-image me-3">
                                                <img src="admin/<?php echo htmlspecialchars($item['product_image']); ?>" 
                                                    alt="<?php echo htmlspecialchars($item['product_name']); ?>" 
                                                    class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                            </div>
                                            <div class="product-details">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                                <div class="price text-primary fw-bold">
                                                    Rp <?php echo number_format($item['item_price'], 0, ',', '.'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Kolom Quantity -->
                                    <div class="col-md-2">
                                        <div class="quantity-controls">
                                            <label class="form-label small">Qty:</label>
                                            <div class="input-group input-group-sm">
                                                <button class="btn btn-outline-secondary btn-qty-minus" type="button" 
                                                        data-cart-item-id="<?php echo $item['cart_item_id']; ?>">-</button>
                                                <input type="text" class="form-control text-center qty-input" 
                                                    value="<?php echo $item['qty']; ?>" readonly>
                                                <button class="btn btn-outline-secondary btn-qty-plus" type="button" 
                                                        data-cart-item-id="<?php echo $item['cart_item_id']; ?>">+</button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Kolom Subtotal dan Action -->
                                    <div class="col-md-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="subtotal">
                                                <label class="form-label small">Subtotal:</label>
                                                <div class="fw-bold text-success">
                                                    Rp <?php echo number_format(($item['item_price'] * $item['qty']), 0, ',', '.'); ?>
                                                </div>
                                            </div>
                                            <div class="ms-3">
                                                <button class="btn btn-outline-danger btn-sm btn-remove-item" 
                                                        data-cart-item-id="<?php echo $item['cart_item_id']; ?>" 
                                                        title="Hapus Item">
                                                    Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Custom Section -->
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <div class="custom-section bg-light p-3 rounded">
                                            <h6 class="mb-3 text-secondary">Kustomisasi Produk</h6>
                                            <form class="custom-form" enctype="multipart/form-data" data-cart-item-id="<?php echo $item['cart_item_id']; ?>">
                                                <div class="row">
                                                    <!-- Custom Text Input -->
                                                    <div class="col-md-3">
                                                        <label class="form-label small">Tulisan Custom:</label>
                                                        <textarea class="form-control form-control-sm custom-text" 
                                                                rows="3" placeholder="Masukkan tulisan custom..."
                                                                maxlength="255"><?php echo htmlspecialchars($item['custom_text'] ?? ''); ?></textarea>
                                                        <small class="text-muted">Maksimal 255 karakter</small>
                                                    </div>

                                                    <!-- Custom Image Upload -->
                                                    <div class="col-md-3">
                                                        <label class="form-label small">Gambar Custom:</label>
                                                        <input type="file" class="form-control form-control-sm custom-image" 
                                                            accept="image/*">
                                                        <?php if (!empty($item['custom_image'])): ?>
                                                            <div class="mt-2">
                                                                <img src="uploads/custom/<?php echo htmlspecialchars($item['custom_image']); ?>" 
                                                                    alt="Custom Image" class="img-thumbnail" 
                                                                    style="width: 60px; height: 60px; object-fit: cover;">
                                                                <small class="text-success d-block">Gambar sudah terupload</small>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>

                                                    <!-- Submit Button -->
                                                    <div class="col-md-2 d-flex align-items-end">
                                                        <button type="submit" class="btn btn-success btn-sm w-100 btn-generate-preview">
                                                            <i class="fas fa-eye me-1"></i>
                                                            Generate Preview
                                                        </button>
                                                    </div>

                                                    <!-- Preview Section -->
                                                    <div class="col-md-4">
                                                        <label class="form-label small">Preview Lilin:</label>
                                                        <div class="preview-section <?php echo !empty($item['preview_image']) ? 'has-preview' : ''; ?>" 
                                                             data-cart-item-id="<?php echo $item['cart_item_id']; ?>">
                                                            <?php if (!empty($item['preview_image'])): ?>
                                                                <img src="images/custom-candles/<?php echo htmlspecialchars($item['preview_image']); ?>" 
                                                                     alt="Preview Lilin" class="preview-image"
                                                                     data-bs-toggle="modal" data-bs-target="#previewModal"
                                                                     data-preview-src="images/custom-candles/<?php echo htmlspecialchars($item['preview_image']); ?>">
                                                            <?php else: ?>
                                                                <div class="preview-placeholder">
                                                                    <i class="fas fa-image"></i>
                                                                    <div>Klik "Generate Preview" untuk melihat hasil kustomisasi</div>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Cart Summary -->
                    <div class="cart-summary mt-4 pt-4 border-top">
                        <div class="row justify-content-end">
                            <div class="col-md-4">
                                <div class="summary-box bg-light p-4 rounded">
                                    <h5 class="mb-3">Ringkasan Pesanan</h5>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Total Items:</span>
                                        <span class="fw-bold"><?php echo count($cart_items); ?> produk</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <span>Total Quantity:</span>
                                        <span class="fw-bold"><?php echo array_sum(array_column($cart_items, 'qty')); ?> pcs</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-3">
                                        <h6 class="mb-0">Total Harga:</h6>
                                        <h5 class="mb-0 text-success fw-bold">
                                            Rp <?php echo number_format($total_amount, 0, ',', '.'); ?>
                                        </h5>
                                    </div>
                                    <a href="checkout.php">
                                    <button class="btn btn-success btn-lg w-100 btn-checkout">
                                        <i class="fas fa-credit-card me-2"></i>
                                        Checkout
                                    </button>                                        
                                    </a>
                                    <a href="index.php" class="btn btn-outline-primary w-100 mt-2">
                                        <i class="fas fa-arrow-left me-2"></i>
                                        Lanjut Belanja
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalLabel">Preview Lilin Custom</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalPreviewImage" src="" alt="Preview Lilin" class="modal-preview-image">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
    <script src="js/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="js/plugins.js"></script>
    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
    <script type="text/javascript" src="js/script.js"></script>
    <script>
    $(document).ready(function() {
        // Update Quantity
        $('.btn-qty-plus, .btn-qty-minus').click(function() {
            const cartItemId = $(this).data('cart-item-id');
            const isPlus = $(this).hasClass('btn-qty-plus');
            const qtyInput = $(this).siblings('.qty-input');
            let currentQty = parseInt(qtyInput.val());
            
            if (isPlus) {
                currentQty++;
            } else if (currentQty > 1) {
                currentQty--;
            } else {
                return;
            }
            
            // Update quantity via AJAX
            $.post('update_cart_qty.php', {
                cart_item_id: cartItemId,
                qty: currentQty
            }, function(response) {
                if (response.success) {
                    location.reload(); // Reload untuk update subtotal dan total
                } else {
                    alert('Gagal mengupdate quantity');
                }
            }, 'json');
        });
        
        // Remove Item
        $('.btn-remove-item').click(function() {
            if (confirm('Yakin ingin menghapus item ini dari keranjang?')) {
                const cartItemId = $(this).data('cart-item-id');
                
                $.post('remove_cart_item.php', {
                    cart_item_id: cartItemId
                }, function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Gagal menghapus item');
                    }
                }, 'json');
            }
        });
        
        // Generate Candle Preview
        $('.custom-form').submit(function(e) {
            e.preventDefault();
            
            const cartItemId = $(this).data('cart-item-id');
            const customText = $(this).find('.custom-text').val();
            const customImageFile = $(this).find('.custom-image')[0].files[0];
            
            const formData = new FormData();
            formData.append('cart_item_id', cartItemId);
            formData.append('custom_text', customText);
            if (customImageFile) {
                formData.append('custom_image', customImageFile);
            }
            
            const submitBtn = $(this).find('.btn-generate-preview');
            const originalText = submitBtn.html();
            submitBtn.html('<i class="fas fa-spinner fa-spin me-1"></i>Generating...').prop('disabled', true);
            
            const previewSection = $(this).find('.preview-section');
            
            $.ajax({
                url: 'generate_candle_preview.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Update preview section
                        previewSection.addClass('has-preview');
                        previewSection.html(`
                            <img src="images/custom-candles/${response.preview_image}" 
                                 alt="Preview Lilin" class="preview-image"
                                 data-bs-toggle="modal" data-bs-target="#previewModal"
                                 data-preview-src="images/custom-candles/${response.preview_image}">
                        `);
                        
                        alert('Preview lilin berhasil dibuat!');
                    } else {
                        alert('Gagal membuat preview: ' + response.message);
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan saat membuat preview');
                },
                complete: function() {
                    submitBtn.html(originalText).prop('disabled', false);
                }
            });
        });
        
        // Handle preview modal
        $(document).on('click', '.preview-image', function() {
            const previewSrc = $(this).data('preview-src');
            $('#modalPreviewImage').attr('src', previewSrc);
        });
        
        // Checkout
        $('.btn-checkout').click(function() {
            // Redirect ke halaman checkout atau proses checkout
            window.location.href = 'checkout.php';
        });
    });
    </script>
  </body>
</html>