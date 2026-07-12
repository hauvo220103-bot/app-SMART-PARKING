<?php
require_once "../includes/auth.php";
require_login();

include "../config/database.php";

$result = null;

if(isset($_POST['search'])){

    $plate = mysqli_real_escape_string($conn,$_POST['plate']);

    $sql = "
    SELECT
        parking_tickets.*,
        vehicle_types.name
    FROM parking_tickets
    LEFT JOIN vehicle_types
    ON parking_tickets.vehicle_type = vehicle_types.id
    WHERE parking_tickets.plate_number LIKE '%$plate%'
    ORDER BY parking_tickets.id DESC
    ";

    $result = mysqli_query($conn,$sql);
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Tra cứu xe</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">
<h3>Tra cứu xe</h3>
</div>

<div class="form-box">

<form method="POST">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="plate"
class="form-control"
placeholder="Nhập biển số xe..."
required>

</div>

<div class="col-md-2">

<button
class="btn btn-primary w-100"
name="search">

<i class="bi bi-search"></i>

Tra cứu

</button>

</div>

</div>

</form>

</div>

<?php if($result){ ?>

<div class="table-box">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>Biển số</th>

<th>Loại xe</th>

<th>Giờ vào</th>

<th>Giờ ra</th>

<th>Trạng thái</th>

<th>Tiền</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?= $row['plate_number']; ?></td>

<td><?= $row['name']; ?></td>

<td><?= $row['checkin']; ?></td>

<td><?= $row['checkout']; ?></td>

<td><?= $row['status']; ?></td>

<td><?= number_format($row['price']); ?> đ</td>

</tr>

<?php
}

}else{
?>

<tr>

<td colspan="6" class="text-center">

Không tìm thấy dữ liệu

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<?php } ?>

</div>

</body>

</html>