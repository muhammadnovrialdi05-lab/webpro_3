<?php
session_start();

$regUser = "";
$regPass = "";
$message = "";

if(isset($_POST['register'])){
    $regUser = $_POST['username'];
    $regPass = $_POST['password'];
    $message = "Registrasi berhasil! Silakan login.";
}

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if($user == $regUser && $pass == $regPass){
        $_SESSION['login'] = true;
        header("Location: dashboard.php");
    }else{
        $message = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login & Register</title>
</head>
<body>

<h2>Registrasi</h2>
<form method="post">
Username : <input type="text" name="username" required><br><br>
Password : <input type="password" name="password" required><br><br>
<input type="submit" name="register" value="Register">
</form>

<h2>Login</h2>
<form method="post">
Username : <input type="text" name="username" required><br><br>
Password : <input type="password" name="password" required><br><br>
<input type="submit" name="login" value="Login">
</form>

<p><?php echo $message; ?></p>

</body>
</html>