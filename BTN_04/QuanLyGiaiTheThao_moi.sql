
CREATE DATABASE IF NOT EXISTS QuanLyGiaiTheThao
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE QuanLyGiaiTheThao;

-- ============================================================
-- 1. BANG TaiKhoan
-- ============================================================

CREATE TABLE IF NOT EXISTS TaiKhoan (
    MaTK INT AUTO_INCREMENT PRIMARY KEY,
    TenDangNhap VARCHAR(50) NOT NULL UNIQUE,
    MatKhauHash VARCHAR(255) NOT NULL,
    VaiTro VARCHAR(20) NOT NULL,
    TrangThai TINYINT NOT NULL DEFAULT 1,
    CONSTRAINT CK_TaiKhoan_VaiTro
        CHECK (VaiTro IN ('QuanLy', 'SinhVien')),
    CONSTRAINT CK_TaiKhoan_TrangThai
        CHECK (TrangThai IN (0, 1))
) ENGINE=InnoDB;

-- ============================================================
-- 2. BANG SinhVien
-- ============================================================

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

-- ============================================================
-- 3. BANG MonTheThao
-- ============================================================

CREATE TABLE IF NOT EXISTS MonTheThao (
    MaMon INT AUTO_INCREMENT PRIMARY KEY,
    TenMon VARCHAR(100) NOT NULL,
    MoTa TEXT
) ENGINE=InnoDB;

-- ============================================================
-- 4. BANG GiaiDau
-- ============================================================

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
    CONSTRAINT CK_GiaiDau_Ngay
        CHECK (NgayKetThuc >= NgayBatDau)
) ENGINE=InnoDB;

-- ============================================================
-- 5. BANG DoiThamGia
-- ============================================================

CREATE TABLE IF NOT EXISTS DoiThamGia (
    MaDoi INT AUTO_INCREMENT PRIMARY KEY,
    MaGiai INT NOT NULL,
    TenDoi VARCHAR(100) NOT NULL,
    TenLop VARCHAR(50),
    NgayThanhLap DATE,
    CONSTRAINT FK_DoiThamGia_GiaiDau
        FOREIGN KEY (MaGiai) REFERENCES GiaiDau(MaGiai)
) ENGINE=InnoDB;

-- ============================================================
-- 6. BANG DangKyGiai
-- ============================================================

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
    CONSTRAINT UQ_SinhVien_Giai
        UNIQUE (MaSV, MaGiai)
) ENGINE=InnoDB;

-- ============================================================
-- 7. BANG TranDau
-- ============================================================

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
    CONSTRAINT CK_TranDau_HaiDoi
        CHECK (MaDoi1 <> MaDoi2),
    CONSTRAINT CK_TranDau_Diem1
        CHECK (DiemDoi1 IS NULL OR DiemDoi1 >= 0),
    CONSTRAINT CK_TranDau_Diem2
        CHECK (DiemDoi2 IS NULL OR DiemDoi2 >= 0)
) ENGINE=InnoDB;

-- ============================================================
-- 8. TRIGGER KIEM TRA HAI DOI CUNG THUOC GIAI DAU
-- ============================================================

DROP TRIGGER IF EXISTS KiemTraTranDau_Insert;
DROP TRIGGER IF EXISTS KiemTraTranDau_Update;

DELIMITER //

CREATE TRIGGER KiemTraTranDau_Insert
BEFORE INSERT ON TranDau
FOR EACH ROW
BEGIN
    DECLARE GiaiDoi1 INT;
    DECLARE GiaiDoi2 INT;

    SELECT MaGiai INTO GiaiDoi1
    FROM DoiThamGia
    WHERE MaDoi = NEW.MaDoi1;

    SELECT MaGiai INTO GiaiDoi2
    FROM DoiThamGia
    WHERE MaDoi = NEW.MaDoi2;

    IF GiaiDoi1 <> NEW.MaGiai OR GiaiDoi2 <> NEW.MaGiai THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Hai doi phai thuoc cung giai dau voi tran dau';
    END IF;
END//

CREATE TRIGGER KiemTraTranDau_Update
BEFORE UPDATE ON TranDau
FOR EACH ROW
BEGIN
    DECLARE GiaiDoi1 INT;
    DECLARE GiaiDoi2 INT;

    SELECT MaGiai INTO GiaiDoi1
    FROM DoiThamGia
    WHERE MaDoi = NEW.MaDoi1;

    SELECT MaGiai INTO GiaiDoi2
    FROM DoiThamGia
    WHERE MaDoi = NEW.MaDoi2;

    IF GiaiDoi1 <> NEW.MaGiai OR GiaiDoi2 <> NEW.MaGiai THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Hai doi phai thuoc cung giai dau voi tran dau';
    END IF;
END//

