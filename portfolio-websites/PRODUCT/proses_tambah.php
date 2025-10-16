<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "toko";

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama        = trim($_POST['nama']);
    $deskripsi   = trim($_POST['deskripsi']);
    $harga_beli  = 0; // bisa ganti sesuai input form jika ada
    $harga       = (float)$_POST['harga'];
    $stok        = (int)$_POST['stok'];

    if(empty($nama) || empty($harga) || empty($stok)) {
        die("Nama, harga, dan stok wajib diisi!");
    }

    $sql = "INSERT INTO product (nama, deskripsi, harga_beli, harga_jual, stok) VALUES (?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($sql);

    if ($stmt === false) {
        die("Error preparing statement: " . $koneksi->error);
    }

    $stmt->bind_param("sddii", $nama, $deskripsi, $harga_beli, $harga, $stok);

    if ($stmt->execute()) {
        echo "<script>
                alert('Produk berhasil ditambahkan!');
                window.location='list_product.php';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$koneksi->close();
?>
