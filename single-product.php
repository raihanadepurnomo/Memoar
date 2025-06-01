<?php
include 'koneksi.php';
include 'header.php';
?>
<style>
                            .product-image-container {
                                position: relative;
                            }
                            
                            .product-image {
                                width: 100%;
                                height: 400px;
                                object-fit: cover;
                                border: 1px solid #dee2e6;
                            }
                            
                            .no-image-placeholder {
                                width: 100%;
                                height: 400px;
                                background-color: #f8f9fa;
                                border: 2px dashed #dee2e6;
                            }
                            
                            .seasonal-badge {
                                position: absolute;
                                top: 10px;
                                right: 10px;
                            }
                            
                            .product-title {
                                color: #2c3e50;
                                font-weight: 600;
                                line-height: 1.3;
                            }
                            
                            .price {
                                font-size: 2rem;
                                font-weight: 700;
                            }
                            
                            .stock-badge {
                                font-size: 0.9rem;
                                padding: 8px 12px;
                            }
                            
                            .description-text {
                                background-color: #f8f9fa;
                                padding: 15px;
                                border-radius: 8px;
                                border-left: 4px solid #a1a178;
                                line-height: 1.6;
                                text-align: justify;
                            }
                            
                            .action-btn {
                                min-width: 150px;
                                font-weight: 600;
                                transition: all 0.3s ease;
                            }
                            
                            .action-btn:hover {
                                transform: translateY(-2px);
                                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                            }
                            
                            .action-buttons {
                                display: flex;
                                gap: 15px;
                                flex-wrap: wrap;
                            }
                            
                            @media (max-width: 768px) {
                                .action-buttons {
                                    flex-direction: column;
                                }
                                
                                .action-btn {
                                    width: 100%;
                                    margin-bottom: 10px;
                                }
                                
                                .price {
                                    font-size: 1.5rem;
                                }
                                
                                .product-image {
                                    height: 300px;
                                }
                                
                                .no-image-placeholder {
                                    height: 300px;
                                }
                            }
                            
                            .alert-info {
                                border-left: 4px solid #17a2b8;
                            }
                            
                            .stock-info {
                                display: flex;
                                align-items: center;
                            }
                            
                            .additional-info {
                                padding-top: 15px;
                                border-top: 1px solid #dee2e6;
                            }
                            </style>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Product</h4>
                </div>
                <div class="card-body">
                    <?php
                    // Ambil product_id dari URL
                    $product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

                    if ($product_id > 0) {
                        // Query untuk mengambil data produk berdasarkan ID
                        $query = "SELECT * FROM products WHERE product_id = ?";
                        $stmt = $conn->prepare($query);
                        $stmt->bind_param("i", $product_id);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($result->num_rows > 0) {
                            $product = $result->fetch_assoc();
                            
                            // Format harga
                            $formatted_price = 'Rp ' . number_format($product['price'], 0, ',', '.');
                            
                            // Cek apakah produk seasonal dan masih dalam periode
                            $is_seasonal_active = false;
                            if ($product['is_seasonal']) {
                                $current_date = date('Y-m-d');
                                if ($current_date >= $product['seasonal_start'] && $current_date <= $product['seasonal_end']) {
                                    $is_seasonal_active = true;
                                }
                            }
                            ?>
                            
                            <div class="row">
                                <!-- Kolom Gambar -->
                                <div class="col-md-6 mb-4">
                                    <div class="product-image-container">
                                        <?php if (!empty($product['image']) && file_exists('admin/' . $product['image'])): ?>
                                            <img src="admin/<?php echo htmlspecialchars($product['image']); ?>" 
                                                alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                class="img-fluid rounded shadow-sm product-image">
                                        <?php else: ?>
                                            <div class="no-image-placeholder d-flex align-items-center justify-content-center rounded shadow-sm">
                                                <div class="text-center text-muted">
                                                    <i class="fas fa-image fa-3x mb-2"></i>
                                                    <p class="mb-0">No Image Available</p>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Kolom Detail Produk -->
                                <div class="col-md-6">
                                    <div class="product-details">
                                        <!-- Nama Produk -->
                                        <h2 class="product-title mb-3"><?php echo htmlspecialchars($product['name']); ?></h2>
                                        
                                        <!-- Harga -->
                                        <div class="price-section mb-3">
                                            <h3 class="price text-primary mb-0"><?php echo $formatted_price; ?></h3>
                                        </div>
                                        
                                        <!-- Stok -->
                                        <div class="stock-section mb-3">
                                            <p class="mb-1"><strong>Stok Tersedia:</strong></p>
                                            <div class="stock-info">
                                                <?php if (isset($product['qty']) && $product['qty'] > 0): ?>
                                                    <span class="badge stock-badge" style="background-color:#e5e6d0; color: black;">
                                                        <i class="fas fa-check-circle"></i> <?php echo $product['qty']; ?> unit tersisa
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger stock-badge">
                                                        <i class="fas fa-times-circle"></i> Stok Habis (<?php echo isset($product['qty']) ? $product['qty'] : '0'; ?>)
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <!-- Deskripsi -->
                                        <div class="description-section mb-4">
                                            <h5>Deskripsi Produk</h5>
                                            <div class="description-text">
                                                <?php 
                                                $description = !empty($product['description']) ? $product['description'] : 'Tidak ada deskripsi tersedia untuk produk ini.';
                                                echo nl2br(htmlspecialchars($description)); 
                                                ?>
                                            </div>
                                        </div>
                                        
                                        <?php if ($is_seasonal_active): ?>
                                            <div class="seasonal-info mb-4">
                                                <div class="alert alert-info">
                                                    <i class="fas fa-calendar-alt"></i>
                                                    <strong>Produk Seasonal:</strong> <?php echo htmlspecialchars($product['seasonal_theme']); ?>
                                                    <br>
                                                    <small>Berlaku hingga: <?php echo date('d M Y', strtotime($product['seasonal_end'])); ?></small>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Tombol Aksi -->
                                        <div class="action-buttons">
                                            <?php if ($product['qty'] > 0): ?>
                                                <a href="cart.php?product_id=<?php echo $product['product_id']; ?>" 
                                                class="btn btn-primary btn-lg me-3 action-btn">
                                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-secondary btn-lg me-3" disabled>
                                                    <i class="fas fa-ban"></i> Stok Habis
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Info Tambahan -->
                                        <div class="additional-info mt-4">
                                            <small class="text-muted">
                                                <i class="fas fa-clock"></i> 
                                                Ditambahkan pada: <?php echo date('d M Y', strtotime($product['created_at'])); ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php
                        } else {
                            // Produk tidak ditemukan
                            ?>
                            <div class="text-center py-5">
                                <div class="mb-4">
                                    <i class="fas fa-exclamation-triangle fa-4x text-warning"></i>
                                </div>
                                <h3 class="text-muted">Produk Tidak Ditemukan</h3>
                                <p class="text-muted mb-4">Maaf, produk yang Anda cari tidak tersedia atau telah dihapus.</p>
                                <a href="products.php" class="btn btn-primary">
                                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Produk
                                </a>
                            </div>
                            <?php
                        }
                        
                        $stmt->close();
                    } else {
                        // ID produk tidak valid
                        ?>
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-times-circle fa-4x text-danger"></i>
                            </div>
                            <h3 class="text-muted">ID Produk Tidak Valid</h3>
                            <p class="text-muted mb-4">Silakan pilih produk yang valid untuk melihat detailnya.</p>
                            <a href="products.php" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Lihat Semua Produk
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