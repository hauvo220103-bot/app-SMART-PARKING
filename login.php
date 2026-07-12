<?php
session_start();

include "config/database.php";

if(isset($_SESSION['id'])){
    header("Location: dashboard.php");
    exit();
}

$error = "";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM employees
            WHERE username='$username'
            AND password='$password'";

    $query = mysqli_query($conn, $sql);

    if(mysqli_num_rows($query) > 0){

        $row = mysqli_fetch_assoc($query);

        $_SESSION['id'] = $row['id'];
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['role'] = $row['role'];

        header("Location: dashboard.php");
        exit();

    }else{

        $error = "Sai tài khoản hoặc mật khẩu";

    }

}
?>



<!DOCTYPE html>
<html lang="vi">
<head>

<meta charset="UTF-8">

<title>Đăng nhập</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="login-body">

<div class="login-container">

<div class="login-card text-center">

<div class="logo">🚗</div>

<h2>SMART PARKING</h2>

<p>Đăng nhập hệ thống</p>

<?php
if($error !== ""){
echo '<div class="alert alert-danger">'.$error.'</div>';
}
?>

<form method="post">

<input
type="text"
name="username"
class="form-control mb-3"
placeholder="Tên đăng nhập"
required>

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Mật khẩu"
required>

<button
class="btn btn-primary w-100 btn-login"
name="login">

Đăng nhập

</button>

</form>

<p class="mt-3">
Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
</p>

</div>

</div>

</body>
</html>