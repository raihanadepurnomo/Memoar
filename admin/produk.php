<?php
session_start(); // Mulai session

include '../koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    // Jika belum login, redirect ke halaman login
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memoar - Produk</title>
    
    
    
    <link rel="shortcut icon" href="./assets/compiled/svg/favicon.svg" type="image/x-icon">
    <link rel="shortcut icon" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACEAAAAiCAYAAADRcLDBAAAEs2lUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIgogICAgeG1sbnM6ZXhpZj0iaHR0cDovL25zLmFkb2JlLmNvbS9leGlmLzEuMC8iCiAgICB4bWxuczp0aWZmPSJodHRwOi8vbnMuYWRvYmUuY29tL3RpZmYvMS4wLyIKICAgIHhtbG5zOnBob3Rvc2hvcD0iaHR0cDovL25zLmFkb2JlLmNvbS9waG90b3Nob3AvMS4wLyIKICAgIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIKICAgIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIgogICAgeG1sbnM6c3RFdnQ9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZUV2ZW50IyIKICAgZXhpZjpQaXhlbFhEaW1lbnNpb249IjMzIgogICBleGlmOlBpeGVsWURpbWVuc2lvbj0iMzQiCiAgIGV4aWY6Q29sb3JTcGFjZT0iMSIKICAgdGlmZjpJbWFnZVdpZHRoPSIzMyIKICAgdGlmZjpJbWFnZUxlbmd0aD0iMzQiCiAgIHRpZmY6UmVzb2x1dGlvblVuaXQ9IjIiCiAgIHRpZmY6WFJlc29sdXRpb249Ijk2LjAiCiAgIHRpZmY6WVJlc29sdXRpb249Ijk2LjAiCiAgIHBob3Rvc2hvcDpDb2xvck1vZGU9IjMiCiAgIHBob3Rvc2hvcDpJQ0NQcm9maWxlPSJzUkdCIElFQzYxOTY2LTIuMSIKICAgeG1wOk1vZGlmeURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiCiAgIHhtcDpNZXRhZGF0YURhdGU9IjIwMjItMDMtMzFUMTA6NTA6MjMrMDI6MDAiPgogICA8eG1wTU06SGlzdG9yeT4KICAgIDxyZGY6U2VxPgogICAgIDxyZGY6bGkKICAgICAgc3RFdnQ6YWN0aW9uPSJwcm9kdWNlZCIKICAgICAgc3RFdnQ6c29mdHdhcmVBZ2VudD0iQWZmaW5pdHkgRGVzaWduZXIgMS4xMC4xIgogICAgICBzdEV2dDp3aGVuPSIyMDIyLTAzLTMxVDEwOjUwOjIzKzAyOjAwIi8+CiAgICA8L3JkZjpTZXE+CiAgIDwveG1wTU06SGlzdG9yeT4KICA8L3JkZjpEZXNjcmlwdGlvbj4KIDwvcmRmOlJERj4KPC94OnhtcG1ldGE+Cjw/eHBhY2tldCBlbmQ9InIiPz5V57uAAAABgmlDQ1BzUkdCIElFQzYxOTY2LTIuMQAAKJF1kc8rRFEUxz9maORHo1hYKC9hISNGTWwsRn4VFmOUX5uZZ36oeTOv954kW2WrKLHxa8FfwFZZK0WkZClrYoOe87ypmWTO7dzzud97z+nec8ETzaiaWd4NWtYyIiNhZWZ2TvE946WZSjqoj6mmPjE1HKWkfdxR5sSbgFOr9Ll/rXoxYapQVik8oOqGJTwqPL5i6Q5vCzeo6dii8KlwpyEXFL519LjLLw6nXP5y2IhGBsFTJ6ykijhexGra0ITl5bRqmWU1fx/nJTWJ7PSUxBbxJkwijBBGYYwhBgnRQ7/MIQIE6ZIVJfK7f/MnyUmuKrPOKgZLpEhj0SnqslRPSEyKnpCRYdXp/9++msneoFu9JgwVT7b91ga+LfjetO3PQ9v+PgLvI1xkC/m5A+h7F32zoLXug38dzi4LWnwHzjeg8UGPGbFfySvuSSbh9QRqZ6H+Gqrm3Z7l9zm+h+iafNUV7O5Bu5z3L/wAdthn7QIme0YAAAAJcEhZcwAADsQAAA7EAZUrDhsAAAJTSURBVFiF7Zi9axRBGIefEw2IdxFBRQsLWUTBaywSK4ubdSGVIY1Y6HZql8ZKCGIqwX/AYLmCgVQKfiDn7jZeEQMWfsSAHAiKqPiB5mIgELWYOW5vzc3O7niHhT/YZvY37/swM/vOzJbIqVq9uQ04CYwCI8AhYAlYAB4Dc7HnrOSJWcoJcBS4ARzQ2F4BZ2LPmTeNuykHwEWgkQGAet9QfiMZjUSt3hwD7psGTWgs9pwH1hC1enMYeA7sKwDxBqjGnvNdZzKZjqmCAKh+U1kmEwi3IEBbIsugnY5avTkEtIAtFhBrQCX2nLVehqyRqFoCAAwBh3WGLAhbgCRIYYinwLolwLqKUwwi9pxV4KUlxKKKUwxC6ZElRCPLYAJxGfhSEOCz6m8HEXvOB2CyIMSk6m8HoXQTmMkJcA2YNTHm3congOvATo3tE3A29pxbpnFzQSiQPcB55IFmFNgFfEQeahaAGZMpsIJIAZWAHcDX2HN+2cT6r39GxmvC9aPNwH5gO1BOPFuBVWAZue0vA9+A12EgjPadnhCuH1WAE8ivYAQ4ohKaagV4gvxi5oG7YSA2vApsCOH60WngKrA3R9IsvQUuhIGY00K4flQG7gHH/mLytB4C42EgfrQb0mV7us8AAMeBS8mGNMR4nwHamtBB7B4QRNdaS0M8GxDEog7iyoAguvJ0QYSBuAOcAt71Kfl7wA8DcTvZ2KtOlJEr+ByyQtqqhTyHTIeB+ONeqi3brh+VgIN0fohUgWGggizZFTplu12yW8iy/YLOGWMpDMTPXnl+Az9vj2HERYqPAAAAAElFTkSuQmCC" type="image/png">
    
    <link rel="stylesheet" href="./assets/compiled/css/app.css">
    <link rel="stylesheet" href="./assets/compiled/css/app-dark.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet" />
