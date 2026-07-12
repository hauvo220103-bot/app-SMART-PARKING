<?php
include "config/database.php";

if(!isset($_GET['id'])){
    die("Không tìm thấy hóa đơn.");
}

$id = $_GET['id'];

$sql = "
SELECT
parking_tickets.*,
vehicle_types.name
FROM parking_tickets
LEFT JOIN vehicle_types
ON parking_tickets.vehicle_type = vehicle_types.id
WHERE parking_tickets.id='$id'
";

$query = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Hóa đơn</title>

<style>

body{

font-family:Arial;

width:320px;

margin:auto;

padding:20px;

}

h2{

text-align:center;

}

table{

width:100%;

}

td{

padding:6px;

}

hr{

margin:15px 0;

}

</style>

</head>

<body onload="window.print()">

<h2>SMART PARKING</h2>

<hr>

<table>

<tr>

<td>Biển số</td>

<td><?= $row['plate_number']; ?></td>

</tr>

<tr>

<td>Loại xe</td>

<td><?= $row['name']; ?></td>

</tr>

<tr>

<td>Giờ vào</td>

<td><?= $row['checkin']; ?></td>

</tr>

<tr>

<td>Giờ ra</td>

<td><?= $row['checkout']; ?></td>

</tr>

<tr>

<td>Tiền gửi</td>

<td><?= number_format($row['price']); ?> đ</td>

</tr>

</table>

<hr>

<p style="text-align:center">

Cảm ơn quý khách!<br>

Hẹn gặp lại.

</p>

</body>

</html>