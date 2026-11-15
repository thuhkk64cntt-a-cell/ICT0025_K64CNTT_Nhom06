<?php
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Lỗi kết nối: " . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS quanlythethao
        CHARACTER SET utf8mb4
        COLLATE utf8mb4_unicode_ci";

if ($conn->query($sql)) {
    echo "Tạo database quanlythethao thành công!";
} else {
    echo "Lỗi: " . $conn->error;
}

$conn->close();
?>