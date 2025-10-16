<?php
$host="localhost"; $user="root"; $pass=""; $db="toko";
$koneksi=new mysqli($host,$user,$pass,$db);
if($koneksi->connect_error) die("Koneksi gagal: ".$koneksi->connect_error);

$id = (int)($_GET['id'] ?? 0);
if(!$id) die("ID tidak valid!");

$sql = "DELETE FROM product WHERE id=?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i",$id);
$stmt->execute();
$stmt->close();

echo "<script>alert('Produk berhasil dihapus!'); window.location='list_product.php';</script>";
$koneksi->close();
?>
