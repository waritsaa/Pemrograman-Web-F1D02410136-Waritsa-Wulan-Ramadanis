<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

$user=$_POST['username'];
$pass=$_POST['password'];

$data=mysqli_query($conn,"
SELECT * FROM admin
WHERE username='$user' AND password='$pass'
");

if(mysqli_num_rows($data)>0){
$_SESSION['login']=true;
header("Location:index.php");
}else{
echo "<script>alert('Login gagal');</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Login</title>
</head>
<body>

<div class="container">
<form method="POST">

<h2>Login</h2>

<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>

<input type="submit" name="login" value="Login">

</form>
</div>

</body>
</html>
