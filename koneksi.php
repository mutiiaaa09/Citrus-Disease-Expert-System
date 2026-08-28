<?php
// File: koneksi.php
$host = "localhost";      // Server database
$user = "root";           // Username database
$pass = "";               // Password database (kosongkan jika tidak ada)
$db   = "sistem_pakar_jeruk";  // Nama database yang kita buat sebelumnya

// Membuat koneksi dengan MySQLi (lebih modern dari mysql_*)
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset utf8 untuk support karakter khusus
mysqli_set_charset($koneksi, "utf8");
?>