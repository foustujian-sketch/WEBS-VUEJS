<?php
// Detail Koneksi Database dari InfinityFree
$host = "sql103.infinityfree.com"; // MySQL Hostname
$user = "if0_41565961";           // MySQL Username
$pass = "wghUV3CsQaw";            // MySQL Password
$db   = "if0_41565961_db_shalma_shofa"; // Nama Database

$koneksi = mysqli_connect($host, $user, $pass, $db);

// BARIS AJAIB: Menyamakan bahasa (encoding) antara PHP dan MySQL
mysqli_set_charset($koneksi, "utf8mb4");

if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>