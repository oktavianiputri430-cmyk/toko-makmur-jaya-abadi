<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Barang</title>
<style>
  body {
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #ffe6f0, #f8d3ff);
    color: #333;
    margin: 0;
    padding: 40px;
  }

  h2 {
    text-align: center;
    color: #6a1b9a;
    margin-bottom: 30px;
  }

  form {
    text-align: center;
    margin-bottom: 30px;
  }

  input[type="text"],
  input[type="number"] {
    padding: 10px;
    margin: 5px;
    border: 2px solid #d89cf6;
    border-radius: 10px;
    width: 180px;
    transition: 0.3s;
  }

  input[type="text"]:focus,
  input[type="number"]:focus {
    border-color: #b44cff;
    outline: none;
  }

  button {
    background-color: #b44cff;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
  }

  button:hover {
    background-color: #9a00e0;
    transform: scale(1.05);
  }

  table {
    width: 80%;
    margin: 0 auto;
    border-collapse: collapse;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    background: white;
    border-radius: 12px;
    overflow: hidden;
  }

  th, td {
    border-bottom: 1px solid #ddd;
    padding: 12px;
    text-align: center;
  }

  th {
    background-color: #f3b5ff;
    color: #4a0072;
  }

  tr:hover {
    background-color: #f9e4ff;
  }

  a {
    text-decoration: none;
    color: #6a1b9a;
    font-weight: bold;
    margin: 0 5px;
  }

  a:hover {
    color: #b44cff;
  }

  footer {
    text-align: center;
    margin-top: 40px;
    color: #555;
    font-size: 14px;
  }
</style>
</head>
<body>

<h2>✨ Data Barang ✨</h2>

<form action="tambah.php" method="POST">
  <input type="text" name="nama_barang" placeholder="Nama Barang" required>
  <input type="number" name="harga" placeholder="Harga" required>
  <input type="number" name="stok" placeholder="Stok" required>
  <button type="submit">Tambah</button>
</form>

<table>
  <tr>
    <th>ID</th>
    <th>Nama Barang</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
  </tr>

  <?php
  $result = mysqli_query($conn, "SELECT * FROM barang");
  while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr>
              <td>{$row['id']}</td>
              <td>{$row['nama_barang']}</td>
              <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
              <td>{$row['stok']}</td>
              <td>
                <a href='edit.php?id={$row['id']}'>✏️ Edit</a> |
                <a href='hapus.php?id={$row['id']}' onclick='return confirm(\"Yakin mau hapus?\")'>🗑️ Hapus</a>
              </td>
            </tr>";
  }
  ?>
</table>

<footer>
  <p>🌷 CRUD Barang by Caca 🌷</p>
</footer>

</body>
</html>
