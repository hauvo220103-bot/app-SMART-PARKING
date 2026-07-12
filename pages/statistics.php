<?php
require_once "../includes/auth.php";
require_login();
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Thống kê</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">

<h3>Thống kê</h3>

</div>

<div class="cards">

<div class="card-item">
<h5>Xe trong bãi</h5>
<h2>125</h2>
</div>

<div class="card-item">
<h5>Xe ra hôm nay</h5>
<h2>98</h2>
</div>

<div class="card-item">
<h5>Doanh thu</h5>
<h2>5.250.000đ</h2>
</div>

<div class="card-item">
<h5>Nhân viên</h5>
<h2>12</h2>
</div>

</div>

<div class="table-box">

<h4>Biểu đồ doanh thu</h4>

<div style="height:350px;background:#f5f5f5;border-radius:10px;display:flex;align-items:center;justify-content:center;">

Chart.js (sẽ tích hợp sau)

</div>

</div>

</div>

</body>

</html>