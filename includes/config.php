<?php
// Konfigurasi database
$host = "localhost";
$username = "root";
$password = "";
$database = "kantin_kampus";

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");

// Start session
session_start();

// Fungsi untuk mencegah SQL injection
function clean($conn, $data) {
    return mysqli_real_escape_string($conn, $data);
}
?>