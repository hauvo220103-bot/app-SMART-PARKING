<?php
// sidebar.php luôn được include SAU khi auth.php đã load ở trang cha,
// nhưng vẫn phòng hờ trường hợp gọi trực tiếp.
if (!function_exists('is_admin')) {
    require_once __DIR__ . "/auth.php";
}

$current = basename($_SERVER['PHP_SELF']);
$root = app_root();
?>


<div class="sidebar">

    <div class="logo">
        🚗 SMART <br> PARKING
    </div>

    <ul>

        <li class="<?= $current=='dashboard.php' ? 'active' : '' ?>">
            <a href="<?= $root ?>dashboard.php">
                <i class="bi bi-house-door-fill"></i>
                Dashboard
            </a>
        </li>

        <li class="<?= $current=='vehicle_in.php' ? 'active' : '' ?>">
            <a href="<?= $root ?>pages/vehicle_in.php">
                <i class="bi bi-car-front-fill"></i>
                Xe vào
            </a>
        </li>

        <li class="<?= $current=='vehicle_out.php' ? 'active' : '' ?>">
            <a href="<?= $root ?>pages/vehicle_out.php">
                <i class="bi bi-truck"></i>
                Xe ra
            </a>
        </li>

        <li class="<?= $current=='qrcode.php' ? 'active' : '' ?>">
            <a href="<?= $root ?>pages/qrcode.php">
                <i class="bi bi-qr-code"></i>
                Trạm QR
            </a>
        </li>

        <li class="<?= $current=='search.php' ? 'active' : '' ?>">
            <a href="<?= $root ?>pages/search.php">
                <i class="bi bi-search"></i>
                Tra cứu
            </a>
        </li>

<?php if (is_admin()) { ?>

<li class="<?= $current=='report.php' ? 'active' : '' ?>">
    <a href="<?= $root ?>pages/report.php">
        <i class="bi bi-bar-chart-fill"></i>
        Báo cáo
    </a>
</li>

<li class="<?= $current=='employee.php' ? 'active' : '' ?>">
    <a href="<?= $root ?>pages/employee.php">
        <i class="bi bi-person-fill"></i>
        Nhân viên
    </a>
</li>

<li class="<?= $current=='setting.php' ? 'active' : '' ?>">
    <a href="<?= $root ?>pages/setting.php">
        <i class="bi bi-gear-fill"></i>
        Cài đặt
    </a>
</li>

<?php } ?>

<li class="<?= $current=='change_password.php' ? 'active' : '' ?>">
    <a href="<?= $root ?>pages/change_password.php">
        <i class="bi bi-key-fill"></i>
        Đổi mật khẩu
    </a>
</li>

        <li>
            <a href="<?= $root ?>logout.php">
                <i class="bi bi-box-arrow-left"></i>
                Đăng xuất
            </a>
        </li>

    </ul>

</div>
