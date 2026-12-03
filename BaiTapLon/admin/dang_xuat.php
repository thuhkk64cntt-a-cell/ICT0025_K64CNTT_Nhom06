
<?php
session_start();

// Xóa toàn bộ dữ liệu phiên đăng nhập
$_SESSION = [];

// Xóa cookie phiên đăng nhập
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Hủy phiên
session_destroy();

// Quay về trang chủ
header("Location: ../index.php");
exit;
?>
