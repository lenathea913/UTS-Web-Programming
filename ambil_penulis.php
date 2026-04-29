<?php
require_once 'koneksi.php';

$sql  = "SELECT id, nama_depan, nama_belakang, user_name, password, foto FROM penulis ORDER BY id ASC";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = [
        'id'            => $row['id'],
        'nama_depan'    => htmlspecialchars($row['nama_depan']),
        'nama_belakang' => htmlspecialchars($row['nama_belakang']),
        'user_name'     => htmlspecialchars($row['user_name']),
        'password'      => $row['password'], // ditampilkan sebagai •••• di frontend
        'foto'          => htmlspecialchars($row['foto']),
    ];
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

header('Content-Type: application/json');
echo json_encode($data);
