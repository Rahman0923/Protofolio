<?php
session_start();

// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "toko";

$koneksi = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];

// Mencegah SQL Injection
$username = $koneksi->real_escape_string($username);
$password = $koneksi->real_escape_string($password);

// Query untuk mencari user
$query = "SELECT * FROM users WHERE username = '$username'";
$result = $koneksi->query($query);

// Cek apakah user ditemukan
if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // Verifikasi password
    if ($password == $user['password']) {
        // Login berhasil, simpan ke session
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // Redirect ke list_product.php
        header('Location: list_product.php');
        exit;
    }
}

// Jika username tidak ditemukan atau password salah
$koneksi->close();
header('Location: login.php?error=1');
exit;
?>