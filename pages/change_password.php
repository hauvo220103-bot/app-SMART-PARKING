<?php
require_once "../includes/auth.php";
require_login();

include "../config/database.php";

$message="";

if(isset($_POST['change'])){

    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $id = $_SESSION['id'];

    $sql = mysqli_query($conn,"SELECT * FROM employees WHERE id='$id'");
    $user = mysqli_fetch_assoc($sql);

    if($old != $user['password']){

        $message="<div class='alert alert-danger'>Mật khẩu cũ không đúng!</div>";

    }elseif($new != $confirm){

        $message="<div class='alert alert-warning'>Mật khẩu xác nhận không khớp!</div>";

    }else{

        mysqli_query($conn,"
        UPDATE employees
        SET password='$new'
        WHERE id='$id'
        ");

        $message="<div class='alert alert-success'>Đổi mật khẩu thành công!</div>";

    }

}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Đổi mật khẩu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">

<h3>Đổi mật khẩu</h3>

</div>

<div class="form-box">

<?= $message; ?>

<form method="POST">

<label>Mật khẩu cũ</label>

<input
type="password"
name="old_password"
class="form-control"
required>

<br>

<label>Mật khẩu mới</label>

<input
type="password"
name="new_password"
class="form-control"
required>

<br>

<label>Xác nhận mật khẩu</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

<br>

<button
class="btn btn-primary"
name="change">

<i class="bi bi-key-fill"></i>

Đổi mật khẩu

</button>

</form>

</div>

</div>

</body>

</html>