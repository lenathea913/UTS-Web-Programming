<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

$id            = intval(trim($_POST['id']            ?? 0));
$nama_kategori = trim($_POST['nama_kategori'] ?? '');
$keterangan    = trim($_POST['keterangan']    ?? '');

// Validasi
if ($id <= 0) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'ID tidak valid.']);
    exit;
}
if ($nama_kategori === '') {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Nama kategori tidak boleh kosong.']);
    exit;
}

// Cek duplikat nama (kecuali data milik sendiri)
$cek = mysqli_prepare($koneksi, "SELECT id FROM kategori_artikel WHERE nama_kategori = ? AND id != ?");
mysqli_stmt_bind_param($cek, 'si', $nama_kategori, $id);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    mysqli_stmt_close($cek);
    echo json_encode(['status' => 'gagal', 'pesan' => 'Nama kategori sudah dipakai. Gunakan nama lain.']);
    exit;
}
mysqli_stmt_close($cek);

// Update data
$stmt = mysqli_prepare($koneksi, "UPDATE kategori_artikel SET nama_kategori = ?, keterangan = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'ssi', $nama_kategori, $keterangan, $id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['status' => 'ok', 'pesan' => 'Kategori berhasil diperbarui.']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal memperbarui data.']);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
