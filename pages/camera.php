<?php
require_once "../includes/auth.php";
require_login();
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Camera</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

    <div class="topbar">

        <h3>
            <i class="bi bi-camera-video"></i>
            Camera giám sát
        </h3>

    </div>

    <div class="row mt-4">

        <div class="col-lg-6">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    Camera cổng vào

                </div>

                <div class="card-body text-center">

                    <div style="
                        width:100%;
                        height:350px;
                        background:#000;
                        color:#fff;
                        display:flex;
                        justify-content:center;
                        align-items:center;
                        font-size:30px;
                        border-radius:10px;">

                        CAMERA 1

                    </div>

                    <br>

                    <button class="btn btn-success">

                        <i class="bi bi-camera-fill"></i>

                        Chụp ảnh

                    </button>

                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="card shadow">

                <div class="card-header bg-success text-white">

                    Camera cổng ra

                </div>

                <div class="card-body text-center">

                    <div style="
                        width:100%;
                        height:350px;
                        background:#000;
                        color:#fff;
                        display:flex;
                        justify-content:center;
                        align-items:center;
                        font-size:30px;
                        border-radius:10px;">

                        CAMERA 2

                    </div>

                    <br>

                    <button class="btn btn-primary">

                        <i class="bi bi-camera-fill"></i>

                        Chụp ảnh

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>