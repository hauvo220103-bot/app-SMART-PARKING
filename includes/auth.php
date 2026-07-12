<?php
/**
 * File dùng chung để kiểm tra đăng nhập và phân quyền.
 * Include file này ở ĐẦU mỗi trang cần bảo vệ (thay vì tự check session rời rạc).
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Tự động xác định đường dẫn gốc (root) của app,
 * dựa vào việc trang hiện tại có nằm trong /pages/ hay không.
 * Dùng chung logic với sidebar.php để tránh redirect sai đường dẫn.
 */
function app_root() {
    return (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? "../" : "";
}

/**
 * Bắt buộc phải đăng nhập mới được xem trang.
 * Áp dụng cho TẤT CẢ các trang trong hệ thống (Admin lẫn Nhân viên).
 */
function require_login() {
    if (!isset($_SESSION['id'])) {
        header("Location: " . app_root() . "login.php");
        exit;
    }
}

/**
 * Kiểm tra có phải Admin không (dùng để ẩn/hiện giao diện).
 */
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';
}

/**
 * Bắt buộc phải là Admin mới được xem trang.
 * Nhân viên cố tình gõ thẳng URL vào trang Admin sẽ bị đá về Dashboard,
 * KHÔNG chỉ ẩn menu như trước (ẩn menu không phải là bảo mật thật sự).
 */
function require_admin() {
    require_login(); // luôn kiểm tra đăng nhập trước

    if (!is_admin()) {
        header("Location: " . app_root() . "dashboard.php?error=no_permission");
        exit;
    }
}
