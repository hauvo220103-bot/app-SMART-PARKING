<?php
require_once "../includes/auth.php";
require_login();

include "../config/database.php";

header('Content-Type: application/json; charset=utf-8');

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if($id <= 0){
    echo json_encode(['success'=>false,'message'=>'Mã QR không hợp lệ.']);
    exit;
}

$sql = "SELECT * FROM parking_tickets WHERE id='$id'";
$query = mysqli_query($conn,$sql);

if(!$query || mysqli_num_rows($query)==0){
    echo json_encode(['success'=>false,'message'=>'Không tìm thấy vé xe này.']);
    exit;
}

$row = mysqli_fetch_assoc($query);

if($row['status'] != 'Đang gửi'){
    echo json_encode(['success'=>false,'message'=>'Xe này đã được lấy ra trước đó rồi.']);
    exit;
}

switch($row['vehicle_type']){
    case 1: $price = 5000; break;
    case 2: $price = 20000; break;
    case 3: $price = 7000; break;
    default: $price = 0;
}

mysqli_query($conn,"
    UPDATE parking_tickets
    SET checkout = NOW(), price = '$price', status = 'Đã lấy'
    WHERE id='$id'
");

echo json_encode([
    'success' => true,
    'id' => $id,
    'plate_number' => $row['plate_number'],
    'price' => $price
]);
