<?php
require_once "includes/auth.php";
require_login();

include "config/database.php";

/* Thống kê */
$xe_may = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM parking_tickets WHERE vehicle_type=1 AND status='Đang gửi'"))['total'];

$o_to = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM parking_tickets WHERE vehicle_type=2 AND status='Đang gửi'"))['total'];

$xe_dien = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM parking_tickets WHERE vehicle_type=3 AND status='Đang gửi'"))['total'];

/* Doanh thu chỉ tính khi là Admin, nhân viên không được xem số liệu tài chính */
$doanh_thu = 0;
if(is_admin()){
    $doanh_thu = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(price) total FROM parking_tickets WHERE status='Đã lấy'"))['total'];
    if($doanh_thu=="") $doanh_thu=0;
}

/* Danh sách xe đang gửi */
$list = mysqli_query($conn,"
SELECT
parking_tickets.*,
vehicle_types.name
FROM parking_tickets
LEFT JOIN vehicle_types
ON parking_tickets.vehicle_type=vehicle_types.id
WHERE parking_tickets.status='Đang gửi'
ORDER BY parking_tickets.checkin DESC
");
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<?php include "includes/sidebar.php"; ?>

<div class="main">

<div class="top-header">

<h4>📊 Dashboard</h4>

<div class="right">

<span id="clock"></span>

<div class="user">
<?php echo htmlspecialchars($_SESSION['fullname']); ?>
<?php if(is_admin()): ?>
<span class="badge bg-danger ms-1">Admin</span>
<?php else: ?>
<span class="badge bg-secondary ms-1">Nhân viên</span>
<?php endif; ?>
</div>

</div>

</div>

<?php if(isset($_GET['error']) && $_GET['error']=='no_permission'): ?>
<div class="alert alert-danger m-3">
Bạn không có quyền truy cập chức năng đó. Chỉ Admin mới được phép.
</div>
<?php endif; ?>

<div class="cards">

<div class="card-item">
<h5>Xe máy</h5>
<h2><?php echo $xe_may; ?></h2>
</div>

<div class="card-item">
<h5>Ô tô</h5>
<h2><?php echo $o_to; ?></h2>
</div>

<div class="card-item">
<h5>Xe điện</h5>
<h2><?php echo $xe_dien; ?></h2>
</div>

<?php if(is_admin()): ?>
<div class="card-item">
<h5>Doanh thu</h5>
<h2><?php echo number_format($doanh_thu,0,",","."); ?> đ</h2>
</div>
<?php endif; ?>

</div>

<div class="table-box">

<h4>Xe đang gửi</h4>

<table class="table table-bordered table-hover mt-3">

<thead class="table-light">

<tr>
<th>Biển số</th>
<th>Loại xe</th>
<th>Giờ vào</th>
<th>Trạng thái</th>
</tr>

</thead>

<tbody>

<?php
if(mysqli_num_rows($list)>0){

while($row=mysqli_fetch_assoc($list)){
?>

<tr>

<td><?php echo $row['plate_number']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo date("d/m/Y H:i",strtotime($row['checkin'])); ?></td>

<td>
<span class="badge bg-success">
<?php echo $row['status']; ?>
</span>
</td>

</tr>

<?php
}

}else{
?>

<tr>
<td colspan="4" class="text-center">
Chưa có dữ liệu
</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<script>

function updateClock(){

const now=new Date();

document.getElementById("clock").innerHTML=
now.toLocaleDateString("vi-VN")+" "+
now.toLocaleTimeString("vi-VN");

}

updateClock();

setInterval(updateClock,1000);

</script>

</body>
</html>
