<?php
require_once "../includes/auth.php";
require_admin(); // Chỉ Admin mới được xem trang cài đặt hệ thống
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Cài đặt</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">

<h3>Cài đặt hệ thống</h3>

</div>

<div class="form-box">

<div class="mb-3">

<label>Tên bãi xe</label>

<input
type="text"
class="form-control"
value="SMART PARKING">

</div>

<div class="mb-3">

<label>Địa chỉ</label>

<input
type="text"
class="form-control">

</div>

<div class="mb-3">

<label>Số điện thoại</label>

<input
type="text"
class="form-control">

</div>

<div class="mb-3">

<label>Giá xe máy</label>

<input
type="number"
class="form-control"
value="5000">

</div>

<div class="mb-3">

<label>Giá ô tô</label>

<input
type="number"
class="form-control"
value="30000">

</div>

<button class="btn btn-primary">

Lưu cài đặt

</button>

</div>

</div>

</body>

</html>
