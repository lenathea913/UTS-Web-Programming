<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

// ── Ambil & bersihkan input ──
$judul       = trim($_POST['judul']       ?? '');
$id_penulis  = intval($_POST['id_penulis']  ?? 0);
$id_kategori = intval($_POST['id_kategori'] ?? 0);
$isi         = trim($_POST['isi']         ?? '');

// ── Validasi field wajib ──
if ($judul === '' || $isi === '' || $id_penulis <= 0 || $id_kategori <= 0) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Judul, isi, penulis, dan kategori wajib diisi.']);
    exit;
}

// ── Validasi gambar wajib diupload ──
if (empty($_FILES['gambar']['name'])) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gambar artikel wajib diupload.']);
    exit;
}

// ── Proses upload gambar ──
$file   = $_FILES['gambar'];
$tmp    = $file['tmp_name'];
$ukuran = $file['size'];

// Validasi ukuran maks 2 MB
if ($ukuran > 2 * 1024 * 1024) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Ukuran gambar maksimal 2 MB.']);
    exit;
}

// Validasi tipe file menggunakan finfo (bukan $_FILES['type'])
$finfo     = new finfo(FILEINFO_MIME_TYPE);
$mime      = $finfo->file($tmp);
$mime_izin = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

if (!in_array($mime, $mime_izin)) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Format gambar tidak valid. Gunakan JPG, PNG, GIF, atau WEBP.']);
    exit;
}

// Tentukan ekstensi dari MIME type
$ekstensi_map = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/gif'  => 'gif',
    'image/webp' => 'webp',
];
$ekstensi   = $ekstensi_map[$mime];
$nama_file  = 'artikel_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ekstensi;
$tujuan     = 'uploads_artikel/' . $nama_file;

if (!move_uploaded_file($tmp, $tujuan)) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal menyimpan gambar ke server.']);
    exit;
}

// ── Format tanggal Indonesia dari server (sesuai soal) ──
date_default_timezone_set('Asia/Jakarta');
$hari_list  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$bulan_list = [
    1  => 'Januari',  2 => 'Februari', 3  => 'Maret',
    4  => 'April',    5 => 'Mei',      6  => 'Juni',
    7  => 'Juli',     8 => 'Agustus',  9  => 'September',
    10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
$sekarang    = new DateTime();
$nama_hari   = $hari_list[$sekarang->format('w')];
$tanggal     = $sekarang->format('j');
$nama_bulan  = $bulan_list[(int)$sekarang->format('n')];
$tahun       = $sekarang->format('Y');
$jam         = $sekarang->format('H:i');
$hari_tanggal = "$nama_hari, $tanggal $nama_bulan $tahun | $jam";

// ── Simpan ke database ──
$stmt = mysqli_prepare($koneksi,
    "INSERT INTO artikel (id_penulis, id_kategori, judul, isi, gambar, hari_tanggal)
     VALUES (?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, 'iissss',
    $id_penulis, $id_kategori, $judul, $isi, $nama_file, $hari_tanggal
);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['status' => 'ok', 'pesan' => 'Artikel berhasil disimpan.']);
} else {
    // Hapus gambar yang sudah terupload jika query database gagal
    if (file_exists($tujuan)) {
        unlink($tujuan);
    }
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal menyimpan artikel ke database.']);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
