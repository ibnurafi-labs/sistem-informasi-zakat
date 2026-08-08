<?php

session_start();
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query($koneksi,
"SELECT * FROM users
WHERE id='$id'")
);

if(isset($_POST['update'])){

mysqli_query($koneksi,"
UPDATE users SET

nama='$_POST[nama]',
username='$_POST[username]',
password='$_POST[password]',
level='$_POST[level]'

WHERE id='$id'
");

header("Location:user.php");
}
?>

<form method="POST">

<input
type="text"
name="nama"
value="<?= $data['nama']; ?>">

<input
type="text"
name="username"
value="<?= $data['username']; ?>">

<input
type="text"
name="password"
value="<?= $data['password']; ?>">

<select name="level">

<option value="admin">Admin</option>
<option value="user">User</option>
<option value="pimpinan">Pimpinan</option>

</select>

<button name="update">
Update
</button>

</form>