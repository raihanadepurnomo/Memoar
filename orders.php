<?php
include 'koneksi.php';
include 'header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Orders</h4>
                </div>
                <div class="card-body">
                <?php
                // Check if user is logged in
                if (!isset($_SESSION['user_id'])) {
                    echo '<div class="alert alert-warning text-center">
                            <h5>Silakan login terlebih dahulu untuk melihat riwayat pesanan</h5>
                            <a href="login.php" class="btn btn-primary">Login</a>
                        </div>';
                    exit;
                }

                $user_id = $_SESSION['user_id'];

                // Test connection first
                if (!$conn) {
                    die("Database connection failed");
                }

                // Simple query first to test tables exist
                $test_query = "SELECT COUNT(*) as count FROM orders WHERE user_id = $user_id";
                $test_result = mysqli_query($conn, $test_query);

                if (!$test_result) {
                    echo '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
                    echo '<div class="alert alert-info">Pastikan tabel orders sudah dibuat dengan struktur yang benar</div>';
                    exit;
                }

                // Query to get orders
                $query = "SELECT o.order_id, o.user_id, o.order_date, o.status, o.total_price
                        FROM orders o 
                        WHERE o.user_id = $user_id
                        ORDER BY o.order_date DESC";

                $result = mysqli_query($conn, $query);

                if (!$result) {
                    echo '<div class="alert alert-danger">Error executing query: ' . mysqli_error($conn) . '</div>';
                    exit;
                }

                if (mysqli_num_rows($result) > 0) {
                ?>
                    <style>
                        .order-card {
                            border: 1px solid #e0e0e0;
                            border-radius: 8px;
                            margin-bottom: 15px;
                            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                            overflow: hidden;
                        }
                        .order-card:hover {
                            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
                            transform: translateY(-2px);
                        }
                        .order-header {
                            padding: 15px 20px;
                            cursor: pointer;
                            background: #f8f9fa;
                            border-radius: 8px 8px 0 0;
                            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                            position: relative;
                        }
                        .order-header:hover {
                            background: #e9ecef;
                            transform: translateY(-1px);
                        }
                        .order-header:active {
                            transform: translateY(0);
                        }
                        .order-details {
                            max-height: 0;
                            overflow: hidden;
                            padding: 0 20px;
                            border-top: 1px solid #dee2e6;
                            background: white;
                            transition: max-height 0.4s ease-in-out, padding 0.4s ease-in-out, opacity 0.3s ease-in-out;
                            opacity: 0;
                        }
                        .order-details.show {
                            max-height: 2000px;
                            padding: 20px;
                            opacity: 1;
                        }
                        .status-badge {
                            font-size: 0.85em;
                            padding: 5px 10px;
                        }
                        .status-menunggu { background-color:rgb(255, 232, 162); color: #000; }
                        .status-diproses { background-color: #17a2b8; color: #fff; }
                        .status-ditolak { background-color: #dc3545; color: #fff; }
                        .status-pengiriman { background-color: #fd7e14; color: #fff; }
                        .status-selesai { background-color: #28a745; color: #fff; }
                        .order-item {
                            border-bottom: 1px solid #eee;
                            padding: 15px 0;
                            transition: all 0.2s ease-in-out;
                        }
                        .order-item:last-child {
                            border-bottom: none;
                        }
                        .order-item:hover {
                            background-color: #f8f9fa;
                            margin: 15px -10px;
                            padding: 15px 10px;
                            border-radius: 6px;
                        }
                        .product-image {
                            width: 60px;
                            height: 60px;
                            object-fit: cover;
                            border-radius: 8px;
                            transition: all 0.3s ease;
                        }
                        .product-image:hover {
                            transform: scale(1.05);
                            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                        }
                        .chevron {
                            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                            transform-origin: center;
                        }
                        .chevron.rotated {
                            transform: rotate(180deg);
                        }
                        @media (max-width: 768px) {
                            .order-header {
                                padding: 12px 15px;
                            }
                            .order-details {
                                padding: 15px;
                            }
                            .product-image {
                                width: 50px;
                                height: 50px;
                            }
                        }
                    </style>

                    <div class="orders-container">
                        <?php while ($order = mysqli_fetch_assoc($result)) { 
                            
                            // Get count of items for this order
                            $count_query = "SELECT COUNT(*) as total_items FROM order_items WHERE order_id = " . $order['order_id'];
                            $count_result = mysqli_query($conn, $count_query);
                            $count_data = mysqli_fetch_assoc($count_result);
                            $total_items = $count_data['total_items'];
                            
                            // Get order items for this order
                            $items_query = "SELECT oi.*, p.name as product_name, p.price, p.image 
                                        FROM order_items oi 
                                        LEFT JOIN products p ON oi.product_id = p.product_id 
                                        WHERE oi.order_id = " . $order['order_id'];
                            $items_result = mysqli_query($conn, $items_query);
                            
                            if (!$items_result) {
                                echo "Error getting items: " . mysqli_error($conn);
                                continue;
                            }
                            
                            // Calculate shipping cost
                            $shipping_cost = 10000;
                            $subtotal = $order['total_price'] - $shipping_cost;
                            
                            // Status class mapping
                            $status_class = '';
                            switch($order['status']) {
                                case 'Menunggu Konfirmasi Penjual':
                                    $status_class = 'status-menunggu';
                                    break;
                                case 'Diproses':
                                    $status_class = 'status-diproses';
                                    break;
                                case 'Ditolak':
                                    $status_class = 'status-ditolak';
                                    break;
                                case 'Pengiriman':
                                    $status_class = 'status-pengiriman';
                                    break;
                                case 'Selesai':
                                    $status_class = 'status-selesai';
                                    break;
                            }
                        ?>
                        
                        <div class="order-card">
                            <div class="order-header" onclick="toggleOrderDetails(<?php echo $order['order_id']; ?>)">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center">
                                            <h6 class="mb-1 mb-md-0 me-md-3">
                                                <i class="fas fa-receipt"></i> Order #<?php echo str_pad($order['order_id'], 6, '0', STR_PAD_LEFT); ?>
                                            </h6>
                                            <span class="badge <?php echo $status_class; ?> status-badge">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar"></i> <?php echo date('d M Y, H:i', strtotime($order['order_date'])); ?>
                                        </small>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <div class="d-flex flex-column align-items-md-end">
                                            <strong class="text-primary mb-1">Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?></strong>
                                            <small class="text-muted"><?php echo $total_items; ?> item(s)</small>
                                        </div>
                                        <i class="fas fa-chevron-down chevron mt-2" id="chevron-<?php echo $order['order_id']; ?>"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="order-details" id="details-<?php echo $order['order_id']; ?>">
                                <div class="row">
                                    <div class="col-12">
                                        <h6 class="mb-3"><i class="fas fa-box"></i> Detail Pesanan</h6>
                                        
                                        <?php while ($item = mysqli_fetch_assoc($items_result)) { 
                                            // Check if preview image exists
                                            $preview_image_path = '';
                                            $has_preview_image = false;
                                            if (!empty($item['preview_image'])) {
                                                $preview_image_path = 'images/custom-candles/' . $item['preview_image'];
                                                $has_preview_image = file_exists($preview_image_path);
                                            }
                                            
                                            // Check product image path
                                            $product_image_path = '';
                                            $has_product_image = false;
                                            if (!empty($item['image'])) {
                                                $product_image_path = 'admin/' . $item['image'];
                                                $has_product_image = file_exists($product_image_path);
                                            }
                                        ?>
                                        <div class="order-item">
                                            <div class="row align-items-center">
                                                <div class="col-auto">
                                                    <?php if ($has_preview_image) { ?>
                                                        <img src="<?php echo $preview_image_path; ?>" alt="Preview" class="product-image">
                                                    <?php } elseif ($has_product_image) { ?>
                                                        <img src="<?php echo $product_image_path; ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="product-image">
                                                    <?php } else { ?>
                                                        <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                                            <i class="fas fa-image text-muted"></i>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                                <div class="col">
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                                    <?php if (!empty($item['custom_text'])) { ?>
                                                        <small class="text-muted d-block">
                                                            <i class="fas fa-edit"></i> Custom Text: <?php echo htmlspecialchars($item['custom_text']); ?>
                                                        </small>
                                                    <?php } ?>
                                                    <?php if (!empty($item['custom_image'])) { ?>
                                                        <small class="text-muted d-block">
                                                            <i class="fas fa-image"></i> Custom Image: Yes
                                                        </small>
                                                    <?php } ?>
                                                    <small class="text-muted">Qty: <?php echo $item['qty']; ?> × Rp <?php echo number_format($item['item_price'], 0, ',', '.'); ?></small>
                                                    
                                                    <?php if ($has_preview_image) { ?>
                                                        <div class="mt-2">
                                                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="showImageModal('<?php echo $preview_image_path; ?>', '<?php echo htmlspecialchars($item['product_name']); ?> - Preview')">
                                                                <i class="fas fa-eye"></i> Lihat Preview
                                                            </button>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                                <div class="col-auto">
                                                    <strong>Rp <?php echo number_format($item['qty'] * $item['item_price'], 0, ',', '.'); ?></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <?php } ?>
                                        
                                        <div class="mt-3 pt-3 border-top">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Subtotal:</span>
                                                        <span>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Ongkos Kirim:</span>
                                                        <span>Rp <?php echo number_format($shipping_cost, 0, ',', '.'); ?></span>
                                                    </div>
                                                    <div class="d-flex justify-content-between border-top pt-2">
                                                        <strong>Total:</strong>
                                                        <strong class="text-primary">Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php if ($order['status'] == 'Selesai') { ?>
                                        <div class="mt-3 text-center">
                                            <button class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-star"></i> Beri Rating
                                            </button>
                                            <button class="btn btn-outline-success btn-sm ms-2">
                                                <i class="fas fa-redo"></i> Pesan Lagi
                                            </button>
                                        </div>
                                        <?php } elseif ($order['status'] == 'Pengiriman') { ?>
                                        <div class="mt-3 text-center">
                                            <button class="btn btn-outline-info btn-sm">
                                                <i class="fas fa-truck"></i> Lacak Pesanan
                                            </button>
                                        </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php } ?>
                    </div>

                    <!-- Modal for Image Preview -->
                    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="imageModalLabel">Preview Image</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <img id="modalImage" src="" alt="Preview" class="img-fluid rounded" style="max-height: 70vh;">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    <a id="downloadImageBtn" href="" download class="btn btn-primary">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                    function toggleOrderDetails(orderId) {
                        const details = document.getElementById('details-' + orderId);
                        const chevron = document.getElementById('chevron-' + orderId);
                        const orderCard = details.closest('.order-card');
                        
                        // Toggle the show class with smooth animation
                        if (details.classList.contains('show')) {
                            // Collapse
                            details.classList.remove('show');
                            chevron.classList.remove('rotated');
                            
                            // Reset border radius after animation
                            setTimeout(() => {
                                if (!details.classList.contains('show')) {
                                    orderCard.style.borderRadius = '8px';
                                }
                            }, 400);
                        } else {
                            // Expand
                            details.classList.add('show');
                            chevron.classList.add('rotated');
                            
                            // Adjust border radius for expanded state
                            orderCard.style.borderRadius = '8px 8px 0 0';
                            
                            // Smooth scroll to show more content if needed
                            setTimeout(() => {
                                if (details.classList.contains('show')) {
                                    const rect = orderCard.getBoundingClientRect();
                                    const isVisible = rect.top >= 0 && rect.bottom <= window.innerHeight;
                                    
                                    if (!isVisible) {
                                        orderCard.scrollIntoView({ 
                                            behavior: 'smooth', 
                                            block: 'nearest' 
                                        });
                                    }
                                }
                            }, 200);
                        }
                    }
                    
                    function showImageModal(imagePath, title) {
                        document.getElementById('modalImage').src = imagePath;
                        document.getElementById('imageModalLabel').textContent = title;
                        document.getElementById('downloadImageBtn').href = imagePath;
                        
                        // Show modal using Bootstrap
                        const modal = new bootstrap.Modal(document.getElementById('imageModal'));
                        modal.show();
                    }
                    </script>

                <?php 
                } else { 
                ?>
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada riwayat pesanan</h5>
                        <p class="text-muted">Mulai berbelanja untuk melihat riwayat pesanan Anda</p>
                        <a href="produk.php" class="btn btn-primary">
                            <i class="fas fa-shopping-cart"></i> Mulai Belanja
                        </a>
                    </div>
                <?php 
                } 
                ?>
                </div>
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
  </body>
</html>
