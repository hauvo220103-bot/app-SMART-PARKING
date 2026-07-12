<?php
require_once "../includes/auth.php";
require_login();

include "../config/database.php";

header('Content-Type: application/json; charset=utf-8');

$plate = isset($_GET['plate']) ? trim($_GET['plate']) : '';

if($plate === ''){
    echo json_encode(['success'=>false,'message'=>'Vui lòng nhập biển số xe.']);
    exit;
}

$plate_esc = mysqli_real_escape_string($conn,$plate);

$sql = "SELECT id FROM parking_tickets
        WHERE plate_number='$plate_esc'
        AND status='Đang gửi'
        ORDER BY id DESC LIMIT 1";

$query = mysqli_query($conn,$sql);

if(!$query || mysqli_num_rows($query)==0){
    echo json_encode(['success'=>false,'message'=>'Không tìm thấy xe đang gửi với biển số này.']);
    exit;
}

$row = mysqli_fetch_assoc($query);

echo json_encode(['success'=>true,'id'=>$row['id']]);
