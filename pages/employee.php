<?php
require_once "../includes/auth.php";
require_admin(); // Chỉ Admin được quản lý nhân viên (kiểm tra đăng nhập TRƯỚC rồi mới check quyền)

include "../config/database.php";

/* Thêm nhân viên */
if(isset($_POST['save'])){

    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);
    $role = $_POST['role'];

    mysqli_query($conn,"
    INSERT INTO employees(fullname,username,password,role)
    VALUES('$fullname','$username','$password','$role')
    ");

    header("Location: employee.php");
    exit();
}

/* Xóa nhân viên */
if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    // Không cho tự xóa chính tài khoản Admin đang đăng nhập
    if($id != $_SESSION['id']){
        mysqli_query($conn,"DELETE FROM employees WHERE id='$id'");
    }

    header("Location: employee.php");
    exit();
}

$list = mysqli_query($conn,"SELECT * FROM employees ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Nhân viên</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<div class="topbar">
<h3>Quản lý nhân viên</h3>
</div>

<div class="form-box">

<form method="POST">

<div class="row">

<div class="col-md-3">
<input type="text" name="fullname" class="form-control" placeholder="Họ tên" required>
</div>

<div class="col-md-3">
<input type="text" name="username" class="form-control" placeholder="Tên đăng nhập" required>
</div>

<div class="col-md-2">
<input type="password" name="password" class="form-control" placeholder="Mật khẩu" required>
</div>

<div class="col-md-2">
<select name="role" class="form-select">
<option value="Admin">Admin</option>
<option value="Nhân viên" selected>Nhân viên</option>
</select>
</div>

<div class="col-md-2">
<button class="btn btn-success w-100" name="save">
<i class="bi bi-plus-circle"></i>
Thêm
</button>
</div>

</div>

</form>

</div>

<div class="table-box">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>
<th>Họ tên</th>
<th>Tài khoản</th>
<th>Chức vụ</th>
<th width="120">Thao tác</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($list)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['fullname']); ?></td>

<td><?= htmlspecialchars($row['username']); ?></td>

<td>
<?php if($row['role']=='Admin'): ?>
<span class="badge bg-danger">Admin</span>
<?php else: ?>
<span class="badge bg-secondary">Nhân viên</span>
<?php endif; ?>
</td>

<td>

<?php if($row['id'] != $_SESSION['id']): ?>
<a href="?delete=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Xóa nhân viên này?')">

<i class="bi bi-trash"></i>

</a>
<?php else: ?>
<span class="text-muted small">Tài khoản hiện tại</span>
<?php endif; ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>
