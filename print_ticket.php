<?php
include "config/database.php";

// Kiểm tra ID
if(!isset($_GET['id'])){
    die("Không tìm thấy vé.");
}

$id = intval($_GET['id']);

// Lấy thông tin vé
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

// Xây dựng đường dẫn tuyệt đối tới ticket_info.php để nhúng vào QR
// (tự động đúng dù đổi tên thư mục cài đặt, không hard-code "localhost/Giuxe")
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['PHP_SELF'])), '/');
$qrText = $protocol . "://" . $host . $basePath . "/ticket_info.php?id=" . $row['id'];
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Vé gửi xe</title>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

<style>

body{
    width:320px;
    margin:auto;
    padding:20px;
    font-family:Arial, sans-serif;
}

h2{
    text-align:center;
    margin-bottom:10px;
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

.qrcode{
    text-align:center;
    margin:20px 0;
    display:flex;
    justify-content:center;
}

.footer{
    text-align:center;
    font-size:14px;
}

</style>

</head>

<body>

<h2>🚗 SMART PARKING</h2>

<hr>

<table>

<tr>
<td><b>Mã vé</b></td>
<td>#<?= $row['id']; ?></td>
</tr>

<tr>
<td><b>Biển số</b></td>
<td><?= $row['plate_number']; ?></td>
</tr>

<tr>
<td><b>Loại xe</b></td>
<td><?= $row['name']; ?></td>
</tr>

<tr>
<td><b>Giờ vào</b></td>
<td><?= $row['checkin']; ?></td>
</tr>

<tr>
<td><b>Trạng thái</b></td>
<td><?= $row['status']; ?></td>
</tr>

</table>

<div class="qrcode" id="qrcode"></div>

<hr>

<div class="footer">

<b>Giữ vé cẩn thận</b><br>

Xuất trình vé hoặc đưa mã QR này để lấy xe.<br><br>

Xin cảm ơn!

</div>

<script>
// Sinh mã QR ngay trên trình duyệt (không cần thư viện PHP phía server)
new QRCode(document.getElementById("qrcode"), {
    text: <?= json_encode($qrText); ?>,
    width: 160,
    height: 160
});

// Đợi QR vẽ xong rồi mới in, tránh in ra tờ vé thiếu QR
window.onload = function(){
    setTimeout(function(){
        window.print();
    }, 300);
};
</script>

</body>

</html>
