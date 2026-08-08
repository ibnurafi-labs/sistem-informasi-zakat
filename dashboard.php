<?php
session_start();
include "koneksi.php";
$fitrah = mysqli_fetch_assoc(
mysqli_query($koneksi,
"SELECT SUM(jumlah) total
FROM transaksi_zakat
WHERE jenis_zakat='Fitrah'")
);

$maal = mysqli_fetch_assoc(
mysqli_query($koneksi,
"SELECT SUM(jumlah) total
FROM transaksi_zakat
WHERE jenis_zakat='Maal'")
);


if(!isset($_SESSION['id'])){
    header("Location:index.php");
}

$totalUser = mysqli_fetch_assoc(
mysqli_query($koneksi,
"SELECT COUNT(*) as total FROM users"));

$totalTransaksi = mysqli_fetch_assoc(
mysqli_query($koneksi,
"SELECT COUNT(*) as total FROM transaksi_zakat"));

$totalDana = mysqli_fetch_assoc(
mysqli_query($koneksi,
"SELECT SUM(jumlah) as total FROM transaksi_zakat"));
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="sidebar">

<h2>🕌 SI-ZAKAT</h2>

<div class="profile">

<h4><?= $_SESSION['nama']; ?></h4>

<p><?= strtoupper($_SESSION['level']); ?></p>

</div>

<a href="dashboard.php">Dashboard</a>

<?php if($_SESSION['level']=='user'){ ?>

<a href="user/fitrah.php">Zakat Fitrah</a>
<a href="user/maal.php">Zakat Maal</a>

<?php } ?>

<?php if($_SESSION['level']=='admin'){ ?>

<a href="admin/transaksi.php">Data Transaksi</a>
<a href="admin/user.php">Data User</a>

<?php } ?>

<?php if($_SESSION['level']=='pimpinan'){ ?>

<a href="pimpinan/laporan.php">Laporan</a>

<?php } ?>

<a href="logout.php">Logout</a>
</div>

<div class="content">

<div class="banner">

<h1>
🕌 Sistem Informasi Zakat
</h1>

<p>
Selamat Datang,
<b><?= $_SESSION['nama']; ?></b>
</p>

</div>

<div class="card">

<h3>Total User</h3>

<p><?= $totalUser['total']; ?></p>

</div>

<div class="grid">

<div class="card">
<h3>👥 Total User</h3>
<h1><?= $totalUser['total']; ?></h1>
</div>

<div class="card">
<h3>🧾 Total Transaksi</h3>
<h1><?= $totalTransaksi['total']; ?></h1>
</div>

<div class="card">
<h3>💰 Total Dana</h3>
<h1>Rp <?= number_format($totalDana['total']); ?></h1>
</div>

<div class="card">
<h3>🌾 Zakat Fitrah</h3>
<h1>Rp <?= number_format($fitrah['total']); ?></h1>
</div>

<div class="card">
<h3>🏦 Zakat Maal</h3>
<h1>Rp <?= number_format($maal['total']); ?></h1>
</div>

</div>

</div>

</body>
</html>