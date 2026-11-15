<?php
include "db_connect.php";

// 1. BANG TAIKHOAN
$sql1 = "CREATE TABLE IF NOT EXISTS TaiKhoan (
    MaTK INT AUTO_INCREMENT PRIMARY KEY,
    TenDangNhap VARCHAR(50) NOT NULL UNIQUE,
    MatKhauHash VARCHAR(255) NOT NULL,
    VaiTro VARCHAR(20) NOT NULL,
    TrangThai TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

// 2. BANG SINHVIEN
$sql2 = "CREATE TABLE IF NOT EXISTS SinhVien (
    MaSV VARCHAR(20) PRIMARY KEY,
    MaTK INT NOT NULL UNIQUE,
    HoTen VARCHAR(100) NOT NULL,
    Lop VARCHAR(50) NOT NULL,
    Khoa VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE,
    SoDienThoai VARCHAR(15),

    CONSTRAINT fk_sv_tk
    FOREIGN KEY (MaTK)
    REFERENCES TaiKhoan(MaTK)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

// 3. BANG MONTHETHAO
$sql3 = "CREATE TABLE IF NOT EXISTS MonTheThao (
    MaMon INT AUTO_INCREMENT PRIMARY KEY,
    TenMon VARCHAR(100) NOT NULL,
    MoTa TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

// 4. BANG GIAIDAU
$sql4 = "CREATE TABLE IF NOT EXISTS GiaiDau (
    MaGiai INT AUTO_INCREMENT PRIMARY KEY,
    MaMon INT NOT NULL,
    TenGiai VARCHAR(150) NOT NULL,
    NgayBatDau DATE NOT NULL,
    NgayKetThuc DATE NOT NULL,
    DiaDiem VARCHAR(150),
    TrangThai VARCHAR(30),

    CONSTRAINT fk_giai_mon
    FOREIGN KEY (MaMon)
    REFERENCES MonTheThao(MaMon)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    CONSTRAINT chk_ngay_giai
    CHECK (NgayKetThuc >= NgayBatDau)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

// 5. BANG DOITHAMGIA
$sql5 = "CREATE TABLE IF NOT EXISTS DoiThamGia (
    MaDoi INT AUTO_INCREMENT PRIMARY KEY,
    MaGiai INT NOT NULL,
    TenDoi VARCHAR(100) NOT NULL,
    TenLop VARCHAR(50),
    NgayThanhLap DATE,

    UNIQUE KEY uq_doi_giai (MaDoi, MaGiai),

    CONSTRAINT fk_doi_giai
    FOREIGN KEY (MaGiai)
    REFERENCES GiaiDau(MaGiai)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

// 6. BANG DANGKY GIAI
$sql6 = "CREATE TABLE IF NOT EXISTS DangKyGiai (
    MaDangKy INT AUTO_INCREMENT PRIMARY KEY,
    MaSV VARCHAR(20) NOT NULL,
    MaGiai INT NOT NULL,
    MaDoi INT NULL,
    NgayDangKy DATE NOT NULL,
    TrangThai VARCHAR(30),

    UNIQUE KEY uq_sv_giai (MaSV, MaGiai),

    CONSTRAINT fk_dk_sv
    FOREIGN KEY (MaSV)
    REFERENCES SinhVien(MaSV)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    CONSTRAINT fk_dk_giai
    FOREIGN KEY (MaGiai)
    REFERENCES GiaiDau(MaGiai)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    CONSTRAINT fk_dk_doi_giai
    FOREIGN KEY (MaDoi, MaGiai)
    REFERENCES DoiThamGia(MaDoi, MaGiai)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

// 7. BANG TRANDAU
$sql7 = "CREATE TABLE IF NOT EXISTS TranDau (
    MaTran INT AUTO_INCREMENT PRIMARY KEY,
    MaGiai INT NOT NULL,
    MaDoi1 INT NOT NULL,
    MaDoi2 INT NOT NULL,
    ThoiGian DATETIME NOT NULL,
    DiaDiem VARCHAR(150),
    DiemDoi1 INT NULL,
    DiemDoi2 INT NULL,
    TrangThai VARCHAR(30),

    CONSTRAINT fk_tran_doi1
    FOREIGN KEY (MaDoi1, MaGiai)
    REFERENCES DoiThamGia(MaDoi, MaGiai)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    CONSTRAINT fk_tran_doi2
    FOREIGN KEY (MaDoi2, MaGiai)
    REFERENCES DoiThamGia(MaDoi, MaGiai)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

// THUC HIEN TAO 7 BANG
$queries = [
    $sql1,
    $sql2,
    $sql3,
    $sql4,
    $sql5,
    $sql6,
    $sql7
];

$success = true;

foreach ($queries as $index => $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Tao bang thu " . ($index + 1) . " thanh cong!<br>";
    } else {
        echo "Loi tao bang thu " . ($index + 1)
             . ": " . $conn->error . "<br>";
        $success = false;
    }
}

if ($success) {
    echo "<br>TAT CA 7 BANG DA DUOC TAO THANH CONG!";
}

$conn->close();
?>