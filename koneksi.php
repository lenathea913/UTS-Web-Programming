<?php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_blog";

// Coba koneksi ke MySQL server terlebih dahulu (tanpa database dulu)
// MySQL di port 3307
$koneksi_server = @mysqli_connect($host, $user, $password, "", 3307);

if (!$koneksi_server) {
    die("❌ FATAL: MySQL Server tidak bisa diakses!\n" .
        "Error: " . mysqli_connect_error() . "\n" .
        "Pastikan:\n" .
        "1. XAMPP MySQL sudah di-Start\n" .
        "2. Cek di XAMPP Control Panel\n");
}

// Cek apakah database ada, jika tidak buat otomatis
$db_exists = mysqli_select_db($koneksi_server, $database);

if (!$db_exists) {
    echo "⚠️  Database '$database' tidak ditemukan. Membuat...\n";
    
    $create_db = "CREATE DATABASE IF NOT EXISTS $database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    
    if (mysqli_query($koneksi_server, $create_db)) {
        echo "✅ Database '$database' berhasil dibuat!\n";
        mysqli_select_db($koneksi_server, $database);
    } else {
        die("❌ Gagal membuat database: " . mysqli_error($koneksi_server));
    }
}

$koneksi = $koneksi_server;
mysqli_set_charset($koneksi, "utf8mb4");
?>