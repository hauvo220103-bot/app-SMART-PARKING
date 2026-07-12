<?php
require_once "../includes/auth.php";
require_login();
?>

<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Lịch sử xe</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">

<h3>Lịch sử xe</h3>

</div>

<div class="table-box">

<table class="table table-bordered">

<thead>

<tr>

<th>#</th>
<th>Biển số</th>
<th>Loại xe</th>
<th>Giờ vào</th>
<th>Giờ ra</th>
<th>Tiền</th>
<th>Trạng thái</th>

</tr>

</thead>

<tbody>

<?php
for($i=1;$i<=10;$i++){
?>

<tr>

<td><?=$i?></td>

<td>59A-12<?=$i?></td>

<td>Xe máy</td>

<td>08:00</td>

<td>10:00</td>

<td>5.000</td>

<td>

<span class="badge bg-success">

Hoàn thành

</span>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>

</html>