<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login_register.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>
<a href="create.php">Tambah Data</a>
<br><br>
<a href="read.php">Lihat Data</a>

</body>
</html>