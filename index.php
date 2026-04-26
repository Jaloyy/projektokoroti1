<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Roti</title>
</head>
<body>
<h2>Data Produk Toko Roti</h2>
<a href="tambah.php">Tambah Data</a>
<table border="1" cellpadding="8">
<tr>
<th>Id</th>
<th>Kode</th>
<th>Nama</th>
<th>Satuan</th>
<th>Harga Beli</th>
<th>Harga Jual</th>
<th>Jumlah</th>
<th>Tanggal Masuk</th>
<th>Keterangan</th>
<th>Foto</th>
</tr>

<?php
$no=1;
$data = mysqli_query($conn, "SELECT * FROM BARANG");
while($row=mysqli_fetch_assoc($data)):
?>
<tr>
<td><?= $no++; ?></td>
<td><?= $row['kode_BARANG']; ?></td>
<td><?= $row['nama_BARANG']; ?></td>
<td><?= $row['satuan']; ?></td>
<td><?= $row['harga_beli']; ?></td>
<td><?= $row['harga_jual']; ?></td>
<td><?= $row['jumlah']; ?></td>
<td><?= $row['tanggal_masuk']; ?></td>
<td><?= $row['keterangan']; ?></td>
<td><img src="upload/<?= $row['foto']; ?>" width="80"></td>
<td>
<a href="edit.php?id=<?= $row['id_BARANG']; ?>">Edit</a>
<a href="hapus.php?id=<?= $row['id_BARANG']; ?>">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>