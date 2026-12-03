-- Chay mot lan tren CSDL da ton tai de ho tro soft delete mon the thao.
ALTER TABLE MonTheThao
    ADD COLUMN TrangThai TINYINT NOT NULL DEFAULT 1,
    ADD CONSTRAINT CK_MonTheThao_TrangThai CHECK (TrangThai IN (0, 1));