DELIMITER ;

-- ============================================================
-- 9. DU LIEU MAU
-- ============================================================

-- Tai khoan mau
INSERT IGNORE INTO TaiKhoan
(TenDangNhap, MatKhauHash, VaiTro, TrangThai)
VALUES
('admin', 'HASH_MAU_QUAN_LY', 'QuanLy', 1),
('sv01', 'HASH_MAU_SV01', 'SinhVien', 1),
('sv02', 'HASH_MAU_SV02', 'SinhVien', 1),
('sv03', 'HASH_MAU_SV03', 'SinhVien', 1),
('sv04', 'HASH_MAU_SV04', 'SinhVien', 1);

-- Sinh vien mau
INSERT IGNORE INTO SinhVien
(MaSV, MaTK, HoTen, Lop, Khoa, Email, SoDienThoai)
VALUES
('SV001', 2, 'Nguyen Van An', 'K64 CNTT A', 'Cong nghe thong tin',
 'an@example.com', '0988111222'),
('SV002', 3, 'Tran Van Binh', 'K64 CNTT A', 'Cong nghe thong tin',
 'binh@example.com', '0988222333'),
('SV003', 4, 'Le Thi Hoa', 'K64 CNTT B', 'Cong nghe thong tin',
 'hoa@example.com', '0988333444'),
('SV004', 5, 'Pham Van Nam', 'K64 CNTT B', 'Cong nghe thong tin',
 'nam@example.com', '0988444555');

-- Mon the thao mau
INSERT INTO MonTheThao (TenMon, MoTa)
SELECT 'Bong da', 'Mon thi dau bong da'
WHERE NOT EXISTS (SELECT 1 FROM MonTheThao WHERE TenMon = 'Bong da');

INSERT INTO MonTheThao (TenMon, MoTa)
SELECT 'Bong chuyen', 'Mon thi dau bong chuyen'
WHERE NOT EXISTS (SELECT 1 FROM MonTheThao WHERE TenMon = 'Bong chuyen');

INSERT INTO MonTheThao (TenMon, MoTa)
SELECT 'Cau long', 'Mon thi dau cau long'
WHERE NOT EXISTS (SELECT 1 FROM MonTheThao WHERE TenMon = 'Cau long');

INSERT INTO MonTheThao (TenMon, MoTa)
SELECT 'Chay 100m', 'Mon dien kinh chay 100 met'
WHERE NOT EXISTS (SELECT 1 FROM MonTheThao WHERE TenMon = 'Chay 100m');

-- Giai dau mau
INSERT INTO GiaiDau
(MaMon, TenGiai, NgayBatDau, NgayKetThuc, DiaDiem, TrangThai)
SELECT m.MaMon, 'Giai bong da sinh vien 2026',
       '2026-11-20', '2026-11-30', 'San van dong truong', 'Sap dien ra'
FROM MonTheThao m
WHERE m.TenMon = 'Bong da'
AND NOT EXISTS (
    SELECT 1 FROM GiaiDau
    WHERE TenGiai = 'Giai bong da sinh vien 2026'
);

INSERT INTO GiaiDau
(MaMon, TenGiai, NgayBatDau, NgayKetThuc, DiaDiem, TrangThai)
SELECT m.MaMon, 'Giai bong chuyen sinh vien 2026',
       '2026-12-01', '2026-12-10', 'Nha thi dau truong', 'Sap dien ra'
FROM MonTheThao m
WHERE m.TenMon = 'Bong chuyen'
AND NOT EXISTS (
    SELECT 1 FROM GiaiDau
    WHERE TenGiai = 'Giai bong chuyen sinh vien 2026'
);

INSERT INTO GiaiDau
(MaMon, TenGiai, NgayBatDau, NgayKetThuc, DiaDiem, TrangThai)
SELECT m.MaMon, 'Giai cau long sinh vien 2026',
       '2026-12-05', '2026-12-12', 'Nha thi dau truong', 'Sap dien ra'
FROM MonTheThao m
WHERE m.TenMon = 'Cau long'
AND NOT EXISTS (
    SELECT 1 FROM GiaiDau
    WHERE TenGiai = 'Giai cau long sinh vien 2026'
);

-- Doi tham gia mau
INSERT INTO DoiThamGia (MaGiai, TenDoi, TenLop, NgayThanhLap)
SELECT g.MaGiai, 'CNTT K64 A', 'K64 CNTT A', '2026-11-10'
FROM GiaiDau g
WHERE g.TenGiai = 'Giai bong da sinh vien 2026'
AND NOT EXISTS (
    SELECT 1 FROM DoiThamGia d
    WHERE d.MaGiai = g.MaGiai AND d.TenDoi = 'CNTT K64 A'
);

