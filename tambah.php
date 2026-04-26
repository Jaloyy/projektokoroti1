<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
</head>
<body>
<h2>Tambah Produk Roti</h2>
<form action="simpan.php" method="POST" enctype="multipart/form-data">
Id Roti : <input type="text" name="id"><br><br>
Kode Roti : <input type="text" name="kode"><br><br>
Nama Roti : <input type="text" name="nama"><br><br>
Satuan : <input type="text" name="satuan"><br><br>
Harga Beli : <input type="number" name="beli"><br><br>
Harga Jual : <input type="number" name="jual"><br><br>
Jumlah : <input type="number" name="jumlah"><br><br>
Tanggal Masuk : <input type="date" name="tanggal"><br><br>
Keterangan : <textarea name="ket"></textarea><br><br>
Foto : <input type="file" name="foto"><br><br>
<button type="submit">Simpan</button>
</form>
</body>
</html>