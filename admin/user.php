<?php

session_start();
include "../koneksi.php";

if($_SESSION['level']!='admin'){
    header("Location: ../dashboard.php");
}

$data = mysqli_query($koneksi,
"SELECT * FROM users");

?>

<!DOCTYPE html>
<html>
<head>
<title>Data User</title>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<div class="content">

<h2>Data User</h2>

<a href="tambah_user.php">
Tambah User
</a>

<br><br>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>
<th>Nama</th>
<th>Username</th>
<th>Level</th>
<th>Aksi</th>

</tr>

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $d['id']; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['username']; ?></td>
<td><?= $d['level']; ?></td>
<td>

<a href="edit_user.php?id=<?= $d['id']; ?>">
Edit
</a>

|

<a href="hapus_user.php?id=<?= $d['id']; ?>">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>