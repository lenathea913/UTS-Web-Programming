<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'ID tidak valid.']);
    exit;
}

$stmt = mysqli_prepare($koneksi,
    "SELECT id, nama_depan, nama_belakang, user_name, foto FROM penulis WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row    = mysqli_fetch_assoc($result);

if (!$row) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Data penulis tidak ditemukan.']);
    exit;
}

// Password TIDAK dikembalikan ke frontend (keamanan)
echo json_encode([
    'id'            => $row['id'],
    'nama_depan'    => $row['nama_depan'],
    'nama_belakang' => $row['nama_belakang'],
    'user_name'     => $row['user_name'],
    'foto'          => $row['foto'],
]);

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
