<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "toko";

// Koneksi database
$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_error) die("Koneksi gagal: " . $koneksi->connect_error);

// Ambil data dari form POST
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$nama = $_POST['nama'] ?? '';
$deskripsi = $_POST['deskripsi'] ?? '';
$harga_beli = $_POST['harga_beli'] ?? 0;
$harga_jual = $_POST['harga_jual'] ?? 0;
$stok = $_POST['stok'] ?? 0;

// Validasi ID
if ($id <= 0) {
    die("<p style='color:red;text-align:center;'>ID tidak valid! <a href='list_product.php'>Kembali ke daftar produk</a></p>");
}

// Update dengan prepared statement
$stmt = $koneksi->prepare("UPDATE product SET nama=?, deskripsi=?, harga_beli=?, harga_jual=?, stok=? WHERE id=?");
$stmt->bind_param("ssddii", $nama, $deskripsi, $harga_beli, $harga_jual, $stok, $id);

if ($stmt->execute()) {
    // Redirect ke list_product.php setelah update
    header("Location: list_product.php?update=success");
    exit;
} else {
    die("<p style='color:red;text-align:center;'>Gagal update produk: " . $stmt->error . " <a href='list_product.php'>Kembali ke daftar produk</a></p>");
}

