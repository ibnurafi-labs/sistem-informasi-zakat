<?php
session_start();
include "../koneksi.php";


if($_SESSION['level']!='pimpinan'){
    header("Location: ../dashboard.php");
    exit;
}

$data = mysqli_query($koneksi,"
SELECT
transaksi_zakat.*,
users.nama
FROM transaksi_zakat
INNER JOIN users
ON transaksi_zakat.user_id=users.id
");

$total = mysqli_fetch_assoc(
mysqli_query(
$koneksi,
"SELECT SUM(jumlah) total
FROM transaksi_zakat"
));
?>

<!DOCTYPE html>
<html>
<head>

<title>Laporan</title>

<link rel="stylesheet"
href="../style.css">

</head>

<body>

<div class="content">

<h2>Laporan Zakat</h2>

<h1>
Rp <?= number_format($total['total']); ?>
</h1>

<table border="1" cellpadding="10">

<tr>
<th>Kode</th>
<th>Nama</th>
<th>Jenis</th>
<th>Jumlah</th>
<th>Tanggal</th>
</tr>

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $d['kode_transaksi']; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['jenis_zakat']; ?></td>
<td><?= number_format($d['jumlah']); ?></td>
<td><?= $d['tanggal']; ?></td>

</tr>

<?php } ?>

</table>
</div>

</body>
</html>