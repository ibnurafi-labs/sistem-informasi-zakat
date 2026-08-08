<?php
session_start();
include "koneksi.php";


if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = mysqli_query($koneksi,"
    SELECT * FROM users
    WHERE username='$username'
    AND password='$password'
    ");

    if(mysqli_num_rows($sql)>0){

        $data = mysqli_fetch_assoc($sql);

        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['level'] = $data['level'];

        header("Location: dashboard.php");
        exit;

    }else{

        echo "<script>
        alert('Login Gagal');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Sistem Zakat</title>

<link rel="stylesheet" href="style.css">

</head>

<body class="login-page">

<div class="login-box">

<h2>SISTEM INFORMASI ZAKAT</h2>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
type="submit"
name="login">
LOGIN
</button>

</form>

</div>

</body>
</html>