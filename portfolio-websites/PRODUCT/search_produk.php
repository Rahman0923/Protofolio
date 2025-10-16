<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$koneksi = new mysqli("localhost", "root", "", "toko");
if ($koneksi->connect_error) die("Koneksi gagal: " . $koneksi->connect_error);

$search = $koneksi->real_escape_string($_GET['search'] ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 5;
$offset = ($page - 1) * $limit;

// Filter pencarian
$where = "";
if ($search !== '') {
    $where = "WHERE nama LIKE '%$search%' OR deskripsi LIKE '%$search%' OR harga_jual LIKE '%$search%' OR stok LIKE '%$search%'";
}

// Hitung total data
$total_query = $koneksi->query("SELECT COUNT(*) AS total FROM product $where");
$total_rows  = $total_query->fetch_assoc()['total'] ?? 0;
$total_pages = ($total_rows > 0) ? ceil($total_rows / $limit) : 1;

// Ambil data produk
$sql = "SELECT * FROM product $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
$result = $koneksi->query($sql);

// Tampilkan tabel
echo "<table>
<tr>
  <th>ID</th>
  <th>Nama</th>
  <th>Deskripsi</th>
  <th>Harga Beli</th>
  <th>Harga Jual</th>
  <th>Stok</th>
  <th>Aksi</th>
</tr>";

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
          <td>{$row['id']}</td>
          <td>".htmlspecialchars($row['nama'])."</td>
          <td>".htmlspecialchars($row['deskripsi'])."</td>
          <td>Rp ".number_format($row['harga_beli'], 0, ',', '.')."</td>
          <td>Rp ".number_format($row['harga_jual'], 0, ',', '.')."</td>
          <td>{$row['stok']}</td>
          <td>
            <a href='edit_product.php?id={$row['id']}' class='btn btn-edit'>Edit</a>
            <a href='hapus_product.php?id={$row['id']}' class='btn btn-delete' onclick=\"return confirm('Yakin hapus?')\">Hapus</a>
          </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='7' class='empty'>Tidak ada data</td></tr>";
}
echo "</table>";

// Pagination
if ($total_pages > 1) {
    echo "<div class='pagination'>";
    for ($i = 1; $i <= $total_pages; $i++) {
        $active = ($i == $page) ? "active" : "";
        echo "<a href='#' class='$active' data-page='$i'>$i</a>";
    }
    echo "</div>";
}

$koneksi->close();
?>
