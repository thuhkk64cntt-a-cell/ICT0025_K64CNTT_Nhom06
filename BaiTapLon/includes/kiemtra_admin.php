
<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Chỉ tài khoản có vai trò QuanLy mới được truy cập
if (
    !isset($_SESSION["MaTK"]) ||
    !isset($_SESSION["VaiTro"]) ||
    $_SESSION["VaiTro"] !== "QuanLy"
) {
    header("Location: dang_nhap.php");
    exit;
}
?>
