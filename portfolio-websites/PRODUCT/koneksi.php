<?php
$host = "localhost";   // default Laragon
$user = "root";        // default Laragon
$pass = "";            // default Laragon (kosong)
$db   = "toko";  // nama database kamu

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
