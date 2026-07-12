<?php
require_once "../includes/auth.php";
require_login();

include "../config/database.php";

header('Content-Type: application/json; charset=utf-8');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id <= 0){
    echo json_encode(['success'=>false,'message'=>'Mã QR không hợp lệ.']);
    exit;
}

$sql = "SELECT plate_number, status FROM parking_tickets WHERE id='$id'";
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

echo json_encode(['success'=>true,'plate_number'=>$row['plate_number']]);
