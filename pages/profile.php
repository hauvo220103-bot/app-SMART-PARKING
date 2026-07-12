<?php
require_once "../includes/auth.php";
require_login();
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Thông tin cá nhân</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/header.php"; ?>

<div class="form-box">

<h4>Thông tin cá nhân</h4>

<div class="text-center mb-4">

<img src="../assets/images/avatar.png"

width="120"

height="120"

class="rounded-circle border">

</div>

<div class="mb-3">

<label>Họ tên</label>

<input
type="text"
class="form-control"
value="<?=htmlspecialchars($_SESSION['fullname'])?>">

</div>

<div class="mb-3">

<label>Vai trò</label>

<input
type="text"
class="form-control"
value="<?= is_admin() ? 'Admin' : 'Nhân viên' ?>"
disabled>

</div>

<div class="mb-3">

<label>Tên đăng nhập</label>

<input
type="text"
class="form-control"
value="admin">

</div>

<div class="mb-3">

<label>Mật khẩu mới</label>

<input
type="password"
class="form-control">

</div>

<button class="btn btn-primary">

Cập nhật

</button>

</div>

</div>

</body>

</html>
