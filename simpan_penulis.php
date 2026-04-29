<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

// ── Ambil & bersihkan input ──
$nama_depan    = trim($_POST['nama_depan']    ?? '');
$nama_belakang = trim($_POST['nama_belakang'] ?? '');
$user_name     = trim($_POST['user_name']     ?? '');
$password      = $_POST['password']           ?? '';

// ── Validasi field wajib ──
if ($nama_depan === '' || $nama_belakang === '' || $user_name === '' || $password === '') {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Semua field wajib diisi.']);
    exit;
}

// ── Cek duplikat username ──
$cek = mysqli_prepare($koneksi, "SELECT id FROM penulis WHERE user_name = ?");
mysqli_stmt_bind_param($cek, 's', $user_name);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    mysqli_stmt_close($cek);
    echo json_encode(['status' => 'gagal', 'pesan' => 'Username sudah digunakan. Pilih username lain.']);
    exit;
}
mysqli_stmt_close($cek);

// ── Proses upload foto ──
$nama_foto = 'default.png'; // default jika tidak upload

if (!empty($_FILES['foto']['name'])) {
    $file      = $_FILES['foto'];
    $tmp       = $file['tmp_name'];
    $ukuran    = $file['size'];
    $nama_asli = basename($file['name']);

    // Validasi ukuran maks 2 MB
    if ($ukuran > 2 * 1024 * 1024) {
        echo json_encode(['status' => 'gagal', 'pesan' => 'Ukuran foto maksimal 2 MB.']);
        exit;
    }

    // Validasi tipe file menggunakan finfo (bukan $_FILES['type'])
    $finfo     = new finfo(FILEINFO_MIME_TYPE);
    $mime      = $finfo->file($tmp);
    $mime_izin = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    if (!in_array($mime, $mime_izin)) {
        echo json_encode(['status' => 'gagal', 'pesan' => 'Format foto tidak valid. Gunakan JPG, PNG, GIF, atau WEBP.']);
        exit;
    }

    // Tentukan ekstensi berdasarkan MIME type
    $ekstensi_map = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    $ekstensi = $ekstensi_map[$mime];

    // Buat nama file unik agar tidak tertimpa
    $nama_foto = 'penulis_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ekstensi;
    $tujuan    = 'uploads_penulis/' . $nama_foto;

    if (!move_uploaded_file($tmp, $tujuan)) {
        echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal menyimpan foto ke server.']);
        exit;
    }
}

// ── Enkripsi password ──
$password_hash = password_hash($password, PASSWORD_BCRYPT);

// ── Simpan ke database ──
$stmt = mysqli_prepare($koneksi,
    "INSERT INTO penulis (nama_depan, nama_belakang, user_name, password, foto) VALUES (?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, 'sssss', $nama_depan, $nama_belakang, $user_name, $password_hash, $nama_foto);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['status' => 'ok', 'pesan' => 'Penulis berhasil disimpan.']);
} else {
    // Hapus foto yang sudah terupload jika query gagal
    if ($nama_foto !== 'default.png' && file_exists('uploads_penulis/' . $nama_foto)) {
        unlink('uploads_penulis/' . $nama_foto);
    }
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal menyimpan ke database.']);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
