<?php
require_once "../includes/auth.php";
require_login();

include "../config/database.php";

$message = "";

if(isset($_POST['checkout'])){

    $plate_number = mysqli_real_escape_string($conn,$_POST['plate_number']);

    $sql = "SELECT * FROM parking_tickets
            WHERE plate_number='$plate_number'
            AND status='Đang gửi'
            LIMIT 1";

    $query = mysqli_query($conn,$sql);

    if(mysqli_num_rows($query)>0){

        $row = mysqli_fetch_assoc($query);

        // Lấy giá theo loại xe
        switch($row['vehicle_type']){
            case 1:
                $price = 5000;
                break;
            case 2:
                $price = 20000;
                break;
            case 3:
                $price = 7000;
                break;
            default:
                $price = 0;
        }

        $id = $row['id'];

        mysqli_query($conn,"
            UPDATE parking_tickets
            SET
                checkout = NOW(),
                price = '$price',
                status = 'Đã lấy'
            WHERE id='$id'
        ");

        echo "<script>
window.open('../print_bill.php?id=$id','_blank');
window.location='vehicle_out.php';
</script>";
exit();

    }else{

        $message = "<div class='alert alert-danger'>
                        Không tìm thấy xe đang gửi.
                    </div>";

    }

}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Xe ra</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">
<h3>Xe ra</h3>
</div>

<form method="POST" class="form-box">

<?php echo $message; ?>

<div class="row">

<div class="col-md-6">

<label>Biển số xe</label>

<input
type="text"
name="plate_number"
id="plate_number"
class="form-control"
placeholder="59A-12345"
required>

</div>

<div class="col-md-6">

<label>&nbsp;</label>

<button
type="button"
class="btn btn-outline-primary form-control"
data-bs-toggle="modal"
data-bs-target="#qrModal">

<i class="bi bi-qr-code-scan"></i>

Quét mã QR để lấy xe

</button>

</div>

</div>

<br>

<div class="row">

<div class="col-md-6">

<label>Thời gian ra</label>

<input
type="text"
class="form-control"
value="<?php echo date('d/m/Y H:i:s'); ?>"
readonly>

</div>

</div>

<br>

<div class="row">

<div class="col-md-6">

<label>Nhân viên</label>

<input
type="text"
class="form-control"
value="<?php echo $_SESSION['fullname']; ?>"
readonly>

</div>

</div>

<br>

<button
type="submit"
name="checkout"
class="btn btn-success btn-save">

<i class="bi bi-check-circle"></i>

Xác nhận xe ra

</button>

<button
type="button"
class="btn btn-primary btn-save">

<i class="bi bi-printer"></i>

In hóa đơn

</button>

</form>

<!-- Modal quét mã QR -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-qr-code-scan"></i> Quét mã QR trên vé xe</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="qr-reader" style="width:100%"></div>
        <div id="qr-result" class="mt-3"></div>
      </div>
    </div>
  </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
let html5QrCode = null;
const qrModalEl = document.getElementById('qrModal');
const qrResultEl = document.getElementById('qr-result');

// Mở camera khi modal hiện ra
qrModalEl.addEventListener('shown.bs.modal', function () {
    qrResultEl.innerHTML = '';
    html5QrCode = new Html5Qrcode("qr-reader");

    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: 220 },
        (decodedText) => {
            html5QrCode.stop().then(() => {
                handleScanResult(decodedText);
            }).catch(() => {});
        },
        () => { /* không tìm thấy QR trong khung hình, bỏ qua và tiếp tục quét */ }
    ).catch(err => {
        qrResultEl.innerHTML =
            '<div class="alert alert-danger">Không thể mở camera: ' + err + '</div>';
    });
});

// Tắt camera khi đóng modal (tránh camera chạy ngầm)
qrModalEl.addEventListener('hidden.bs.modal', function () {
    if(html5QrCode){
        html5QrCode.stop().catch(() => {});
    }
});

function handleScanResult(decodedText){
    let id = null;

    try {
        const url = new URL(decodedText);
        id = url.searchParams.get('id');
    } catch(e) {
        if(/^\d+$/.test(decodedText)){
            id = decodedText;
        }
    }

    if(!id){
        qrResultEl.innerHTML = '<div class="alert alert-danger">Mã QR không hợp lệ, vui lòng thử lại.</div>';
        return;
    }

    fetch('get_ticket.php?id=' + encodeURIComponent(id))
        .then(res => res.json())
        .then(data => {
            if(data.success){
                document.getElementById('plate_number').value = data.plate_number;
                bootstrap.Modal.getInstance(qrModalEl).hide();
            }else{
                qrResultEl.innerHTML = '<div class="alert alert-warning">' + data.message + '</div>';
            }
        })
        .catch(() => {
            qrResultEl.innerHTML = '<div class="alert alert-danger">Lỗi kết nối server.</div>';
        });
}
</script>

</body>
</html>