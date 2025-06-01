<?php
include 'header.php'; 
include 'koneksi.php'; 
date_default_timezone_set('Asia/Jakarta');
function displayProductsGrid($connection) {
    $htmlOutput = '';
    $sql = "SELECT product_id, name, price, is_seasonal, image, seasonal_end FROM products ORDER BY created_at DESC";
    $result = $connection->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $productId    = $row['product_id'];
            $productName  = htmlspecialchars($row['name']);
            $productPrice = "Rp " . number_format($row['price'], 2, ',', '.');
            $productImage = "admin/" . htmlspecialchars($row['image']);
            $isSeasonal   = $row['is_seasonal'];
            $seasonalEndDateDb = $row['seasonal_end'];

            $filterClass = $isSeasonal ? 'seasonal' : 'original';
            $productLink = "single-product.php?id=" . $productId;

            $htmlOutput .= '<div class="col-md-3 py-3 product-item link-effect all ' . $filterClass . '">';
            $htmlOutput .= '  <div class="image-holder position-relative px-3">';
            $htmlOutput .= '    <a href="' . $productLink . '">';
            $htmlOutput .= '      <img src="' . $productImage . '" alt="' . $productName . '" class="product-image img-fluid">';
            $htmlOutput .= '    </a>';

            if ($isSeasonal) {
                $seasonalEndDateISO = '';
                $validEndDate = false;
                $isFutureDate = false;

                if (!empty($seasonalEndDateDb)) {
                    try {
                        $endDate = new DateTime($seasonalEndDateDb . ' 23:59:59'); 
                        $now = new DateTime();
                        $validEndDate = true;

                        if ($endDate > $now) {
                            $isFutureDate = true;
                            $seasonalEndDateISO = $endDate->format('Y-m-d\TH:i:s');
                        }
                    } catch (Exception $e) {
                        $validEndDate = false;
                    }
                }

                if ($isFutureDate) {
                    $countdownElementId = 'countdown-timer-' . $productId;

                    $htmlOutput .= '<div class="seasonal-info-overlay is-active-season">'; 
                    $htmlOutput .= '  <span class="seasonal-main-text">Limited Seasonal Product!</span>';
                    $htmlOutput .= '  <div class="seasonal-countdown" id="' . htmlspecialchars($countdownElementId) . '" data-end-date="' . htmlspecialchars($seasonalEndDateISO) . '">';
                    $htmlOutput .= '    <span class="countdown-prefix">Berakhir dalam: </span>';
                    $htmlOutput .= '    <span class="days">00</span> H : ';
                    $htmlOutput .= '    <span class="hours">00</span> J : ';
                    $htmlOutput .= '    <span class="minutes">00</span> M : ';
                    $htmlOutput .= '    <span class="seconds">00</span> D';
                    $htmlOutput .= '  </div>';
                    $htmlOutput .= '</div>';
                } else if ($validEndDate && !$isFutureDate) {
                    $htmlOutput .= '<div class="seasonal-info-overlay season-ended-badge">';
                    $htmlOutput .= '  <span class="seasonal-main-text">PERIODE MUSIMAN BERAKHIR</span>';
                    $htmlOutput .= '</div>'; 
                } else {
                    $htmlOutput .= '<div class="seasonal-info-overlay">'; 
                    $htmlOutput .= '  <span class="seasonal-main-text seasonal-standard-badge">LIMITED SEASONAL PRODUCT</span>';
                    $htmlOutput .= '</div>'; 
                }
            }
            $htmlOutput .= '    <div class="product-content text-center">';
            $htmlOutput .= '      <h5 class="text-uppercase mt-3">';
            $htmlOutput .= '        <a href="' . $productLink . '">' . $productName . '</a>';
            $htmlOutput .= '      </h5>';
            if (isset($_SESSION['user_id'])) {
                $htmlOutput .= '      <a href="cart.php?product_id=' . $productId . '" class="text-decoration-none" data-product-id="' . $productId . '" data-after="Add to cart"><span>' . $productPrice . '</span></a>';
            } else {
                $htmlOutput .= '      <a href="login.php" onclick="alert(\'Silakan login terlebih dahulu untuk menambahkan ke keranjang.\')" class="text-decoration-none" data-after="Add to cart"><span>' . $productPrice . '</span></a>';
            }
            $htmlOutput .= '    </div>';
            $htmlOutput .= '  </div>';   
            $htmlOutput .= '</div>';   
        }
    } else {
        $htmlOutput = "<div class='col-12'><p class='text-center py-5'>Belum ada produk yang tersedia.</p></div>";
    }

    return $htmlOutput;
}

