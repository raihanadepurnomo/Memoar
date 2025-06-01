<?php
// Koneksi database
include '../koneksi.php'; // Pastikan $conn terdefinisi di file ini

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Ambil nama file gambar untuk dihapus dari folder
    $query = mysqli_query($conn, "SELECT image FROM products WHERE product_id = $id");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        // Hapus gambar jika ada
        if (!empty($data['image']) && file_exists($data['image'])) {
            unlink($data['image']);
        }

        // Hapus data dari tabel products
        $delete = mysqli_query($conn, "DELETE FROM products WHERE product_id = $id");

        if ($delete) {
            echo json_encode(['status' => 'success']);
        } else {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal menghapus produk dari database.'
            ]);
        }
    } else {
        http_response_code(404);
        echo json_encode([
            'status' => 'error',
            'message' => 'Produk tidak ditemukan.'
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Permintaan tidak valid.'
    ]);
}
?>