INSERT INTO DoiThamGia (MaGiai, TenDoi, TenLop, NgayThanhLap)
SELECT g.MaGiai, 'CNTT K64 B', 'K64 CNTT B', '2026-11-10'
FROM GiaiDau g
WHERE g.TenGiai = 'Giai bong da sinh vien 2026'
AND NOT EXISTS (
    SELECT 1 FROM DoiThamGia d
    WHERE d.MaGiai = g.MaGiai AND d.TenDoi = 'CNTT K64 B'
);

INSERT INTO DoiThamGia (MaGiai, TenDoi, TenLop, NgayThanhLap)
SELECT g.MaGiai, 'Kinh te K64', 'K64 Kinh te', '2026-11-11'
FROM GiaiDau g
WHERE g.TenGiai = 'Giai bong da sinh vien 2026'
AND NOT EXISTS (
    SELECT 1 FROM DoiThamGia d
    WHERE d.MaGiai = g.MaGiai AND d.TenDoi = 'Kinh te K64'
);

INSERT INTO DoiThamGia (MaGiai, TenDoi, TenLop, NgayThanhLap)
SELECT g.MaGiai, 'CNTT K64 A', 'K64 CNTT A', '2026-11-12'
FROM GiaiDau g
WHERE g.TenGiai = 'Giai bong chuyen sinh vien 2026'
AND NOT EXISTS (
    SELECT 1 FROM DoiThamGia d
    WHERE d.MaGiai = g.MaGiai AND d.TenDoi = 'CNTT K64 A'
);

INSERT INTO DoiThamGia (MaGiai, TenDoi, TenLop, NgayThanhLap)
SELECT g.MaGiai, 'Co khi K64', 'K64 Co khi', '2026-11-12'
FROM GiaiDau g
WHERE g.TenGiai = 'Giai bong chuyen sinh vien 2026'
AND NOT EXISTS (
    SELECT 1 FROM DoiThamGia d
    WHERE d.MaGiai = g.MaGiai AND d.TenDoi = 'Co khi K64'
);

INSERT INTO DoiThamGia (MaGiai, TenDoi, TenLop, NgayThanhLap)
SELECT g.MaGiai, 'CNTT K64 A', 'K64 CNTT A', '2026-11-13'
FROM GiaiDau g
WHERE g.TenGiai = 'Giai cau long sinh vien 2026'
AND NOT EXISTS (
    SELECT 1 FROM DoiThamGia d
    WHERE d.MaGiai = g.MaGiai AND d.TenDoi = 'CNTT K64 A'
);

INSERT INTO DoiThamGia (MaGiai, TenDoi, TenLop, NgayThanhLap)
SELECT g.MaGiai, 'Kinh te K64', 'K64 Kinh te', '2026-11-13'
FROM GiaiDau g
WHERE g.TenGiai = 'Giai cau long sinh vien 2026'
AND NOT EXISTS (
    SELECT 1 FROM DoiThamGia d
    WHERE d.MaGiai = g.MaGiai AND d.TenDoi = 'Kinh te K64'
);

-- Dang ky giai mau
INSERT IGNORE INTO DangKyGiai
(MaSV, MaGiai, MaDoi, NgayDangKy, TrangThai)
SELECT 'SV001', g.MaGiai, d.MaDoi, '2026-11-12', 'Da duyet'
FROM GiaiDau g
JOIN DoiThamGia d ON d.MaGiai = g.MaGiai AND d.TenDoi = 'CNTT K64 A'
WHERE g.TenGiai = 'Giai bong da sinh vien 2026';

INSERT IGNORE INTO DangKyGiai
(MaSV, MaGiai, MaDoi, NgayDangKy, TrangThai)
SELECT 'SV002', g.MaGiai, d.MaDoi, '2026-11-12', 'Da duyet'
FROM GiaiDau g
JOIN DoiThamGia d ON d.MaGiai = g.MaGiai AND d.TenDoi = 'CNTT K64 A'
WHERE g.TenGiai = 'Giai bong da sinh vien 2026';

INSERT IGNORE INTO DangKyGiai
(MaSV, MaGiai, MaDoi, NgayDangKy, TrangThai)
SELECT 'SV003', g.MaGiai, d.MaDoi, '2026-11-13', 'Da duyet'
FROM GiaiDau g
JOIN DoiThamGia d ON d.MaGiai = g.MaGiai AND d.TenDoi = 'CNTT K64 B'
WHERE g.TenGiai = 'Giai bong da sinh vien 2026';

INSERT IGNORE INTO DangKyGiai
(MaSV, MaGiai, MaDoi, NgayDangKy, TrangThai)
SELECT 'SV004', g.MaGiai, NULL, '2026-11-14', 'Cho duyet'
FROM GiaiDau g
WHERE g.TenGiai = 'Giai bong da sinh vien 2026';

