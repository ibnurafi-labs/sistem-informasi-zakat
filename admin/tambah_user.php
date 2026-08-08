<?php

session_start();
include "../koneksi.php";

if(isset($_POST['simpan'])){

mysqli_query($koneksi,"
INSERT INTO users
(nama,username,password,level)
VALUES
(
'$_POST[nama]',
'$_POST[username]',
'$_POST[password]',
'$_POST[level]'
)
");

header("Location:user.php");

}
?>

<form method="POST">

<input type="text"
name="nama"
placeholder="Nama">

<input type="text"
name="username"
placeholder="Username">

<input type="text"
name="password"
placeholder="Password">

<select name="level">

<option value="admin">Admin</option>
<option value="user">User</option>
<option value="pimpinan">Pimpinan</option>

</select>

<button name="simpan">
Simpan
</button>

</form>