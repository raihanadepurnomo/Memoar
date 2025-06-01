<?php
session_start(); // Mulai session

include '../koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    // Jika belum login, redirect ke halaman login
    header("Location: ../login.php");
    exit();
}
// Query untuk mengambil data pemesanan masuk dengan status "Menunggu Konfirmasi Penjual"
$query = "SELECT 
    o.order_id,
    o.user_id,
    o.order_date,
    o.status,
    o.total_price,
    oi.order_item_id,
    oi.product_id,
    oi.custom_text,
    oi.custom_image,
    oi.preview_image,
    oi.qty,
    oi.item_price,
    p.name as product_name,
    p.image as product_image,
    u.name as user_name,
    u.email as user_email
FROM orders o
LEFT JOIN order_items oi ON o.order_id = oi.order_id
LEFT JOIN products p ON oi.product_id = p.product_id
LEFT JOIN users u ON o.user_id = u.user_id
WHERE o.status = 'Menunggu Konfirmasi Penjual' || o.status = 'Ditolak'
ORDER BY o.order_date DESC";

$result = mysqli_query($conn, $query);

// Kelompokkan data berdasarkan order_id
$grouped_orders = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $order_id = $row['order_id'];
        
        // Jika order_id belum ada dalam array, buat entry baru
        if (!isset($grouped_orders[$order_id])) {
            $grouped_orders[$order_id] = [
                'order_id' => $row['order_id'],
                'order_date' => $row['order_date'],
                'user_name' => $row['user_name'],
                'user_email' => $row['user_email'],
                'status' => $row['status'],
                'total_price' => $row['total_price'],
                'items' => []
            ];
        }
        
        // Tambahkan item ke dalam order
        if ($row['order_item_id']) {
            $grouped_orders[$order_id]['items'][] = [
                'product_name' => $row['product_name'],
                'product_image' => $row['product_image'],
                'custom_text' => $row['custom_text'],
                'custom_image' => $row['custom_image'],
                'preview_image' => $row['preview_image'],
                'qty' => $row['qty'],
                'item_price' => $row['item_price']
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memoar - Pemesanan Masuk</title>
    
    
    
    <link rel="shortcut icon" href="./assets/compiled/svg/favicon.svg" type="image/x-icon">
    <link rel="shortcut icon" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACEAAAAiCAYAAADRcLDBAAAEs2lUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIKICAgIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgZXhpZjpQaXhlbFhEaW1lbnNpb249IjMzIgogICBleGlmOlBpeGVsWURpbWVuc2lvbj0iMzQiCiAgIGV4aWY6Q29sb3JTcGFjZT0iMSIKICAgdGlmZjpJbWFnZVdpZHRoPSIzMyIKICAgdGlmZjpJbWFnZUxlbmd0aD0iMzQiCiAgIHRpZmY6UmVzb2x1dGlvblVuaXQ9IjIiCiAgIHRpZmY6WFJlc29sdXRpb249Ijk2LjAiCiAgIHRpZmY6WVJlc29sdXRpb249Ijk2LjAiCiAgIHBob3Rvc2hvcDpDb2xvck1vZGU9IjMiCiAgIHBob3Rvc2hvcDpJQ0NQcm9maWxlPSJzUkdCIElFQzYxOTY2LTIuMSIKICAgeG1wOk1vZGlmeURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiCiAgIHhtcDpNZXRhZGF0YURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiPgogICA8eG1wTU06SGlzdG9yeT4KICAgIDxyZGY6U2VxPgogICAgIDxyZGY6bGkKICAgICAgc3RFdnQ6YWN0aW9uPSJwcm9kdWNlZCIKICAgICAgc3RFdnQ6c29mdHdhcmVBZ2VudD0iQWZmaW5pdHkgRGVzaWduZXIgMS4xMC4xIgogICAgICBzdEV2dDp3aGVuPSIyMDIyLTAzLTMxVDEwOjUwOjIzKzAyOjAwIi8+CiAgICA8L3JkZjpTZXE+CiAgIDwveG1wTU06SGlzdG9yeT4KICA8L3JkZjpEZXNjcmlwdGlvbj4KIDwvcmRmOlJERj4KPC94OnhtcG1ldGE+Cjw/eHBhY2tldCBlbmQ9InIiPz5V57uAAAABgmlDQ1BzUkdCIElFQzYxOTY2LTIuMQAAKJF1kc8rRFEUxz9maORHo1hYKC9hISNGTWwsRn4VFmOUX5uZZ36oeTOv954kW2WrKLHxa8FfwFZZK0WkZClrYoOe87ypmWTO7dzzud97z+nec8ETzaiaWd4NWtYyIiNhZWZ2TvE946WZSjqoj6mmPjE1HKWkfdxR5sSbgFOr9Ll/rXoxYapQVik8oOqGJTwqPL5i6Q5vCzeo6dii8KlwpyEXFL519LjLLw6nXP5y2IhGBsFTJ6ykijhexGra0ITl5bRqmWU1fx/nJTWJ7PSUxBbxJkwijBBGYYwhBgnRQ7/MIQIE6ZIVJfK7f/MnyUmuKrPOKgZLpEhj0SnqslRPSEyKnpCRYdXp/9++msneoFu9JgwVT7b91ga+LfjetO3PQ9v+PgLvI1xkC/m5A+h7F32zoLXug38dzi4LWnwHzjeg8UGPGbFfySvuSSbh9QRqZ6H+Gqrm3Z7l9zm+h+iafNUV7O5Bu5z3L/wAdthn7QIme0YAAAAJcEhZcwAADsQAAA7EAZUrDhsAAAJTSURBVFiF7Zi9axRBGIefEw2IdxFBRQsLWUTBaywSK4ubdSGVIY1Y6HZql8ZKCGIqwX/AYLmCgVQKfiDn7jZeEQMWfsSAHAiKqPiB5mIgELWYOW5vzc3O7niHhT/YZvY37/swM/vOzJbIqVq9uQ04CYwCI8AhYAlYAB4Dc7HnrOSJWcoJcBS4ARzQ2F4BZ2LPmTeNuykHwEWgkQGAet9QfiMZjUSt3hwD7psGTWgs9pwH1hC1enMYeA7sKwDxBqjGnvNdZzKZjqmCAKh+U1kmEwi3IEBbIsugnY5avTkEtIAtFhBrQCX2nLVehqyRqFoCAAwBh3WGLAhbgCRIYYinwLolwLqKUwwi9pxV4KUlxKKKUwxC6ZElRCPLYAJxGfhSEOCz6m8HEXvOB2CyIMSk6m8HoXQTmMkJcA2YNTHm3congOvATo3tE3A29pxbpnFzQSiQPcB55IFmFNgFfEQeahaAGZMpsIJIAZWAHcDX2HN+2cT6r39GxmvC9aPNwH5gO1BOPFuBVWAZue0vA9+A12EgjPadnhCuH1WAE8ivYAQ4ohKaagV4gvxi5oG7YSA2vApsCOH60WngKrA3R9IsvQUuhIGY00K4flQG7gHH/mLytB4C42EgfrQb0mV7us8AAMeBS8mGNMR4nwHamtBB7B4QRNdaS0M8GxDEog7iyoAguvJ0QYSBuAOcAt71Kfl7wA8DcTvZ2KtOlJEr+ByyQtqqhTyHTIeB+ONeqi3brh+VgIN0fohUgWGggizZFTplu12yW8iy/YLOGWMpDMTPXnl+Az9vj2HERYqPAAAAAElFTkSuQmCC" type="image/png">
    


  <link rel="stylesheet" href="./assets/compiled/css/app.css">
  <link rel="stylesheet" href="./assets/compiled/css/app-dark.css">
  <link rel="stylesheet" href="./assets/compiled/css/iconly.css">
  <style>
    .table th {
        background-color: #435ebe;
        color: white;
        font-weight: 600;
        border: none;
    }

    .table td {
        vertical-align: middle;
        padding: 12px 8px;
    }

    .btn-group .btn {
        margin: 0 2px;
    }

    .img-thumbnail {
        border: 2px solid #dee2e6;
        border-radius: 8px;
    }

    .badge {
        font-size: 0.75em;
        padding: 0.5em 0.75em;
    }

    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.875rem;
        }
        
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
    }

    /* SweetAlert2 custom styling */
    .swal2-popup {
        border-radius: 15px;
        box-shadow: 0 0 30px rgba(0, 0, 0, 0.15);
    }

    .swal2-title {
        color: #435ebe;
        font-weight: 600;
    }

    .swal2-content {
        color: #6c757d;
    }

    .swal2-confirm.btn {
        margin-right: 10px !important;
    }

    .swal2-cancel.btn {
        margin-left: 10px !important;
    }

    /* Loading animation */
    .swal2-loader {
        border-color: #435ebe transparent #435ebe transparent;
    }

    /* Success animation */
    .swal2-success-ring {
        border-color: #28a745;
    }

    .swal2-success-fix {
        background-color: #28a745;
    }

    .swal2-success [class^='swal2-success-line'] {
        background-color: #28a745;
    }

    /* Error animation */
    .swal2-error [class^='swal2-x-mark-line'] {
        background-color: #dc3545;
    }
        .modal-image {
            max-width: 100%;
            max-height: 70vh;
            object-fit: contain;
        }
        .img-clickable {
            cursor: pointer;
            transition: transform 0.2s;
        }
        .img-clickable:hover {
            transform: scale(1.05);
        }
        /* Additional modal styling untuk konsistensi dengan theme */
        #imageModal .modal-dialog {
            max-width: 90vw;
        }

        #imageModal .modal-content {
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.15);
        }

        #imageModal .modal-header {
            background-color: #435ebe;
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            border-bottom: none;
        }

        #imageModal .modal-title {
            color: white;
            font-weight: 600;
        }

        #imageModal .btn-close {
            filter: invert(1);
        }

        #imageModal .modal-body {
            padding: 20px;
            text-align: center;
        }

        .image-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 2px solid #dee2e6;
        }

        #imageModal .modal-footer {
            border-top: 1px solid #dee2e6;
            justify-content: center;
            padding: 15px;
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>
    <!-- Modal untuk menampilkan gambar -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Gambar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Image" class="modal-image">
                    <div id="modalImageInfo" class="mt-3"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/static/js/initTheme.js"></script>
    <div id="app">
        <div id="sidebar">
            <div class="sidebar-wrapper active">
    <div class="sidebar-header position-relative">
        <div class="d-flex justify-content-between align-items-center">
            <div class="logo">
                <a href="index.php">Memoar</a>
            </div>
            <div class="theme-toggle d-flex gap-2  align-items-center mt-2">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true"
                    role="img" class="iconify iconify--system-uicons" width="20" height="20"
                    preserveAspectRatio="xMidYMid meet" viewBox="0 0 21 21">
                    <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2"
                            opacity=".3"></path>
                        <g transform="translate(-210 -1)">
                            <path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path>
                            <circle cx="220.5" cy="11.5" r="4"></circle>
                            <path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2"></path>
                        </g>
                    </g>
                </svg>
                <div class="form-check form-switch fs-6">
                    <input class="form-check-input  me-0" type="checkbox" id="toggle-dark" style="cursor: pointer">
                    <label class="form-check-label"></label>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true"
                    role="img" class="iconify iconify--mdi" width="20" height="20" preserveAspectRatio="xMidYMid meet"
                    viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.53-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z">
                    </path>
                </svg>
            </div>
            <div class="sidebar-toggler  x">
                <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
            </div>
        </div>
    </div>
    <div class="sidebar-menu">
        <ul class="menu">
            <li class="sidebar-title">Menu</li>
            
            <li
                class="sidebar-item active ">
                <a href="index.php" class='sidebar-link'>
                    <i class="bi bi-envelope-arrow-up-fill"></i>
                    <span>Pemesanan Masuk</span>
                </a>
                

            </li>

            <li
                class="sidebar-item  ">
                <a href="proses-pemesanan.php" class='sidebar-link'>
                    <i class="bi bi-hourglass-split"></i>
                    <span>Proses Pemesanan</span>
                </a>

            </li>

            <li
                class="sidebar-item  ">
                <a href="produk.php" class='sidebar-link'>
                    <i class="bi bi-database-fill"></i>
                    <span>Produk</span>
                </a>
                

            </li>

            <li
                class="sidebar-item  ">
                <a href="pengguna.php" class='sidebar-link'>
                    <i class="bi bi-people"></i>
                    <span>Pengguna</span>
                </a>
                

            </li>

            <li
                class="sidebar-item  ">
                <a href="../logout.php" class='sidebar-link'>
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Keluar</span>
                </a>
                

            </li>
            
        </ul>
    </div>
