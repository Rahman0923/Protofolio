<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "toko";

// Koneksi database
$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_error) die("Koneksi gagal: " . $koneksi->connect_error);

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Jika ID tidak valid, tampilkan pesan friendly
if ($id <= 0) {
    echo "<p style='color:red;text-align:center;'>ID tidak valid! <a href='list_product.php'>Kembali ke daftar produk</a></p>";
    exit;
}

// Ambil data produk dengan prepared statement
$stmt = $koneksi->prepare("SELECT * FROM product WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<p style='color:red;text-align:center;'>Produk dengan ID $id tidak ditemukan! <a href='list_product.php'>Kembali ke daftar produk</a></p>";
    exit;
}

$row = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Produk</title>
<style>
body{font-family:Arial;background:#f9f9f9;padding:50px;}
.container{max-width:400px;margin:auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 4px 8px rgba(0,0,0,0.1);}
h2{text-align:center;margin-bottom:20px;color:#333;}
input,textarea,button{width:100%;padding:10px;margin-bottom:15px;border:1px solid #ccc;border-radius:6px;font-size:14px;}
button{background:#28a745;color:white;border:none;cursor:pointer;}
button:hover{background:#218838;}
a{display:block;text-align:center;margin-top:10px;text-decoration:none;color:#007bff;}
a:hover{color:#0056b3;}
</style>
</head>
<body>
<div class="container">
<h2>Edit Produk</h2>
<form action="update_product.php" method="POST">
<input type="hidden" name="id" value="<?= $row['id'] ?>">
<label>Nama Produk</label>
<input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>
<label>Deskripsi</label>
<textarea name="deskripsi" required><?= htmlspecialchars($row['deskripsi']) ?></textarea>
<label>Harga Beli</label>
<input type="number" name="harga_beli" step="0.01" value="<?= $row['harga_beli'] ?>" required>
<label>Harga Jual</label>
<input type="number" name="harga_jual" step="0.01" value="<?= $row['harga_jual'] ?>" required>
<label>Stok</label>
<input type="number" name="stok" value="<?= $row['stok'] ?>" required>
<button type="submit">Update Produk</button>
</form>
<a href="list_product.php">Kembali ke daftar produk</a>
</div>
</body>
</html>
<?php $koneksi->close(); ?>
