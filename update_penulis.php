<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

// ── Ambil & bersihkan input ──
$id            = intval(trim($_POST['id']            ?? 0));
$nama_depan    = trim($_POST['nama_depan']    ?? '');
$nama_belakang = trim($_POST['nama_belakang'] ?? '');
$user_name     = trim($_POST['user_name']     ?? '');
$password_baru = $_POST['password']           ?? '';

// ── Validasi ──
if ($id <= 0) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'ID tidak valid.']);
    exit;
}
if ($nama_depan === '' || $nama_belakang === '' || $user_name === '') {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Nama dan username wajib diisi.']);
    exit;
}

// ── Cek duplikat username (kecuali milik sendiri) ──
$cek = mysqli_prepare($koneksi, "SELECT id FROM penulis WHERE user_name = ? AND id != ?");
mysqli_stmt_bind_param($cek, 'si', $user_name, $id);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    mysqli_stmt_close($cek);
    echo json_encode(['status' => 'gagal', 'pesan' => 'Username sudah digunakan. Pilih username lain.']);
    exit;
}
mysqli_stmt_close($cek);

// ── Ambil data lama (foto & password lama) ──
$lama = mysqli_prepare($koneksi, "SELECT foto, password FROM penulis WHERE id = ?");
mysqli_stmt_bind_param($lama, 'i', $id);
mysqli_stmt_execute($lama);
$result    = mysqli_stmt_get_result($lama);
$data_lama = mysqli_fetch_assoc($result);
mysqli_stmt_close($lama);

if (!$data_lama) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Data penulis tidak ditemukan.']);
    exit;
}

$foto_final     = $data_lama['foto'];     // default: pakai foto lama
$password_final = $data_lama['password']; // default: pakai password lama

// ── Proses upload foto baru (jika ada) ──
if (!empty($_FILES['foto']['name'])) {
    $file   = $_FILES['foto'];
    $tmp    = $file['tmp_name'];
    $ukuran = $file['size'];

    // Validasi ukuran maks 2 MB
    if ($ukuran > 2 * 1024 * 1024) {
        echo json_encode(['status' => 'gagal', 'pesan' => 'Ukuran foto maksimal 2 MB.']);
        exit;
    }

    // Validasi tipe file menggunakan finfo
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
    $ekstensi  = $ekstensi_map[$mime];
    $foto_baru = 'penulis_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ekstensi;
    $tujuan    = 'uploads_penulis/' . $foto_baru;

    if (!move_uploaded_file($tmp, $tujuan)) {
        echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal menyimpan foto ke server.']);
        exit;
    }

    // Hapus foto lama dari server (kecuali default.png)
    if ($data_lama['foto'] !== 'default.png' && file_exists('uploads_penulis/' . $data_lama['foto'])) {
        unlink('uploads_penulis/' . $data_lama['foto']);
    }

    $foto_final = $foto_baru;
}

// ── Proses password baru (jika diisi) ──
if ($password_baru !== '') {
    $password_final = password_hash($password_baru, PASSWORD_BCRYPT);
}

// ── Update database ──
$stmt = mysqli_prepare($koneksi,
    "UPDATE penulis SET nama_depan = ?, nama_belakang = ?, user_name = ?, password = ?, foto = ? WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, 'sssssi',
    $nama_depan, $nama_belakang, $user_name, $password_final, $foto_final, $id
);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['status' => 'ok', 'pesan' => 'Data penulis berhasil diperbarui.']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal memperbarui data.']);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
