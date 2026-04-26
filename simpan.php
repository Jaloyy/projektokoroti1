<?php
include 'koneksi.php';

// ambil data dari form
$kode    = $_POST['kode'];
$nama    = $_POST['nama'];
$satuan  = $_POST['satuan'];
$beli    = $_POST['beli'];
$jual    = $_POST['jual'];
$jumlah  = $_POST['jumlah'];
$tanggal = $_POST['tanggal'];
$ket     = $_POST['ket'];

// upload foto
$foto = $_FILES['foto']['name'];
$tmp  = $_FILES['foto']['tmp_name'];

if ($foto != "") {
    move_uploaded_file($tmp, "upload/" . $foto);
}

$sql = "INSERT INTO BARANG
(kode_BARANG, nama_BARANG, satuan, harga_beli, harga_jual, jumlah, tanggal_masuk, keterangan, foto)
VALUES
('$kode','$nama','$satuan','$beli','$jual','$jumlah','$tanggal','$ket','$foto')";

echo "<pre>$sql</pre>";   // tampilkan query untuk debug

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil disimpan";
    // header("Location: simpan.php");
} else {
    echo "Error MySQL: " . mysqli_error($conn);
}
?>