</head>

<body>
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
                class="sidebar-item ">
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
                class="sidebar-item active ">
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
            
        <div class="page-heading">
            <div class="page-title">
                <div class="row">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3>Produk</h3>
                        <p class="text-subtitle text-muted">Data Produk</p>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Pemesanan Masuk</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Produk</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        <?php
        // Asumsi koneksi sudah dilakukan sebelumnya di $conn
        ?>

        <section class="section">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title">Data Produk Lilin</h5>
                        <button class="btn btn-success rounded-pill px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Produk Lilin
                        </button>
                        </div>
                        <div class="card-body">
                            <?php
                            $query = "SELECT * FROM products";
                            $result = mysqli_query($conn, $query);

                            if (mysqli_num_rows($result) > 0): ?>
                                <div class="table-responsive">
                                    <table id="produkTable" class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Deskripsi</th>
                                                <th>Qty</th>
                                                <th>Harga</th>
                                                <th>Musiman</th>
                                                <th>Tema</th>
                                                <th>Periode</th>
                                                <th>Gambar</th>
                                                <th>Dibuat Pada</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= htmlspecialchars($row['name']); ?></td>
                                                <td><?= htmlspecialchars($row['description']); ?></td>
                                                <td><?= htmlspecialchars($row['qty']); ?></td>
                                                <td>Rp <?= number_format($row['price'], 2, ',', '.'); ?></td>
                                                <td><?= $row['is_seasonal'] ? 'Ya' : 'Tidak'; ?></td>
                                                <td><?= $row['seasonal_theme'] ?? '-'; ?></td>
                                                <td>
                                                    <?php
                                                        if ($row['is_seasonal']) {
                                                            echo date('d M Y', strtotime($row['seasonal_start'])) . ' - ' . date('d M Y', strtotime($row['seasonal_end']));
                                                        } else {
                                                            echo '-';
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php if ($row['image']): ?>
                                                        <img src="<?= $row['image']; ?>" alt="gambar" width="60" class="img-clickable" style="cursor: pointer;">
                                                    <?php else: ?>
                                                        Tidak ada
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= date('d M Y H:i', strtotime($row['created_at'])); ?></td>
                                                <td>
                                                    <button class="btn btn-primary btn-sm me-1" onclick="editProduk(<?= $row['product_id']; ?>)" title="Edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <button class="btn btn-danger btn-sm" onclick="hapusProduk(<?= $row['product_id']; ?>)" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning text-center">
                                    Belum ada data produk lilin yang tersedia.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Modal Tambah Produk -->
        <div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-labelledby="modalTambahProdukLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
            <form id="formTambahProduk" enctype="multipart/form-data">
                <div class="modal-header">
                <h5 class="modal-title" id="modalTambahProdukLabel">Tambah Produk Lilin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                <div class="container-fluid">
                    <div class="row g-3 mb-2">
                    <div class="col-md-6">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga</label>
                        <input type="number" class="form-control" name="price" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" rows="3" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Qty</label>
                        <input type="number" class="form-control" name="qty" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Musiman?</label>
                        <select name="is_seasonal" class="form-select" onchange="toggleSeasonalFields(this.value)">
                        <option value="0">Tidak</option>
                        <option value="1">Ya</option>
                        </select>
                    </div>
                    </div>

                    <div class="row g-3 mb-2" id="seasonalFields" style="display: none;">
                    <div class="col-md-6">
                        <label class="form-label">Tema Musiman</label>
                        <input type="text" class="form-control" name="seasonal_theme">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" name="seasonal_start">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Berakhir</label>
                        <input type="date" class="form-control" name="seasonal_end">
                    </div>
                    </div>

                    <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Gambar Produk</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                    </div>
                    </div>
                </div> <!-- .container-fluid -->
                </div>

                <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
            </div>
        </div>
        </div>

        <!-- Modal Preview Gambar -->
        <div class="modal fade" id="previewGambarModal" tabindex="-1" aria-labelledby="previewGambarLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
            <div class="modal-body text-center">
                <img id="previewGambar" src="" alt="Preview Gambar" class="img-fluid rounded">
            </div>
            </div>
        </div>
        </div>

        <!-- Modal Edit Produk -->
        <div class="modal fade" id="modalEditProduk" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="formEditProduk" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="modalEditLabel">Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                <input type="hidden" name="product_id" id="editId">
                <div class="mb-3">
                    <label for="editName" class="form-label">Nama Produk</label>
                    <input type="text" class="form-control" id="editName" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="editDescription" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="editDescription" name="description" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="editQty" class="form-label">Stok</label>
                    <input type="number" class="form-control" id="editQty" name="qty" required>
                </div>
                <div class="mb-3">
                    <label for="editPrice" class="form-label">Harga</label>
                    <input type="number" class="form-control" id="editPrice" name="price" required>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="editIsSeasonal" name="is_seasonal" value="1">
                    <label class="form-check-label" for="editIsSeasonal">Produk Musiman?</label>
                </div>

                <div id="editSeasonalFields" style="display: none; flex-direction: column; gap: 10px;">
                    <div class="mb-3">
                    <label for="editSeasonalTheme" class="form-label">Tema Musiman</label>
                    <input type="text" class="form-control" name="seasonal_theme" id="editSeasonalTheme">
                    </div>
                    <div class="mb-3">
                    <label for="editSeasonalStart" class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" name="seasonal_start" id="editSeasonalStart">
                    </div>
                    <div class="mb-3">
                    <label for="editSeasonalEnd" class="form-label">Tanggal Selesai</label>
                    <input type="date" class="form-control" name="seasonal_end" id="editSeasonalEnd">
                    </div>
                </div>
                </div>
                <div class="modal-footer">
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </div>
            </form>
        </div>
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
    <script src="assets/static/js/components/dark.js"></script>
    <script src="assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    
    
    <script src="assets/compiled/js/app.js"></script>
    
    <!-- Load JS jQuery, DataTables, SweetAlert2 -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function () {
            $('#produkTable').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    },
                    zeroRecords: "Tidak ditemukan data yang cocok",
                    emptyTable: "Tidak ada data dalam tabel"
                }
            });
        });
    </script>
    <script>
    function toggleSeasonalFields(value) {
        document.getElementById('seasonalFields').style.display = (value == "1") ? 'flex' : 'none';
    }

    $('#formTambahProduk').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            url: 'tambah_produk.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.trim() === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Produk lilin berhasil ditambahkan.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    setTimeout(() => {
                        $('#modalTambahProduk').modal('hide');
                        $('#formTambahProduk')[0].reset();
                        // Optional fallback
                        location.reload(); 
                    }, 2000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Produk gagal ditambahkan.',
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat mengirim data.',
                });
            }
        });
    });
    </script>
    <script>
    $(document).on('click', '.img-clickable', function() {
        var src = $(this).attr('src');
        $('#previewGambar').attr('src', src);
        $('#previewGambarModal').modal('show');
    });
    </script>
    <script>
    function editProduk(id) {
        $.get('get_produk.php?product_id=' + id, function(data) {
            var produk = JSON.parse(data);

            $('#editId').val(produk.product_id);
            $('#editName').val(produk.name);
            $('#editDescription').val(produk.description);
            $('#editQty').val(produk.qty);
            $('#editPrice').val(produk.price);

            // Handle checkbox seasonal
            const isSeasonal = produk.is_seasonal == 1;
            $('#editIsSeasonal').prop('checked', isSeasonal);
            toggleSeasonalFieldsEdit(isSeasonal);

            $('#editSeasonalTheme').val(produk.seasonal_theme || '');
            $('#editSeasonalStart').val(produk.seasonal_start || '');
            $('#editSeasonalEnd').val(produk.seasonal_end || '');

            $('#modalEditProduk').modal('show');
        });
    }

    // Fungsi toggle untuk edit modal
    function toggleSeasonalFieldsEdit(show) {
        if (show) {
            $('#editSeasonalFields').css('display', 'flex');
        } else {
            $('#editSeasonalFields').hide();
            $('#editSeasonalTheme').val('');
            $('#editSeasonalStart').val('');
            $('#editSeasonalEnd').val('');
        }
    }

    // Checkbox listener khusus edit
    $('#editIsSeasonal').on('change', function () {
        toggleSeasonalFieldsEdit(this.checked);
    });

    $('#formEditProduk').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        // Kirim nilai boolean dari checkbox is_seasonal
        if (!formData.has('is_seasonal')) {
            formData.append('is_seasonal', 0);
        }

        $.ajax({
            url: 'edit_produk.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.trim() === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Produk berhasil diperbarui.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    setTimeout(() => {
                        $('#modalEditProduk').modal('hide');
                        $('#formEditProduk')[0].reset();
                        location.reload(); // reload halaman agar data di tabel diperbarui
                    }, 2000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Gagal memperbarui produk.',
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat mengirim data.',
                });
            }
        });
    });

    function hapusProduk(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data akan dihapus secara permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e3342f',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('hapus_produk.php', { id: id }, function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Dihapus!',
                        text: 'Produk telah dihapus.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    setTimeout(() => {
                        location.reload(); // reload halaman setelah 2 detik
                    }, 2000);
                }).fail(function() {
                    Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus.', 'error');
                });
            }
        });
    }
    </script>


</body>

</html>