function displayLatestDrops($connection, $limit = 8) {
    $htmlSlides = '';

    $stmt = $connection->prepare("SELECT product_id, name, price, image, is_seasonal, seasonal_end FROM products ORDER BY created_at DESC LIMIT ?");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $productId    = $row['product_id'];
            $productName  = htmlspecialchars($row['name']);
            $productPrice = "Rp " . number_format($row['price'], 2, ',', '.');
            $productImage = "admin/" . htmlspecialchars($row['image']);
            $isSeasonal   = $row['is_seasonal'];
            $seasonalEndDateDb = $row['seasonal_end'];

            $productLink = "single-product.php?id=" . $productId;

            $htmlSlides .= '<div class="swiper-slide py-3 product-item link-effect">';
            $htmlSlides .= '  <div class="image-holder position-relative">'; // CSS untuk .image-holder harus position: relative
            $htmlSlides .= '    <a href="' . $productLink . '">';
            $htmlSlides .= '      <img src="' . $productImage . '" alt="' . $productName . '" class="product-image img-fluid">';
            $htmlSlides .= '    </a>';

            // --- AWAL LOGIKA UNTUK BADGE SEASONAL DAN COUNTDOWN ---
            if ($isSeasonal) {
                $seasonalEndDateISO = '';
                $validEndDate = false;
                $isFutureDate = false;

                if (!empty($seasonalEndDateDb)) {
                    try {
                        $endDate = new DateTime($seasonalEndDateDb . ' 23:59:59');
                        $now = new DateTime(); // Pastikan timezone server PHP sesuai
                        $validEndDate = true;

                        if ($endDate > $now) {
                            $isFutureDate = true;
                            $seasonalEndDateISO = $endDate->format('Y-m-d\TH:i:s');
                        }
                    } catch (Exception $e) {
                        $validEndDate = false;
                        // error_log("LatestDrops: Invalid date format for product ID $productId: $seasonalEndDateDb - Message: " . $e->getMessage());
                    }
                }

                // ID unik untuk timer, bedakan dengan grid jika ada di halaman yang sama
                $countdownElementId = 'countdown-latest-' . $productId;

                if ($isFutureDate) {
                    $htmlSlides .= '<div class="seasonal-info-overlay is-active-season">';
                    $htmlSlides .= '  <span class="seasonal-main-text">PRODUK MUSIMAN TERBATAS!</span>';
                    $htmlSlides .= '  <div class="seasonal-countdown" id="' . htmlspecialchars($countdownElementId) . '" data-end-date="' . htmlspecialchars($seasonalEndDateISO) . '">';
                    $htmlSlides .= '    <span class="countdown-prefix">Berakhir dalam: </span>';
                    $htmlSlides .= '    <span class="days">00</span> H : ';
                    $htmlSlides .= '    <span class="hours">00</span> J : ';
                    $htmlSlides .= '    <span class="minutes">00</span> M : ';
                    $htmlSlides .= '    <span class="seconds">00</span> D';
                    $htmlSlides .= '  </div>'; // penutup .seasonal-countdown
                    $htmlSlides .= '</div>'; // penutup .seasonal-info-overlay
                } else if ($validEndDate && !$isFutureDate) {
                    $htmlSlides .= '<div class="seasonal-info-overlay season-ended-badge">';
                    $htmlSlides .= '  <span class="seasonal-main-text">PERIODE MUSIMAN BERAKHIR</span>';
                    $htmlSlides .= '</div>';
                } else {
                    $htmlSlides .= '<div class="seasonal-info-overlay">';
                    $htmlSlides .= '  <span class="seasonal-main-text seasonal-standard-badge">LIMITED SEASONAL PRODUCT</span>';
                    $htmlSlides .= '</div>';
                }
            }
            // --- AKHIR LOGIKA UNTUK BADGE SEASONAL DAN COUNTDOWN ---

            $htmlSlides .= '    <div class="product-content text-center">';
            $htmlSlides .= '      <h5 class="text-uppercase mt-3">';
            $htmlSlides .= '        <a href="' . $productLink . '">' . $productName . '</a>';
            $htmlSlides .= '      </h5>';
            if (isset($_SESSION['user_id'])) {
                $htmlSlides .= '      <a href="cart.php?product_id=' . $productId . '" class="text-decoration-none" data-product-id="' . $productId . '" data-after="Add to cart"><span>' . $productPrice . '</span></a>';
            } else {
                $htmlSlides .= '      <a href="login.php" onclick="alert(\'Silakan login terlebih dahulu untuk menambahkan ke keranjang.\')" class="text-decoration-none" data-after="Add to cart"><span>' . $productPrice . '</span></a>';
            }
            $htmlSlides .= '    </div>'; // penutup .product-content
            $htmlSlides .= '  </div>';   // penutup .image-holder
            $htmlSlides .= '</div>';   // penutup .swiper-slide
        }
    } else {
        $htmlSlides = '<div class="swiper-slide"><p class="text-center w-100 py-5">Belum ada produk terbaru.</p></div>';
    }
    $stmt->close();
    return $htmlSlides;
}
?>