</div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            
            <div class="page-title">
                <div class="row">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3>Pemesanan Masuk</h3>
                        <p class="text-subtitle text-muted">Data Pemesanan Masuk</p>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Pemesanan Masuk</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Pemesanan Masuk</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="page-content"> 
                <section class="section">
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">Data Pemesanan Masuk</h5>
                                </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="pemesananTable">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Order ID</th>
                                                <th>Tanggal</th>
                                                <th>Pelanggan</th>
                                                <th>Produk</th>
                                                <th>Gambar Produk</th>
                                                <th>Custom Text</th>
                                                <th>Custom Image</th>
                                                <th>Preview</th>
                                                <th>Qty</th>
                                                <th>Harga Item</th>
                                                <th>Total Harga</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($grouped_orders)): ?>
                                                <?php foreach ($grouped_orders as $order): ?>
                                                    <tr>
                                                        <td>#<?= $order['order_id'] ?></td>
                                                        <td><?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></td>
                                                        <td>
                                                            <div>
                                                                <strong><?= htmlspecialchars($order['user_name']) ?></strong><br>
                                                                <small class="text-muted"><?= htmlspecialchars($order['user_email']) ?></small>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <?php if (!empty($order['items'])): ?>
                                                                <?php if (count($order['items']) == 1): ?>
                                                                    <!-- Jika hanya 1 item, tampilkan langsung -->
                                                                    <?= htmlspecialchars($order['items'][0]['product_name']) ?>
                                                                <?php else: ?>
                                                                    <!-- Jika lebih dari 1 item, tampilkan dalam dropdown -->
                                                                    <div class="dropdown">
                                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                                            <?= count($order['items']) ?> Items
                                                                        </button>
                                                                        <ul class="dropdown-menu">
                                                                            <?php foreach ($order['items'] as $item): ?>
                                                                                <li><span class="dropdown-item-text"><?= htmlspecialchars($item['product_name']) ?></span></li>
                                                                            <?php endforeach; ?>
                                                                        </ul>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if (!empty($order['items'])): ?>
                                                                <?php if (count($order['items']) == 1): ?>
                                                                    <!-- Jika hanya 1 item, tampilkan langsung -->
                                                                    <?php if (!empty($order['items'][0]['product_image'])): ?>
                                                                        <img src="<?= htmlspecialchars($order['items'][0]['product_image']) ?>" 
                                                                            alt="Product Image" 
                                                                            class="img-thumbnail img-clickable" 
                                                                            style="width: 60px; height: 60px; object-fit: cover;"
                                                                            onclick="showImageModal('<?= htmlspecialchars($order['items'][0]['product_image']) ?>', 'Gambar Produk - <?= htmlspecialchars($order['items'][0]['product_name']) ?>', 'Order #<?= $order['order_id'] ?>')">
                                                                    <?php else: ?>
                                                                        <span class="text-muted">-</span>
                                                                    <?php endif; ?>
                                                                <?php else: ?>
                                                                    <!-- Jika lebih dari 1 item, tampilkan dalam dropdown -->
                                                                    <div class="dropdown">
                                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                                            Lihat Gambar
                                                                        </button>
                                                                        <ul class="dropdown-menu">
                                                                            <?php foreach ($order['items'] as $index => $item): ?>
                                                                                <li class="dropdown-item-text">
                                                                                    <strong><?= htmlspecialchars($item['product_name']) ?></strong><br>
                                                                                    <?php if (!empty($item['product_image'])): ?>
                                                                                        <img src="<?= htmlspecialchars($item['product_image']) ?>" 
                                                                                            alt="Product Image" 
                                                                                            class="img-thumbnail mt-1 img-clickable" 
                                                                                            style="width: 50px; height: 50px; object-fit: cover;"
                                                                                            onclick="showImageModal('<?= htmlspecialchars($item['product_image']) ?>', 'Gambar Produk - <?= htmlspecialchars($item['product_name']) ?>', 'Order #<?= $order['order_id'] ?>')">
                                                                                    <?php else: ?>
                                                                                        <span class="text-muted">Tidak ada gambar</span>
                                                                                    <?php endif; ?>
                                                                                </li>
                                                                                <?php if ($index < count($order['items']) - 1): ?>
                                                                                    <li><hr class="dropdown-divider"></li>
                                                                                <?php endif; ?>
                                                                            <?php endforeach; ?>
                                                                        </ul>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if (!empty($order['items'])): ?>
                                                                <?php if (count($order['items']) == 1): ?>
                                                                    <!-- Jika hanya 1 item, tampilkan langsung -->
                                                                    <?= !empty($order['items'][0]['custom_text']) ? htmlspecialchars($order['items'][0]['custom_text']) : '-' ?>
                                                                <?php else: ?>
                                                                    <!-- Jika lebih dari 1 item, tampilkan dalam dropdown -->
                                                                    <div class="dropdown">
                                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                                            Lihat Teks
                                                                        </button>
                                                                        <ul class="dropdown-menu">
                                                                            <?php foreach ($order['items'] as $index => $item): ?>
                                                                                <li class="dropdown-item-text">
                                                                                    <strong><?= htmlspecialchars($item['product_name']) ?></strong><br>
                                                                                    <span class="text-muted">
                                                                                        <?= !empty($item['custom_text']) ? htmlspecialchars($item['custom_text']) : 'Tidak ada teks kustom' ?>
                                                                                    </span>
                                                                                </li>
                                                                                <?php if ($index < count($order['items']) - 1): ?>
                                                                                    <li><hr class="dropdown-divider"></li>
                                                                                <?php endif; ?>
                                                                            <?php endforeach; ?>
                                                                        </ul>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if (!empty($order['items'])): ?>
                                                                <?php if (count($order['items']) == 1): ?>
                                                                    <!-- Jika hanya 1 item, tampilkan langsung -->
                                                                    <?php if (!empty($order['items'][0]['custom_image'])): ?>
                                                                        <img src="../uploads/custom/<?= htmlspecialchars($order['items'][0]['custom_image']) ?>" 
                                                                            alt="Custom Image" 
                                                                            class="img-thumbnail img-clickable" 
                                                                            style="width: 50px; height: 50px; object-fit: cover;"
                                                                            onclick="showImageModal('../uploads/custom/<?= htmlspecialchars($order['items'][0]['custom_image']) ?>', 'Gambar Kustom - <?= htmlspecialchars($order['items'][0]['product_name']) ?>', 'Order #<?= $order['order_id'] ?>')">
                                                                    <?php else: ?>
                                                                        <span class="text-muted">-</span>
                                                                    <?php endif; ?>
                                                                <?php else: ?>
                                                                    <!-- Jika lebih dari 1 item, tampilkan dalam dropdown -->
                                                                    <div class="dropdown">
                                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                                            Lihat Gambar
                                                                        </button>
                                                                        <ul class="dropdown-menu">
                                                                            <?php foreach ($order['items'] as $index => $item): ?>
                                                                                <li class="dropdown-item-text">
                                                                                    <strong><?= htmlspecialchars($item['product_name']) ?></strong><br>
                                                                                    <?php if (!empty($item['custom_image'])): ?>
                                                                                        <img src="../uploads/custom/<?= htmlspecialchars($item['custom_image']) ?>" 
                                                                                            alt="Custom Image" 
                                                                                            class="img-thumbnail mt-1 img-clickable" 
                                                                                            style="width: 50px; height: 50px; object-fit: cover;"
                                                                                            onclick="showImageModal('../uploads/custom/<?= htmlspecialchars($item['custom_image']) ?>', 'Gambar Kustom - <?= htmlspecialchars($item['product_name']) ?>', 'Order #<?= $order['order_id'] ?>')">
                                                                                    <?php else: ?>
                                                                                        <span class="text-muted">Tidak ada gambar kustom</span>
                                                                                    <?php endif; ?>
                                                                                </li>
                                                                                <?php if ($index < count($order['items']) - 1): ?>
                                                                                    <li><hr class="dropdown-divider"></li>
                                                                                <?php endif; ?>
                                                                            <?php endforeach; ?>
                                                                        </ul>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if (!empty($order['items'])): ?>
                                                                <?php if (count($order['items']) == 1): ?>
                                                                    <!-- Jika hanya 1 item, tampilkan langsung -->
                                                                    <?php if (!empty($order['items'][0]['preview_image'])): ?>
                                                                        <img src="../images/custom-candles/<?= htmlspecialchars($order['items'][0]['preview_image']) ?>" 
                                                                            alt="Preview Image" 
                                                                            class="img-thumbnail img-clickable" 
                                                                            style="width: 50px; height: 50px; object-fit: cover;"
                                                                            onclick="showImageModal('../images/custom-candles/<?= htmlspecialchars($order['items'][0]['preview_image']) ?>', 'Preview Gambar - <?= htmlspecialchars($order['items'][0]['product_name']) ?>', 'Order #<?= $order['order_id'] ?>')">
                                                                    <?php else: ?>
                                                                        <span class="text-muted">-</span>
                                                                    <?php endif; ?>
                                                                <?php else: ?>
                                                                    <!-- Jika lebih dari 1 item, tampilkan dalam dropdown -->
                                                                    <div class="dropdown">
                                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                                            Lihat Preview
                                                                        </button>
                                                                        <ul class="dropdown-menu">
                                                                            <?php foreach ($order['items'] as $index => $item): ?>
                                                                                <li class="dropdown-item-text">
                                                                                    <strong><?= htmlspecialchars($item['product_name']) ?></strong><br>
                                                                                    <?php if (!empty($item['preview_image'])): ?>
                                                                                        <img src="../images/custom-candles/<?= htmlspecialchars($item['preview_image']) ?>" 
                                                                                            alt="Preview Image" 
                                                                                            class="img-thumbnail mt-1 img-clickable" 
                                                                                            style="width: 50px; height: 50px; object-fit: cover;"
                                                                                            onclick="showImageModal('../images/custom-candles/<?= htmlspecialchars($item['preview_image']) ?>', 'Preview Gambar - <?= htmlspecialchars($item['product_name']) ?>', 'Order #<?= $order['order_id'] ?>')">
                                                                                    <?php else: ?>
                                                                                        <span class="text-muted">Tidak ada preview</span>
                                                                                    <?php endif; ?>
                                                                                </li>
                                                                                <?php if ($index < count($order['items']) - 1): ?>
                                                                                    <li><hr class="dropdown-divider"></li>
                                                                                <?php endif; ?>
                                                                            <?php endforeach; ?>
                                                                        </ul>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if (!empty($order['items'])): ?>
                                                                <?php if (count($order['items']) == 1): ?>
                                                                    <!-- Jika hanya 1 item, tampilkan langsung -->
                                                                    <?= $order['items'][0]['qty'] ?>
                                                                <?php else: ?>
                                                                    <!-- Jika lebih dari 1 item, tampilkan dalam dropdown -->
                                                                    <div class="dropdown">
                                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                                            <?= array_sum(array_column($order['items'], 'qty')) ?> Total
                                                                        </button>
                                                                        <ul class="dropdown-menu">
                                                                            <?php foreach ($order['items'] as $item): ?>
                                                                                <li class="dropdown-item-text">
                                                                                    <strong><?= htmlspecialchars($item['product_name']) ?></strong><br>
                                                                                    <span class="text-muted">Qty: <?= $item['qty'] ?></span>
                                                                                </li>
                                                                            <?php endforeach; ?>
                                                                        </ul>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if (!empty($order['items'])): ?>
                                                                <?php if (count($order['items']) == 1): ?>
                                                                    <!-- Jika hanya 1 item, tampilkan langsung -->
                                                                    Rp <?= number_format($order['items'][0]['item_price'], 0, ',', '.') ?>
                                                                <?php else: ?>
                                                                    <!-- Jika lebih dari 1 item, tampilkan dalam dropdown -->
                                                                    <div class="dropdown">
                                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                                            Lihat Harga
                                                                        </button>
                                                                        <ul class="dropdown-menu">
                                                                            <?php foreach ($order['items'] as $item): ?>
                                                                                <li class="dropdown-item-text">
                                                                                    <strong><?= htmlspecialchars($item['product_name']) ?></strong><br>
                                                                                    <span class="text-muted">Rp <?= number_format($item['item_price'], 0, ',', '.') ?></span>
                                                                                </li>
                                                                            <?php endforeach; ?>
                                                                        </ul>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>Rp <?= number_format($order['total_price'], 0, ',', '.') ?></td>
                                                        <td>
                                                            <?php if ($order['status'] == 'Ditolak'): ?>
                                                                <span class="badge bg-danger">
                                                                    <?= $order['status'] ?>
                                                                </span>
                                                            <?php else: ?>
                                                                <span class="badge bg-warning text-dark">
                                                                    <?= $order['status'] ?>
                                                                </span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if ($order['status'] != 'Ditolak'): ?>
                                                                <div class="btn-group" role="group">
                                                                    <button type="button" 
                                                                            class="btn btn-success btn-sm" 
                                                                            onclick="updateStatus(<?= $order['order_id'] ?>, 'Diproses')"
                                                                            title="Terima Pesanan">
                                                                        <i class="bi bi-check-circle"></i> Terima
                                                                    </button>
                                                                    <button type="button" 
                                                                            class="btn btn-danger btn-sm" 
                                                                            onclick="updateStatus(<?= $order['order_id'] ?>, 'Ditolak')"
                                                                            title="Tolak Pesanan">
                                                                        <i class="bi bi-x-circle"></i> Tolak
                                                                    </button>
                                                                </div>
                                                            <?php else: ?>
                                                                <span class="text-muted">Tidak ada aksi</span>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="13" class="text-center text-muted">
                                                        <i class="bi bi-inbox"></i><br>
                                                        Tidak ada pemesanan masuk
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            </div>
                            </div>
                        </div>
                            <!-- Modal untuk menampilkan gambar -->
                        <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="imageModalLabel">Preview Gambar</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="loading-spinner" id="loadingSpinner">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                        </div>
                                        <div class="image-info">
                                            <strong id="imageDescription">Deskripsi Gambar</strong><br>
                                            <small class="text-muted" id="imageOrderInfo">Informasi Order</small>
                                        </div>
                                        <img id="modalImage" src="" alt="Preview Image" class="modal-image">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-primary" id="downloadBtn">
                                            <i class="bi bi-download"></i> Download Gambar
                                        </button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            <i class="bi bi-x-circle"></i> Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                </section>
            </div>

            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>2025 &copy; Memoar</p>
                    </div>
                    <div class="float-end">
                        <p>UAS <span class="text-danger">Technopreneurship</span></p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/static/js/components/dark.js"></script>
    <script src="assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/compiled/js/app.js"></script>

    <!-- SweetAlert2 CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.all.min.js"></script>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#pemesananTable').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
            },
            columnDefs: [
                {
                    targets: [4, 6, 7, 12], // Kolom gambar dan aksi
                    orderable: false
                },
                {
                    targets: 12, // Kolom aksi
                    className: 'text-center'
                }
            ],
            order: [[1, 'desc']] // Sort by tanggal descending
        });
    });

    // Fungsi untuk update status pesanan
    function updateStatus(orderId, status) {
        // Validasi input
        if (!orderId || orderId <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Order ID tidak valid'
            });
            return;
        }

        if (!status || !['Diproses', 'Ditolak'].includes(status)) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Status tidak valid'
            });
            return;
        }

        // Konfirmasi aksi
        const actionText = status === 'Diproses' ? 'menerima' : 'menolak';
        const iconType = status === 'Diproses' ? 'success' : 'warning';
        
        Swal.fire({
            title: `Konfirmasi ${actionText.charAt(0).toUpperCase() + actionText.slice(1)} Pesanan`,
            text: `Apakah Anda yakin ingin ${actionText} pesanan #${orderId}?`,
            icon: iconType,
            showCancelButton: true,
            confirmButtonColor: status === 'Diproses' ? '#28a745' : '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: `Ya, ${actionText.charAt(0).toUpperCase() + actionText.slice(1)}!`,
            cancelButtonText: 'Batal',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return performStatusUpdate(orderId, status);
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed && result.value && result.value.success) {
                // Berhasil update
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: result.value.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    // Refresh halaman atau update table
                    location.reload();
                });
            }
        });
    }

    // Fungsi untuk melakukan AJAX request
    function performStatusUpdate(orderId, status) {
        return new Promise((resolve, reject) => {
            // Disable semua tombol aksi untuk order ini
            const buttons = document.querySelectorAll(`button[onclick*="${orderId}"]`);
            buttons.forEach(btn => {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Processing...';
            });

            // Prepare form data
            const formData = new FormData();
            formData.append('order_id', orderId);
            formData.append('status', status);

            // AJAX request
            fetch('update_order_status.php', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                // Debug: Log response details
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                // Get response text first
                return response.text();
            })
            .then(responseText => {
                console.log('Raw response:', responseText);
                
                // Try to parse as JSON
                let data;
                try {
                    data = JSON.parse(responseText);
                } catch (jsonError) {
                    console.error('JSON Parse Error:', jsonError);
                    console.error('Response text:', responseText);
                    
                    // Check if response contains HTML error
                    if (responseText.includes('<br />') || responseText.includes('<b>')) {
                        throw new Error('Server mengeluarkan error HTML. Periksa log server untuk detail.');
                    } else if (responseText.trim() === '') {
                        throw new Error('Server mengembalikan response kosong');
                    } else {
                        throw new Error('Response tidak dalam format JSON yang valid');
                    }
                }
                
                if (data.success) {
                    resolve(data);
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan tidak diketahui');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                
                // Re-enable buttons
                buttons.forEach(btn => {
                    btn.disabled = false;
                    if (btn.onclick.toString().includes('Diproses')) {
                        btn.innerHTML = '<i class="bi bi-check-circle"></i> Terima';
                    } else {
                        btn.innerHTML = '<i class="bi bi-x-circle"></i> Tolak';
                    }
                });

                // Show error message
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: error.message || 'Terjadi kesalahan sistem',
                    confirmButtonText: 'OK',
                    footer: 'Periksa console browser untuk detail error'
                });
                
                reject(error);
            });
        });
    }

    // Fungsi untuk refresh data tanpa reload halaman (optional)
    function refreshOrderTable() {
        // Implementasi untuk refresh table via AJAX jika diperlukan
        const tableBody = document.querySelector('tbody');
        if (tableBody) {
            // Show loading state
            tableBody.innerHTML = '<tr><td colspan="13" class="text-center"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>';
            
            // Fetch updated data
            fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(data => {
                // Parse and update table content
                const parser = new DOMParser();
                const doc = parser.parseFromString(data, 'text/html');
                const newTableBody = doc.querySelector('tbody');
                if (newTableBody) {
                    tableBody.innerHTML = newTableBody.innerHTML;
                }
            })
            .catch(error => {
                console.error('Error refreshing table:', error);
                location.reload(); // Fallback to full page reload
            });
        }
    }

    // Event listener untuk DOMContentLoaded
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips if using Bootstrap
        if (typeof bootstrap !== 'undefined') {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }

        // Add keyboard shortcuts (optional)
        document.addEventListener('keydown', function(e) {
            // Ctrl + R untuk refresh
            if (e.ctrlKey && e.key === 'r') {
                e.preventDefault();
                location.reload();
            }
        });
    });

    // Fungsi untuk handle session timeout
    function handleSessionTimeout() {
        Swal.fire({
            icon: 'warning',
            title: 'Sesi Berakhir',
            text: 'Sesi login Anda telah berakhir. Silakan login kembali.',
            confirmButtonText: 'Login Kembali'
        }).then(() => {
            window.location.href = 'login.php';
        });
    }

    // Check session status secara berkala (optional)
    setInterval(function() {
        fetch('check_session.php')
            .then(response => response.json())
            .then(data => {
                if (!data.valid) {
                    handleSessionTimeout();
                }
            })
            .catch(error => {
                console.error('Error checking session:', error);
            });
    }, 300000); // Check every 5 minutes
    </script>
        <!-- Bootstrap 5 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    <script>
        /**
         * Fungsi untuk menampilkan modal dengan gambar
         * @param {string} imageSrc - URL gambar yang akan ditampilkan
         * @param {string} imageTitle - Judul/deskripsi gambar
         * @param {string} orderInfo - Informasi order terkait
         */
        function showImageModal(imageSrc, imageTitle, orderInfo) {
            const modalImage = document.getElementById('modalImage');
            const imageDescription = document.getElementById('imageDescription');
            const imageOrderInfo = document.getElementById('imageOrderInfo');
            const downloadBtn = document.getElementById('downloadBtn');
            const loadingSpinner = document.getElementById('loadingSpinner');
            
            // Show loading spinner
            loadingSpinner.style.display = 'block';
            modalImage.style.display = 'none';
            
            // Update konten modal
            imageDescription.textContent = imageTitle;
            imageOrderInfo.textContent = orderInfo;
            
            // Set gambar
            modalImage.src = imageSrc;
            modalImage.alt = imageTitle;
            
            // Set fungsi download
            downloadBtn.onclick = function() {
                downloadImage(imageSrc, imageTitle);
            };
            
            // Handle when image loads
            modalImage.onload = function() {
                loadingSpinner.style.display = 'none';
                modalImage.style.display = 'block';
            };
            
            // Handle error loading image
            modalImage.onerror = function() {
                loadingSpinner.style.display = 'none';
                modalImage.style.display = 'block';
                modalImage.src = 'https://via.placeholder.com/400x300/cccccc/666666?text=Gambar+Tidak+Ditemukan';
                imageDescription.textContent = 'Gambar tidak dapat dimuat';
            };
            
            // Tampilkan modal
            const modal = new bootstrap.Modal(document.getElementById('imageModal'));
            modal.show();
        }
        
        /**
         * Fungsi untuk mendownload gambar
         * @param {string} imageSrc - URL gambar
         * @param {string} fileName - Nama file untuk download
         */
        function downloadImage(imageSrc, fileName) {
            const link = document.createElement('a');
            link.href = imageSrc;
            
            // Set nama file (hapus karakter yang tidak diizinkan)
            const cleanFileName = fileName.replace(/[^a-z0-9]/gi, '_').toLowerCase();
            link.download = cleanFileName + '.jpg';
            
            // Trigger download
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
        
        // Event listener untuk menutup modal dengan ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modal = bootstrap.Modal.getInstance(document.getElementById('imageModal'));
                if (modal) {
                    modal.hide();
                }
            }
        });
        
        // Reset modal ketika ditutup
        document.getElementById('imageModal').addEventListener('hidden.bs.modal', function() {
            const modalImage = document.getElementById('modalImage');
            const loadingSpinner = document.getElementById('loadingSpinner');
            
            modalImage.src = '';
            loadingSpinner.style.display = 'none';
        });
    </script>
</body>

</html>