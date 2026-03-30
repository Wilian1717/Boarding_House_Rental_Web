<?php
date_default_timezone_set("Asia/Jakarta");

$host = "localhost";
$user = "root";      // default user XAMPP
$pass = "";          // kosongkan jika belum ubah password
$db   = "kost_fajar888";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
