<?php
// ========== PROTEKSI HALAMAN ==========
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Produk (Live Search + Pagination)</title>
  <style>
    body {font-family: Arial, sans-serif; background:#f9f9f9; padding:20px;}
    .container {background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,.1); max-width:950px; margin:auto;}
    
    /* USER INFO & LOGOUT */
    .user-info {
        background: linear-gradient(135deg, #e7f3ff 0%, #f0f8ff 100%);
        padding:15px 20px; 
        border-radius:8px; 
        margin-bottom:20px; 
        display:flex; 
        justify-content:space-between; 
        align-items:center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        border-left: 4px solid #007bff;
    }
    .user-info .welcome {
        font-size: 15px;
        color: #333;
    }
    .user-info .welcome strong {
        color:#0056b3;
        font-size: 16px;
    }
    .user-info .badge {
        background:#007bff;
        color:white;
        padding:4px 10px;
        border-radius:4px;
        font-size:12px;
        margin-left:8px;
        font-weight: bold;
    }
    .btn-logout {
        background:#dc3545; 
        color:white; 
        padding:10px 20px; 
        border:none; 
        border-radius:5px; 
        text-decoration:none;
        font-size:14px;
        font-weight: 600;
        transition: all 0.3s;
        cursor: pointer;
    }
    .btn-logout:hover {
        background:#c82333;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
    }
    
    /* STYLE ASLI */
    h2 {text-align:center; margin-bottom:20px; border-bottom:2px solid #007bff; padding-bottom:10px; color:#333;}
    .btn {padding:8px 12px; border-radius:6px; text-decoration:none; font-size:14px; margin:2px; display:inline-block;}
    .btn-primary {background:#007bff; color:#fff;}
    .btn-primary:hover {background:#0056b3;}
    .btn-edit {background:#28a745; color:#fff;}
    .btn-edit:hover {background:#218838;}
    .btn-delete {background:#dc3545; color:#fff;}
    .btn-delete:hover {background:#c82333;}
    table {width:100%; border-collapse:collapse; margin-top:15px;}
    th, td {border:1px solid #ddd; padding:10px; text-align:center;}
    th {background:#343a40; color:#fff;}
    tr:nth-child(even) {background:#f2f2f2;}
    tr:hover {background:#f0f8ff;}
    .search-form {display:flex; justify-content:flex-end; gap:8px; margin-bottom:15px;}
    .search-form input {padding:8px; border:1px solid #ccc; border-radius:6px; min-width:220px;}
    .search-form input:focus {border-color:#007bff; outline:none;}
    .empty {text-align:center; padding:16px; color:#666;}
    .pagination {margin-top:15px; text-align:center;}
    .pagination a {padding:6px 10px; border:1px solid #ddd; margin:2px; text-decoration:none; color:#007bff; border-radius:4px;}
    .pagination a:hover {background:#f0f8ff;}
    .pagination a.active {background:#007bff; color:#fff;}
    mark {background:yellow; color:#000; padding:0 2px;}
  </style>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <div class="container">
    
    <!-- USER INFO & LOGOUT BUTTON -->
    <div class="user-info">
      <div class="welcome">
        Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
        <span class="badge"><?= htmlspecialchars($_SESSION['role']) ?></span>
      </div>
      <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin logout?')">Logout</a>
    </div>

    <h2>Daftar Produk</h2>

    <!-- Form Pencarian -->
    <div class="search-form">
      <input type="text" id="searchBox" placeholder="Cari nama/deskripsi/harga/stok...">
    </div>

    <!-- Tombol Tambah -->
    <a class="btn btn-primary" href="tambah_product.php">+ Tambah Produk Baru</a>

    <!-- Tempat Tabel -->
    <div id="dataContainer">
      <div style="text-align:center; padding:30px; color:#666;">
        <div style="font-size:20px; margin-bottom:10px;">⏳</div>
        Loading data...
      </div>
    </div>
  </div>

<script>
$(document).ready(function(){
  // Load data awal
  loadData('', 1);

  // Event ketika user ketik di search box
  $("#searchBox").on("keyup", function(){
    let query = $(this).val();
    loadData(query, 1);
  });

  // Delegasi klik pagination
  $(document).on("click", ".pagination a", function(e){
    e.preventDefault();
    let page = $(this).data("page");
    let query = $("#searchBox").val();
    loadData(query, page);
  });

  // Fungsi load data via AJAX
  function loadData(query, page){
    $.ajax({
      url: "search_produk.php",
      type: "GET",
      data: { search: query, page: page },
      success: function(data){
        $("#dataContainer").html(data);
      },
      error: function(){
        $("#dataContainer").html('<div class="empty" style="color:red;">⚠️ Gagal memuat data. Silakan refresh halaman.</div>');
      }
    });
  }
});
</script>
</body>
</html>