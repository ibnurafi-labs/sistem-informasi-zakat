<?php
session_start();
include "../koneksi.php";

if($_SESSION['level']!='user'){
    header("Location: ../dashboard.php");
    exit;
}

if(!isset($_SESSION['id'])){
    header("Location: ../index.php");
}

if(isset($_POST['bayar'])){

    $kode = "ZF".rand(10000,99999);
    $user_id = $_SESSION['id'];
    $jumlah = $_POST['jumlah'];
    $metode = $_POST['metode'];
    $bukti = $_FILES['bukti']['name'];

move_uploaded_file(
$_FILES['bukti']['tmp_name'],
"../upload/".$bukti
);

mysqli_query($koneksi,"
    INSERT INTO transaksi_zakat
    (
    kode_transaksi,
    user_id,
    jenis_zakat,
    jumlah,
    metode,
    status,
    bukti_transfer
    )
    VALUES
    (
    '$kode',
    '$user_id',
    'Fitrah',
    '$jumlah',
    '$metode',
    'Lunas',
    '$bukti'
    )
    ");

    echo "<script>
    alert('Pembayaran Berhasil');
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Zakat Fitrah</title>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<div class="content">

<h2>Pembayaran Zakat Fitrah</h2>
<div class="card">

<h3>👤 Data Muzakki</h3>

<p>
Nama :
<b><?= $_SESSION['nama']; ?></b>
</p>

<p>
Status :
<b>Aktif</b>
</p>

</div>

<br>

<form method="POST" enctype="multipart/form-data">
    
<input
type="number"
name="jumlah"
placeholder="Jumlah Bayar"
required>

<input
type="file"
name="bukti">


<select name="metode">

<option value="Transfer">Transfer</option>
<option value="Tunai">Tunai</option>
<option value="QRIS">QRIS</option>

</select>

<br><br>

<button
type="submit"
name="bayar">
Bayar
</button>

</form>

</div>

</body>
</html>