<?php include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM BARANG WHERE id_BARANG='$id'");
$d = mysqli_fetch_assoc($data);
?>

<form action="update.php" method="POST" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $d['id_BARANG']; ?>">
Nama : <input type="text" name="nama" value="<?= $d['nama_BARANG']; ?>"><br>
Foto : <input type="file" name="foto"><br>
<button type="submit">Update</button>
</form>