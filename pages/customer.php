<?php
require_once "../includes/auth.php";
require_login();
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Quản lý khách hàng</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">

<h3>

<i class="bi bi-people-fill"></i>

Quản lý khách hàng

</h3>

</div>

<div class="form-box">

<div class="row">

<div class="col-md-4">

<label>Họ và tên</label>

<input type="text" class="form-control">

</div>

<div class="col-md-4">

<label>Số điện thoại</label>

<input type="text" class="form-control">

</div>

<div class="col-md-4">

<label>Biển số xe</label>

<input type="text" class="form-control">

</div>

</div>

<br>

<div class="row">

<div class="col-md-4">

<label>Loại xe</label>

<select class="form-select">

<option>Xe máy</option>
<option>Ô tô</option>
<option>Xe điện</option>

</select>

</div>

<div class="col-md-4">

<label>Địa chỉ</label>

<input type="text" class="form-control">

</div>

<div class="col-md-4 d-flex align-items-end">

<button class="btn btn-success w-100">

<i class="bi bi-floppy"></i>

Lưu khách hàng

</button>

</div>

</div>

</div>

<div class="table-box">

<h5>Danh sách khách hàng</h5>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Họ tên</th>
<th>SĐT</th>
<th>Biển số</th>
<th>Loại xe</th>
<th>Thao tác</th>

</tr>

</thead>

<tbody>

<?php
for($i=1;$i<=10;$i++){
?>

<tr>

<td><?=$i?></td>

<td>Khách <?=$i?></td>

<td>09000000<?=$i?></td>

<td>59A-12<?=$i?></td>

<td>Xe máy</td>

<td>

<button class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</button>

<?php if(is_admin()): ?>
<button class="btn btn-danger btn-sm">

<i class="bi bi-trash"></i>

</button>
<?php endif; ?>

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
