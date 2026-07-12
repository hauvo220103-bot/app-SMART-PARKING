<?php
include "config/database.php";

if(!isset($_GET['id'])){
    die("Không tìm thấy vé.");
}

$id = intval($_GET['id']);

$sql = "
SELECT
    parking_tickets.*,
    vehicle_types.name
FROM parking_tickets
LEFT JOIN vehicle_types
ON parking_tickets.vehicle_type = vehicle_types.id
WHERE parking_tickets.id = '$id'
";

$query = mysqli_query($conn,$sql);

if(mysqli_num_rows($query)==0){
    die("Không tìm thấy dữ liệu.");
}

$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Thông tin vé</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>🚗 SMART PARKING</h3>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>
<th>Mã vé</th>
<td><?= $row['id']; ?></td>
</tr>

<tr>
<th>Biển số</th>
<td><?= $row['plate_number']; ?></td>
</tr>

<tr>
<th>Loại xe</th>
<td><?= $row['name']; ?></td>
</tr>

<tr>
<th>Giờ vào</th>
<td><?= $row['checkin']; ?></td>
</tr>

<tr>
<th>Giờ ra</th>
<td><?= $row['checkout']; ?></td>
</tr>

<tr>
<th>Trạng thái</th>
<td><?= $row['status']; ?></td>
</tr>

<tr>
<th>Tiền gửi</th>
<td><?= number_format($row['price']); ?> đ</td>
</tr>

</table>

</div>

</div>

</div>

</body>

</html>