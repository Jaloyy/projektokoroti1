<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM BARANG WHERE id_BARANG='$id'");
header("location:index.php");
?>