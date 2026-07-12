<?php
session_start();

include "config/database.php";

if(isset($_SESSION['id'])){
    header("Location: dashboard.php");
    exit();
}

$error = "";
$success = "";

if(isset($_POST['register'])){

    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if($fullname === "" || $username === "" || $password === "" || $confirm === ""){

        $error = "Vui lòng nhập đầy đủ thông tin.";

    } elseif(strlen($password) < 6){

        $error = "Mật khẩu phải có ít nhất 6 ký tự.";

    } elseif($password !== $confirm){

        $error = "Mật khẩu xác nhận không khớp.";

    } else {

        $fullname_esc = mysqli_real_escape_string($conn,$fullname);
        $username_esc = mysqli_real_escape_string($conn,$username);
        $password_esc = mysqli_real_escape_string($conn,$password);

        $check = mysqli_query($conn,"SELECT id FROM employees WHERE username='$username_esc'");

        if(mysqli_num_rows($check) > 0){

            $error = "Tên đăng nhập đã tồn tại, vui lòng chọn tên khác.";

        } else {

            // Tài khoản tự đăng ký luôn mặc định là "Nhân viên".
            // Muốn nâng lên Admin phải nhờ Admin hiện tại vào mục
            // "Nhân viên" trên Dashboard để đổi quyền — không cho tự chọn Admin ở đây.
            mysqli_query($conn,"
                INSERT INTO employees (fullname, username, password, role)
                VALUES ('$fullname_esc','$username_esc','$password_esc','Nhân viên')
            ");

            $success = "Đăng ký thành công! Bạn có thể đăng nhập ngay bây giờ.";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="vi">
<head>

<meta charset="UTF-8">

<title>Đăng ký tài khoản</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="login-body">

<div class="login-container">

<div class="login-card text-center">

<div class="logo">🚗</div>

<h2>SMART PARKING</h2>

<p>Đăng ký tài khoản nhân viên</p>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<?php if(!$success): ?>

<form method="post">

<input
type="text"
name="fullname"
class="form-control mb-3"
placeholder="Họ và tên"
value="<?= isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : '' ?>"
required>

<input
type="text"
name="username"
class="form-control mb-3"
placeholder="Tên đăng nhập"
value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
required>

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Mật khẩu (tối thiểu 6 ký tự)"
required>

<input
type="password"
name="confirm_password"
class="form-control mb-3"
placeholder="Xác nhận mật khẩu"
required>

<button
class="btn btn-primary w-100 btn-login"
name="register">

Đăng ký

</button>

</form>

<?php endif; ?>

<p class="mt-3">
<a href="login.php">← Quay lại đăng nhập</a>
</p>

</div>

</div>

</body>
</html>
