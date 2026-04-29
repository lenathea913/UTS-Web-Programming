<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'ID tidak valid.']);
    exit;
}

// ── Ambil nama gambar sebelum dihapus ──
$ambil = mysqli_prepare($koneksi, "SELECT gambar FROM artikel WHERE id = ?");
mysqli_stmt_bind_param($ambil, 'i', $id);
mysqli_stmt_execute($ambil);
$result = mysqli_stmt_get_result($ambil);
$row    = mysqli_fetch_assoc($result);
mysqli_stmt_close($ambil);

if (!$row) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Artikel tidak ditemukan.']);
    exit;
}

$gambar = $row['gambar'];

// ── Hapus dari database ──
$stmt = mysqli_prepare($koneksi, "DELETE FROM artikel WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    // Hapus file gambar dari server setelah berhasil hapus dari database
    $path_gambar = 'uploads_artikel/' . $gambar;
    if (!empty($gambar) && file_exists($path_gambar)) {
        unlink($path_gambar);
    }
    echo json_encode(['status' => 'ok', 'pesan' => 'Artikel berhasil dihapus.']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal menghapus artikel.']);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
