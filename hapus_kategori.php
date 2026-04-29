<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'ID tidak valid.']);
    exit;
}

// Cek apakah kategori masih dipakai oleh artikel
$cek = mysqli_prepare($koneksi, "SELECT id FROM artikel WHERE id_kategori = ? LIMIT 1");
mysqli_stmt_bind_param($cek, 'i', $id);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    mysqli_stmt_close($cek);
    echo json_encode([
        'status' => 'gagal',
        'pesan'  => 'Kategori tidak dapat dihapus karena masih memiliki artikel.'
    ]);
    exit;
}
mysqli_stmt_close($cek);

// Hapus data
$stmt = mysqli_prepare($koneksi, "DELETE FROM kategori_artikel WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['status' => 'ok', 'pesan' => 'Kategori berhasil dihapus.']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal menghapus data.']);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
