<?php
session_start();

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $data = $nama;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Data</title>
</head>
<body>

<h2>Tambah Data</h2>

<form method="post">
Nama : <input type="text" name="nama">
<input type="submit" name="simpan" value="Simpan">
</form>

<?php
if(isset($data)){
    echo "<p>Data berhasil disimpan: $data</p>";
}
?>

</body>
</html>