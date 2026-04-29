<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'ID tidak valid.']);
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT id, nama_kategori, keterangan FROM kategori_artikel WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row    = mysqli_fetch_assoc($result);

if (!$row) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Data tidak ditemukan.']);
    exit;
}

echo json_encode([
    'id'            => $row['id'],
    'nama_kategori' => $row['nama_kategori'],
    'keterangan'    => $row['keterangan'] ?? '',
]);

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
