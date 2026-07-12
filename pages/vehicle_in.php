<?php
require_once "../includes/auth.php";
require_login();

include "../config/database.php";

if(isset($_POST['save'])){

    $plate_number = mysqli_real_escape_string($conn,$_POST['plate_number']);
    $vehicle_type = $_POST['vehicle_type'];
    $employee_id = $_SESSION['id'];

    $sql = "INSERT INTO parking_tickets
            (plate_number, vehicle_type, checkin, status, employee_id)
            VALUES
            ('$plate_number',
             '$vehicle_type',
             NOW(),
             'Đang gửi',
             '$employee_id')";

    if(mysqli_query($conn,$sql)){

    $id = mysqli_insert_id($conn);

    echo "<script>
            window.open('../print_ticket.php?id=$id','_blank');
            window.location='vehicle_in.php';
          </script>";

    exit();


    }else{

        echo "<script>alert('Lỗi: ".mysqli_error($conn)."');</script>";

    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Xe vào</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

    <div class="topbar">
        <h3>Xe vào</h3>
    </div>

    <form method="POST" class="form-box">

        <div class="row">

            <div class="col-md-6">

                <label>Biển số xe</label>

                <input
                type="text"
                name="plate_number"
                class="form-control"
                placeholder="59A-12345"
                required>

            </div>

            <div class="col-md-6">

                <label>Loại xe</label>

                <select
                name="vehicle_type"
                class="form-select">

                    <option value="1">Xe máy</option>
                    <option value="2">Ô tô</option>
                    <option value="3">Xe điện</option>

                </select>

            </div>

        </div>

        <br>

        <div class="row">

            <div class="col-md-6">

                <label>Giờ vào</label>

                <input
                type="text"
                class="form-control"
                value="<?php echo date('d/m/Y H:i:s'); ?>"
                readonly>

            </div>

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
        name="save"
        class="btn btn-primary btn-save">

            <i class="bi bi-floppy"></i>

            Lưu xe

        </button>

        <button
        type="button"
        class="btn btn-success btn-save">

            <i class="bi bi-printer"></i>

            In vé

        </button>

    </form>

</div>

</body>
</html>