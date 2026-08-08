<?php
session_start();
include "../koneksi.php";

if($_SESSION['level']!='user'){
    header("Location: ../dashboard.php");
    exit;
}

if(isset($_POST['bayar'])){

    $kode = "ZM".rand(10000,99999);

    $user_id = $_SESSION['id'];
    $jumlah  = $_POST['jumlah'];
    $metode  = $_POST['metode'];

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
        'Maal',
        '$jumlah',
        '$metode',
        'Lunas',
        '$bukti'
    )
    ");

    echo "<script>
    alert('Pembayaran Berhasil');
    window.location='maal.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Zakat Maal</title>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<div class="content">

<h2>Pembayaran Zakat Maal</h2>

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

<option>Transfer</option>
<option>Tunai</option>
<option>QRIS</option>

</select>

<br><br>

<button
name="bayar">
Bayar
</button>

</form>

</div>

</body>
</html>