<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

// ── Ambil & bersihkan input ──
$id          = intval(trim($_POST['id']          ?? 0));
$judul       = trim($_POST['judul']       ?? '');
$id_penulis  = intval($_POST['id_penulis']  ?? 0);
$id_kategori = intval($_POST['id_kategori'] ?? 0);
$isi         = trim($_POST['isi']         ?? '');

// ── Validasi ──
if ($id <= 0) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'ID tidak valid.']);
    exit;
}
if ($judul === '' || $isi === '' || $id_penulis <= 0 || $id_kategori <= 0) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Judul, isi, penulis, dan kategori wajib diisi.']);
    exit;
}

// ── Ambil gambar lama dari database ──
$lama = mysqli_prepare($koneksi, "SELECT gambar FROM artikel WHERE id = ?");
mysqli_stmt_bind_param($lama, 'i', $id);
mysqli_stmt_execute($lama);
$result     = mysqli_stmt_get_result($lama);
$data_lama  = mysqli_fetch_assoc($result);
mysqli_stmt_close($lama);

if (!$data_lama) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Artikel tidak ditemukan.']);
    exit;
}

$gambar_final = $data_lama['gambar']; // default: pakai gambar lama

// ── Proses upload gambar baru (jika ada) ──
if (!empty($_FILES['gambar']['name'])) {
    $file   = $_FILES['gambar'];
    $tmp    = $file['tmp_name'];
    $ukuran = $file['size'];

    // Validasi ukuran maks 2 MB
    if ($ukuran > 2 * 1024 * 1024) {
        echo json_encode(['status' => 'gagal', 'pesan' => 'Ukuran gambar maksimal 2 MB.']);
        exit;
    }

    // Validasi tipe file menggunakan finfo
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
    $ekstensi    = $ekstensi_map[$mime];
    $gambar_baru = 'artikel_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ekstensi;
    $tujuan      = 'uploads_artikel/' . $gambar_baru;

    if (!move_uploaded_file($tmp, $tujuan)) {
        echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal menyimpan gambar ke server.']);
        exit;
    }

    // Hapus gambar lama dari server
    $path_lama = 'uploads_artikel/' . $data_lama['gambar'];
    if (file_exists($path_lama)) {
        unlink($path_lama);
    }

    $gambar_final = $gambar_baru;
}

// ── Update tanggal otomatis saat artikel diedit ──
date_default_timezone_set('Asia/Jakarta');
$hari_list  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$bulan_list = [
    1  => 'Januari',  2 => 'Februari', 3  => 'Maret',
    4  => 'April',    5 => 'Mei',      6  => 'Juni',
    7  => 'Juli',     8 => 'Agustus',  9  => 'September',
    10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
$sekarang     = new DateTime();
$nama_hari    = $hari_list[$sekarang->format('w')];
$tanggal      = $sekarang->format('j');
$nama_bulan   = $bulan_list[(int)$sekarang->format('n')];
$tahun        = $sekarang->format('Y');
$jam          = $sekarang->format('H:i');
$hari_tanggal = "$nama_hari, $tanggal $nama_bulan $tahun | $jam";

// ── Update database ──
$stmt = mysqli_prepare($koneksi,
    "UPDATE artikel
     SET id_penulis = ?, id_kategori = ?, judul = ?, isi = ?, gambar = ?, hari_tanggal = ?
     WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, 'iissssi',
    $id_penulis, $id_kategori, $judul, $isi, $gambar_final, $hari_tanggal, $id
);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['status' => 'ok', 'pesan' => 'Artikel berhasil diperbarui.']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal memperbarui artikel.']);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
