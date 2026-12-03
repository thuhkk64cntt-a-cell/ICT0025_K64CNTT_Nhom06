
<?php
// Thông tin kết nối MySQL
$servername = "localhost";
$username = "root";
$password = "";
$database = "QuanLyGiaiTheThao";

// Thiết lập chế độ báo lỗi
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Tạo kết nối đến cơ sở dữ liệu
    $conn = new mysqli(
        $servername,
        $username,
        $password,
        $database
    );

    // Thiết lập bộ mã UTF-8
    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    die("Kết nối cơ sở dữ liệu thất bại: " . $e->getMessage());
}
?>
