-- SPORTSHUB - CSDL QuanLyGiaiTheThao
-- Tao cau truc 7 bang theo ban thiet ke.

CREATE DATABASE IF NOT EXISTS QuanLyGiaiTheThao
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE QuanLyGiaiTheThao;

CREATE TABLE IF NOT EXISTS TaiKhoan (
    MaTK INT AUTO_INCREMENT PRIMARY KEY,
    TenDangNhap VARCHAR(50) NOT NULL UNIQUE,
    MatKhauHash VARCHAR(255) NOT NULL,
    VaiTro VARCHAR(20) NOT NULL,
    TrangThai TINYINT NOT NULL DEFAULT 1,
    CONSTRAINT CK_TaiKhoan_VaiTro CHECK (VaiTro IN ('QuanLy', 'SinhVien')),
    CONSTRAINT CK_TaiKhoan_TrangThai CHECK (TrangThai IN (0, 1))
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS SinhVien (
    MaSV VARCHAR(20) PRIMARY KEY,
    MaTK INT NOT NULL UNIQUE,
    HoTen VARCHAR(100) NOT NULL,
    Lop VARCHAR(50) NOT NULL,
    Khoa VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE,
    SoDienThoai VARCHAR(15),
    CONSTRAINT FK_SinhVien_TaiKhoan
        FOREIGN KEY (MaTK) REFERENCES TaiKhoan(MaTK)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS MonTheThao (
    MaMon INT AUTO_INCREMENT PRIMARY KEY,
    TenMon VARCHAR(100) NOT NULL,
    MoTa TEXT,
    TrangThai TINYINT NOT NULL DEFAULT 1,
    CONSTRAINT CK_MonTheThao_TrangThai CHECK (TrangThai IN (0, 1))
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS GiaiDau (
    MaGiai INT AUTO_INCREMENT PRIMARY KEY,
    MaMon INT NOT NULL,
    TenGiai VARCHAR(150) NOT NULL,
    NgayBatDau DATE NOT NULL,
    NgayKetThuc DATE NOT NULL,
    DiaDiem VARCHAR(150),
    TrangThai VARCHAR(30),
    CONSTRAINT FK_GiaiDau_MonTheThao
        FOREIGN KEY (MaMon) REFERENCES MonTheThao(MaMon),
    CONSTRAINT CK_GiaiDau_Ngay CHECK (NgayKetThuc >= NgayBatDau)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS DoiThamGia (
    MaDoi INT AUTO_INCREMENT PRIMARY KEY,
    MaGiai INT NOT NULL,
    TenDoi VARCHAR(100) NOT NULL,
    TenLop VARCHAR(50),
    NgayThanhLap DATE,
    CONSTRAINT FK_DoiThamGia_GiaiDau
        FOREIGN KEY (MaGiai) REFERENCES GiaiDau(MaGiai)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS DangKyGiai (
    MaDangKy INT AUTO_INCREMENT PRIMARY KEY,
    MaSV VARCHAR(20) NOT NULL,
    MaGiai INT NOT NULL,
    MaDoi INT NULL,
    NgayDangKy DATE NOT NULL,
    TrangThai VARCHAR(30),
    CONSTRAINT FK_DangKyGiai_SinhVien
        FOREIGN KEY (MaSV) REFERENCES SinhVien(MaSV),
    CONSTRAINT FK_DangKyGiai_GiaiDau
        FOREIGN KEY (MaGiai) REFERENCES GiaiDau(MaGiai),
    CONSTRAINT FK_DangKyGiai_DoiThamGia
        FOREIGN KEY (MaDoi) REFERENCES DoiThamGia(MaDoi),
    CONSTRAINT UQ_DangKyGiai_SinhVien_Giai UNIQUE (MaSV, MaGiai)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS TranDau (
    MaTran INT AUTO_INCREMENT PRIMARY KEY,
    MaGiai INT NOT NULL,
    MaDoi1 INT NOT NULL,
    MaDoi2 INT NOT NULL,
    ThoiGian DATETIME NOT NULL,
    DiaDiem VARCHAR(150),
    DiemDoi1 INT NULL,
    DiemDoi2 INT NULL,
    TrangThai VARCHAR(30),
    CONSTRAINT FK_TranDau_GiaiDau
        FOREIGN KEY (MaGiai) REFERENCES GiaiDau(MaGiai),
    CONSTRAINT FK_TranDau_Doi1
        FOREIGN KEY (MaDoi1) REFERENCES DoiThamGia(MaDoi),
    CONSTRAINT FK_TranDau_Doi2
        FOREIGN KEY (MaDoi2) REFERENCES DoiThamGia(MaDoi),
    CONSTRAINT CK_TranDau_HaiDoi CHECK (MaDoi1 <> MaDoi2),
    CONSTRAINT CK_TranDau_Diem1 CHECK (DiemDoi1 IS NULL OR DiemDoi1 >= 0),
    CONSTRAINT CK_TranDau_Diem2 CHECK (DiemDoi2 IS NULL OR DiemDoi2 >= 0)
) ENGINE=InnoDB;

DROP TRIGGER IF EXISTS KiemTraTranDau_Insert;