<?php
require_once "../includes/auth.php";
require_admin(); // Chỉ Admin được xem báo cáo

include "../config/database.php";

$total = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) total FROM parking_tickets"));

$parking = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) total FROM parking_tickets WHERE status='Đang gửi'"));

$done = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) total FROM parking_tickets WHERE status='Đã lấy'"));

$money = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(price) total FROM parking_tickets"));

$list = mysqli_query($conn,"
SELECT
parking_tickets.*,
vehicle_types.name
FROM parking_tickets
LEFT JOIN vehicle_types
ON parking_tickets.vehicle_type=vehicle_types.id
ORDER BY parking_tickets.id DESC
");
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Báo cáo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">
<h3>Báo cáo</h3>
</div>

<div class="cards">

<div class="card-item">
<h5>Tổng lượt xe</h5>
<h2><?= $total['total']; ?></h2>
</div>

<div class="card-item">
<h5>Đang gửi</h5>
<h2><?= $parking['total']; ?></h2>
</div>

<div class="card-item">
<h5>Đã lấy</h5>
<h2><?= $done['total']; ?></h2>
</div>

<div class="card-item">
<h5>Doanh thu</h5>
<h2><?= number_format($money['total'] ?? 0); ?> đ</h2>
</div>

</div>

<div class="table-box">

<h4>Danh sách gửi xe</h4>

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>
<th>Biển số</th>
<th>Loại xe</th>
<th>Giờ vào</th>
<th>Giờ ra</th>
<th>Tiền</th>
<th>Trạng thái</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($list)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['plate_number']; ?></td>

<td><?= $row['name']; ?></td>

<td><?= $row['checkin']; ?></td>

<td><?= $row['checkout']; ?></td>

<td><?= number_format($row['price']); ?> đ</td>

<td><?= $row['status']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>
