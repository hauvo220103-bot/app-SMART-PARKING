<?php
require_once "../includes/auth.php";
require_login();
?>

<!DOCTYPE html>

<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Trạm quét QR</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">

<h3><i class="bi bi-qr-code"></i> Trạm quét QR</h3>

</div>

<div class="row mt-4">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header">
In lại vé (tìm theo biển số)
</div>

<div class="card-body">

<label>Biển số xe đang gửi</label>

<div class="input-group mb-2">
<input type="text" id="plateInput" class="form-control" placeholder="59A-12345">
<button class="btn btn-success" onclick="reprintTicket()">
<i class="bi bi-printer"></i> Tìm &amp; in vé
</button>
</div>

<div id="reprint-result"></div>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-primary text-white">
Quét QR — Cho xe ra tự động
</div>

<div class="card-body">

<div id="qr-reader" style="width:100%"></div>

<div id="qr-result" class="mt-3"></div>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
const qrResultEl = document.getElementById('qr-result');
const html5QrCode = new Html5Qrcode("qr-reader");
let scannerRunning = false;

function startScanner(){
    if(scannerRunning) return;
    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: 220 },
        (decodedText) => {
            html5QrCode.pause();
            handleScan(decodedText);
        },
        () => {}
    ).then(() => { scannerRunning = true; })
     .catch(err => {
        qrResultEl.innerHTML = '<div class="alert alert-danger">Không thể mở camera: ' + err + '</div>';
    });
}

function handleScan(decodedText){
    let id = null;
    try {
        const url = new URL(decodedText);
        id = url.searchParams.get('id');
    } catch(e) {
        if(/^\d+$/.test(decodedText)) id = decodedText;
    }

    if(!id){
        qrResultEl.innerHTML = '<div class="alert alert-danger">Mã QR không hợp lệ.</div>';
        setTimeout(() => html5QrCode.resume(), 1500);
        return;
    }

    const formData = new FormData();
    formData.append('id', id);

    fetch('ajax_checkout.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                qrResultEl.innerHTML =
                    '<div class="alert alert-success">' +
                    '✅ Xe <b>' + data.plate_number + '</b> đã ra. Tiền gửi: <b>' +
                    Number(data.price).toLocaleString('vi-VN') + ' đ</b>' +
                    '</div>';
                window.open('../print_bill.php?id=' + data.id, '_blank');
            }else{
                qrResultEl.innerHTML = '<div class="alert alert-warning">' + data.message + '</div>';
            }
            setTimeout(() => html5QrCode.resume(), 2000);
        })
        .catch(() => {
            qrResultEl.innerHTML = '<div class="alert alert-danger">Lỗi kết nối server.</div>';
            setTimeout(() => html5QrCode.resume(), 2000);
        });
}

startScanner();

function reprintTicket(){
    const plate = document.getElementById('plateInput').value.trim();
    const box = document.getElementById('reprint-result');

    if(!plate){
        box.innerHTML = '<div class="alert alert-warning mt-2">Vui lòng nhập biển số xe.</div>';
        return;
    }

    fetch('find_ticket_by_plate.php?plate=' + encodeURIComponent(plate))
        .then(res => res.json())
        .then(data => {
            if(data.success){
                box.innerHTML = '';
                window.open('../print_ticket.php?id=' + data.id, '_blank');
            }else{
                box.innerHTML = '<div class="alert alert-warning mt-2">' + data.message + '</div>';
            }
        })
        .catch(() => {
            box.innerHTML = '<div class="alert alert-danger mt-2">Lỗi kết nối server.</div>';
        });
}
</script>

</body>

</html>
