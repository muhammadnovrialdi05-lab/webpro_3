<!DOCTYPE html>
<html lang="id">
<head>
    <title>Form Sederhana dengan Validasi</title>
</head>
<body>

<h2>Form Input</h2>
<form method="post" action="">
    Nama:
    <input type="text" name="name" value="<?php echo $name; ?>" required>
    <span style="color: red;">* <?php echo $nameErr; ?></span>
    <br><br>

    Email:
    <input type="email" name="email" value="<?php echo $email; ?>" required>
    <span style="color: red;">* <?php echo $emailErr; ?></span>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <span style="color: red;">* <?php echo $passwordErr; ?></span>
    <br><br>

    <input type="submit" value="Kirim">
</form>

</body>
</html>