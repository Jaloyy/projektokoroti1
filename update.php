<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];
move_uploaded_file($tmp, "upload/".$foto);

mysqli_query($conn, "UPDATE BARANG SET nama_BARANG='$nama', foto='$foto' WHERE id_BARANG='$id'");
header("location:index.php");
?>