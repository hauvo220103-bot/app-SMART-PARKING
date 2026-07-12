<?php
require_once "../includes/auth.php";
require_login();
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Quản lý thẻ xe</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">

<h3>

<i class="bi bi-credit-card-2-front-fill"></i>

Quản lý thẻ xe

</h3>

</div>

<div class="form-box">

<div class="row">

<div class="col-md-6">

<label>Mã thẻ</label>

<input type="text" class="form-control">

</div>

<div class="col-md-6">

<label>Loại thẻ</label>

<select class="form-select">

<option>RFID</option>
<option>QR Code</option>

</select>

</div>

</div>

<br>

<button class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Thêm thẻ

</button>

</div>

<div class="table-box">

<table class="table table-striped">

<thead>

<tr>

<th>ID</th>
<th>Mã thẻ</th>
<th>Loại</th>
<th>Trạng thái</th>
<th></th>

</tr>

</thead>

<tbody>

<?php
for($i=1;$i<=20;$i++){
?>

<tr>

<td><?=$i?></td>

<td>RFID<?=1000+$i?></td>

<td>RFID</td>

<td>

<span class="badge bg-success">

Đang sử dụng

</span>

</td>

<td>

<button class="btn btn-warning btn-sm">

Sửa

</button>

<button class="btn btn-danger btn-sm">

Xóa

</button>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</body>

</html>