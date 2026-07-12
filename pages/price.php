<?php
require_once "../includes/auth.php";
require_login();
?>
<!DOCTYPE html>
<html lang="vi">
<head>

<meta charset="UTF-8">
<title>Quản lý giá vé</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">

<h3>Quản lý giá vé</h3>

</div>

<div class="form-box">

<div class="row">

<div class="col-md-4">

<label>Xe máy</label>

<input type="number" class="form-control" value="5000">

</div>

<div class="col-md-4">

<label>Xe điện</label>

<input type="number" class="form-control" value="5000">

</div>

<div class="col-md-4">

<label>Ô tô</label>

<input type="number" class="form-control" value="30000">

</div>

</div>

<br>

<button class="btn btn-primary">

Lưu bảng giá

</button>

</div>

</div>

</body>

</html>