<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

// Ambil & bersihkan input
$nama_kategori = trim($_POST['nama_kategori'] ?? '');
$keterangan    = trim($_POST['keterangan']    ?? '');

// Validasi wajib
if ($nama_kategori === '') {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Nama kategori tidak boleh kosong.']);
    exit;
}

// Cek duplikat nama kategori
$cek  = mysqli_prepare($koneksi, "SELECT id FROM kategori_artikel WHERE nama_kategori = ?");
mysqli_stmt_bind_param($cek, 's', $nama_kategori);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    mysqli_stmt_close($cek);
    echo json_encode(['status' => 'gagal', 'pesan' => 'Nama kategori sudah ada. Gunakan nama lain.']);
    exit;
}
mysqli_stmt_close($cek);

// Simpan data
$stmt = mysqli_prepare($koneksi, "INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, 'ss', $nama_kategori, $keterangan);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['status' => 'ok', 'pesan' => 'Kategori berhasil disimpan.']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal menyimpan ke database.']);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
