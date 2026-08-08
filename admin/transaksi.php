<?php
session_start();
include "../koneksi.php";

if($_SESSION['level']!='admin'){
    header("Location: ../dashboard.php");
    exit;
}

$data = mysqli_query($koneksi,"
SELECT
transaksi_zakat.*,
users.nama
FROM transaksi_zakat
INNER JOIN users
ON transaksi_zakat.user_id = users.id
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Transaksi</title>

<link rel="stylesheet"
href="../style.css">

</head>

<body>

<div class="content">

<h2>Data Transaksi Zakat</h2>

<table border="1" cellpadding="10">

<tr>

<th>Kode</th>
<th>Nama</th>
<th>Jenis</th>
<th>Jumlah</th>
<th>Metode</th>
<th>Status</th>
<th>Bukti</th>

</tr>

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $d['kode_transaksi']; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['jenis_zakat']; ?></td>
<td><?= number_format($d['jumlah']); ?></td>
<td><?= $d['metode']; ?></td>
<td><?= $d['status']; ?></td>
<td>
<img
src="../upload/<?= $d['bukti_transfer']; ?>"
width="100">
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>