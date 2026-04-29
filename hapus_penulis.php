<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'ID tidak valid.']);
    exit;
}

// ── Cek apakah penulis masih memiliki artikel ──
$cek = mysqli_prepare($koneksi, "SELECT id FROM artikel WHERE id_penulis = ? LIMIT 1");
mysqli_stmt_bind_param($cek, 'i', $id);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    mysqli_stmt_close($cek);
    echo json_encode([
        'status' => 'gagal',
        'pesan'  => 'Penulis tidak dapat dihapus karena masih memiliki artikel.'
    ]);
    exit;
}
mysqli_stmt_close($cek);

// ── Ambil nama foto sebelum dihapus ──
$ambil = mysqli_prepare($koneksi, "SELECT foto FROM penulis WHERE id = ?");
mysqli_stmt_bind_param($ambil, 'i', $id);
mysqli_stmt_execute($ambil);
$result = mysqli_stmt_get_result($ambil);
$row    = mysqli_fetch_assoc($result);
mysqli_stmt_close($ambil);

if (!$row) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Data penulis tidak ditemukan.']);
    exit;
}

$foto = $row['foto'];

// ── Hapus dari database ──
$stmt = mysqli_prepare($koneksi, "DELETE FROM penulis WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    // Hapus file foto dari server (kecuali default.png)
    if ($foto !== 'default.png' && file_exists('uploads_penulis/' . $foto)) {
        unlink('uploads_penulis/' . $foto);
    }
    echo json_encode(['status' => 'ok', 'pesan' => 'Penulis berhasil dihapus.']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal menghapus data.']);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
