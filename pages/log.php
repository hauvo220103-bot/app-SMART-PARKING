<?php
require_once "../includes/auth.php";
require_login();
?>

<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Nhật ký hệ thống</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/header.php"; ?>

<div class="table-box">

<h4>Nhật ký hoạt động</h4>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>STT</th>
<th>Thời gian</th>
<th>Nhân viên</th>
<th>Hành động</th>

</tr>

</thead>

<tbody>

<?php

for($i=1;$i<=20;$i++){

?>

<tr>

<td><?=$i?></td>

<td><?=date("d/m/Y H:i")?></td>

<td>Administrator</td>

<td>Đăng nhập hệ thống</td>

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