INSERT IGNORE INTO DangKyGiai
(MaSV, MaGiai, MaDoi, NgayDangKy, TrangThai)
SELECT 'SV001', g.MaGiai, d.MaDoi, '2026-11-14', 'Da duyet'
FROM GiaiDau g
JOIN DoiThamGia d ON d.MaGiai = g.MaGiai AND d.TenDoi = 'CNTT K64 A'
WHERE g.TenGiai = 'Giai bong chuyen sinh vien 2026';

INSERT IGNORE INTO DangKyGiai
(MaSV, MaGiai, MaDoi, NgayDangKy, TrangThai)
SELECT 'SV003', g.MaGiai, d.MaDoi, '2026-11-14', 'Da duyet'
FROM GiaiDau g
JOIN DoiThamGia d ON d.MaGiai = g.MaGiai AND d.TenDoi = 'CNTT K64 A'
WHERE g.TenGiai = 'Giai cau long sinh vien 2026';

-- Tran dau mau
INSERT INTO TranDau
(MaGiai, MaDoi1, MaDoi2, ThoiGian, DiaDiem,
 DiemDoi1, DiemDoi2, TrangThai)
SELECT g.MaGiai, d1.MaDoi, d2.MaDoi,
       '2026-11-20 08:00:00', 'San van dong truong',
       NULL, NULL, 'Chua dien ra'
FROM GiaiDau g
JOIN DoiThamGia d1 ON d1.MaGiai = g.MaGiai AND d1.TenDoi = 'CNTT K64 A'
JOIN DoiThamGia d2 ON d2.MaGiai = g.MaGiai AND d2.TenDoi = 'CNTT K64 B'
WHERE g.TenGiai = 'Giai bong da sinh vien 2026'
AND NOT EXISTS (
    SELECT 1 FROM TranDau t
    WHERE t.MaGiai = g.MaGiai AND t.MaDoi1 = d1.MaDoi AND t.MaDoi2 = d2.MaDoi
);

INSERT INTO TranDau
(MaGiai, MaDoi1, MaDoi2, ThoiGian, DiaDiem,
 DiemDoi1, DiemDoi2, TrangThai)
SELECT g.MaGiai, d1.MaDoi, d2.MaDoi,
       '2026-11-22 08:00:00', 'San van dong truong',
       NULL, NULL, 'Chua dien ra'
FROM GiaiDau g
JOIN DoiThamGia d1 ON d1.MaGiai = g.MaGiai AND d1.TenDoi = 'CNTT K64 A'
JOIN DoiThamGia d2 ON d2.MaGiai = g.MaGiai AND d2.TenDoi = 'Kinh te K64'
WHERE g.TenGiai = 'Giai bong da sinh vien 2026'
AND NOT EXISTS (
    SELECT 1 FROM TranDau t
    WHERE t.MaGiai = g.MaGiai AND t.MaDoi1 = d1.MaDoi AND t.MaDoi2 = d2.MaDoi
);

INSERT INTO TranDau
(MaGiai, MaDoi1, MaDoi2, ThoiGian, DiaDiem,
 DiemDoi1, DiemDoi2, TrangThai)
SELECT g.MaGiai, d1.MaDoi, d2.MaDoi,
       '2026-12-02 08:00:00', 'Nha thi dau truong',
       NULL, NULL, 'Chua dien ra'
FROM GiaiDau g
JOIN DoiThamGia d1 ON d1.MaGiai = g.MaGiai AND d1.TenDoi = 'CNTT K64 A'
JOIN DoiThamGia d2 ON d2.MaGiai = g.MaGiai AND d2.TenDoi = 'Co khi K64'
WHERE g.TenGiai = 'Giai bong chuyen sinh vien 2026'
AND NOT EXISTS (
    SELECT 1 FROM TranDau t
    WHERE t.MaGiai = g.MaGiai AND t.MaDoi1 = d1.MaDoi AND t.MaDoi2 = d2.MaDoi
);

-- ============================================================
-- 10. CAU LENH KIEM TRA SO LUONG BAN GHI
-- ============================================================

SELECT 'TaiKhoan' AS TenBang, COUNT(*) AS SoLuong FROM TaiKhoan
UNION ALL
SELECT 'SinhVien', COUNT(*) FROM SinhVien
UNION ALL
SELECT 'MonTheThao', COUNT(*) FROM MonTheThao
UNION ALL
SELECT 'GiaiDau', COUNT(*) FROM GiaiDau
UNION ALL
SELECT 'DoiThamGia', COUNT(*) FROM DoiThamGia
UNION ALL
SELECT 'DangKyGiai', COUNT(*) FROM DangKyGiai
UNION ALL
SELECT 'TranDau', COUNT(*) FROM TranDau;
