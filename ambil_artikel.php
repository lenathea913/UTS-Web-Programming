<?php
require_once 'koneksi.php';

// JOIN ke tabel penulis dan kategori_artikel
$sql = "
    SELECT
        a.id,
        a.judul,
        a.isi,
        a.gambar,
        a.hari_tanggal,
        a.id_penulis,
        a.id_kategori,
        p.nama_depan,
        p.nama_belakang,
        k.nama_kategori
    FROM artikel a
    JOIN penulis p          ON a.id_penulis  = p.id
    JOIN kategori_artikel k ON a.id_kategori = k.id
    ORDER BY a.id DESC
";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = [
        'id'            => $row['id'],
        'judul'         => htmlspecialchars($row['judul']),
        'isi'           => htmlspecialchars($row['isi']),
        'gambar'        => htmlspecialchars($row['gambar']),
        'hari_tanggal'  => htmlspecialchars($row['hari_tanggal']),
        'id_penulis'    => $row['id_penulis'],
        'id_kategori'   => $row['id_kategori'],
        'nama_depan'    => htmlspecialchars($row['nama_depan']),
        'nama_belakang' => htmlspecialchars($row['nama_belakang']),
        'nama_kategori' => htmlspecialchars($row['nama_kategori']),
    ];
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

header('Content-Type: application/json');
echo json_encode($data);
