<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulir Tambah Produk</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      width: 400px;
    }
    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      border-bottom: 2px solid #007bff;
      padding-bottom: 10px;
      color: #333;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .form-group label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
      color: #333;
    }
    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }
    .form-group textarea {
      resize: vertical;
      height: 100px;
    }
    .btn-submit {
      width: 100%;
      padding: 12px;
      background: #007bff;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn-submit:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Formulir Tambah Produk</h2>
    <form action="proses_tambah.php" method="POST">
      <div class="form-group">
        <label for="nama">Nama Produk</label>
        <input type="text" id="nama" name="nama" placeholder="Masukkan nama produk" required>
      </div>
      <div class="form-group">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan deskripsi produk" required></textarea>
      </div>
      <div class="form-group">
        <label for="harga_beli">Harga Beli</label>
        <input type="number" id="harga_beli" name="harga_beli" step="0.01" placeholder="Masukkan harga beli" required>
      </div>
      <div class="form-group">
        <label for="harga">Harga Jual</label>
        <input type="number" id="harga" name="harga" step="0.01" placeholder="Masukkan harga jual" required>
      </div>
      <div class="form-group">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" placeholder="Masukkan jumlah stok" required>
      </div>
      <button type="submit" class="btn-submit">Simpan Produk</button>
    </form>
  </div>
</body>
</html>
