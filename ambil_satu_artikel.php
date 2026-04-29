<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'ID tidak valid.']);
    exit;
}

$stmt = mysqli_prepare($koneksi,
    "SELECT id, id_penulis, id_kategori, judul, isi, gambar, hari_tanggal
     FROM artikel WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row    = mysqli_fetch_assoc($result);

if (!$row) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Artikel tidak ditemukan.']);
    exit;
}

echo json_encode([
    'id'           => $row['id'],
    'id_penulis'   => $row['id_penulis'],
    'id_kategori'  => $row['id_kategori'],
    'judul'        => $row['judul'],
    'isi'          => $row['isi'],
    'gambar'       => $row['gambar'],
    'hari_tanggal' => $row['hari_tanggal'],
]);

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
