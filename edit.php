<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id=$id"));
?>

<h2>Edit Barang</h2>

<form action="update.php" method="POST">
  <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
  <input type="text" name="nama_barang" value="<?php echo $data['nama_barang']; ?>" required>
  <input type="number" name="harga" value="<?php echo $data['harga']; ?>" required>
  <input type="number" name="stok" value="<?php echo $data['stok']; ?>" required>
  <button type="submit">Update</button>
</form>
