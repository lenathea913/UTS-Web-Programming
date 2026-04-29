<?php
require_once 'koneksi.php';

$sql  = "SELECT id, nama_kategori, keterangan FROM kategori_artikel ORDER BY id ASC";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = [
        'id'            => $row['id'],
        'nama_kategori' => htmlspecialchars($row['nama_kategori']),
        'keterangan'    => htmlspecialchars($row['keterangan'] ?? ''),
    ];
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

header('Content-Type: application/json');
echo json_encode($data);
