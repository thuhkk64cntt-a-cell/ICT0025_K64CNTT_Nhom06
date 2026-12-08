
<?php
require_once __DIR__ . "/../includes/ket_noi.php";

$maGiai = 0;
$giai = null;
$danhSachDoi = [];
$gioiHanThanhVien = 12;
$coDoiConCho = false;
$thongBao = "";
$loi = "";

if (isset($_GET["ma_giai"])) {
    $maGiai = (int)$_GET["ma_giai"];
} elseif (isset($_POST["ma_giai"])) {
    $maGiai = (int)$_POST["ma_giai"];
}

// Lấy thông tin giải đấu
if ($maGiai > 0) {
    $sql = "SELECT g.MaGiai, g.TenGiai, g.NgayBatDau,
                   g.NgayKetThuc, g.DiaDiem, g.TrangThai,
                   m.TenMon, m.MoTa AS MoTaMon
            FROM GiaiDau g
            INNER JOIN MonTheThao m ON g.MaMon = m.MaMon
            WHERE g.MaGiai = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $maGiai);
    $stmt->execute();
    $giai = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Xử lý đăng ký
if ($_SERVER["REQUEST_METHOD"] === "POST" && $giai) {

    $maSV = trim($_POST["ma_sv"] ?? "");
    $hoTen = trim($_POST["ho_ten"] ?? "");
    $lop = trim($_POST["lop"] ?? "");
    $khoa = trim($_POST["khoa"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $soDienThoai = trim($_POST["so_dien_thoai"] ?? "");
    $maDoi = trim($_POST["ma_doi"] ?? "");
    $tenDoiMoi = trim($_POST["ten_doi_moi"] ?? "");

    if (
        $maSV === "" ||
        $hoTen === "" ||
        $lop === "" ||
        $khoa === "" ||
        $maDoi === ""
    ) {
        $loi = "Vui lòng nhập đầy đủ thông tin và chọn hoặc tạo đội tham gia.";
    } elseif ($maDoi === "tao_moi" && $tenDoiMoi === "") {
        $loi = "Cậu hãy nhập tên đội mới.";
    } elseif ($maDoi === "tao_moi" && mb_strlen($tenDoiMoi, "UTF-8") > 100) {
        $loi = "Tên đội không được vượt quá 100 ký tự.";
    } elseif (strlen($maSV) > 20) {
        $loi = "Mã sinh viên không được vượt quá 20 ký tự.";
    } elseif (
        strlen($hoTen) > 100 ||
        strlen($lop) > 50 ||
        strlen($khoa) > 100
    ) {
        $loi = "Thông tin sinh viên vượt quá độ dài cho phép.";
    } elseif ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $loi = "Địa chỉ email không hợp lệ.";
    } elseif (strlen($email) > 100 || strlen($soDienThoai) > 15) {
        $loi = "Email hoặc số điện thoại quá dài.";
    } elseif ($maDoi !== "tao_moi" && !ctype_digit($maDoi)) {
        $loi = "Đội tham gia không hợp lệ.";
    } elseif ($giai["TrangThai"] !== "Sap dien ra") {
        $loi = "Giải đấu hiện không nhận đăng ký.";
    } else {

        try {
            $conn->begin_transaction();

            if ($maDoi === "tao_moi") {
                $stmtKhoaGiai = $conn->prepare(
                    "SELECT MaGiai, TrangThai
                     FROM GiaiDau
                     WHERE MaGiai = ?
                     FOR UPDATE"
                );
                $stmtKhoaGiai->bind_param("i", $maGiai);
                $stmtKhoaGiai->execute();
                $giaiHopLe = $stmtKhoaGiai->get_result()->fetch_assoc();
                $stmtKhoaGiai->close();

                if (!$giaiHopLe) {
                    throw new Exception("Không tìm thấy giải đấu này.");
                }

                if ($giaiHopLe["TrangThai"] !== "Sap dien ra") {
                    throw new Exception("Giải đấu hiện không nhận đăng ký.");
                }

                $stmtTenDoi = $conn->prepare(
                    "SELECT MaDoi FROM DoiThamGia WHERE MaGiai = ? AND TenDoi = ?"
                );
                $stmtTenDoi->bind_param("is", $maGiai, $tenDoiMoi);
                $stmtTenDoi->execute();
                $doiTrungTen = $stmtTenDoi->get_result()->fetch_assoc();
                $stmtTenDoi->close();

                if ($doiTrungTen) {
                    throw new Exception(
                        "Tên đội đã tồn tại. Cậu hãy chọn đội đó trong danh sách."
                    );
                }

                $stmtTaoDoi = $conn->prepare(
                    "INSERT INTO DoiThamGia (MaGiai, TenDoi) VALUES (?, ?)"
                );
                $stmtTaoDoi->bind_param("is", $maGiai, $tenDoiMoi);
                $stmtTaoDoi->execute();
                $maDoi = (int)$conn->insert_id;
                $stmtTaoDoi->close();

            } else {
                $maDoi = (int)$maDoi;

                // Kiểm tra đội có thuộc đúng giải đấu không
                $sqlKiemTraDoi = "SELECT MaDoi
                                  FROM DoiThamGia
                                  WHERE MaDoi = ? AND MaGiai = ?
                                  FOR UPDATE";

                $stmtDoi = $conn->prepare($sqlKiemTraDoi);
                $stmtDoi->bind_param("ii", $maDoi, $maGiai);
                $stmtDoi->execute();

                $doiHopLe = $stmtDoi->get_result()->fetch_assoc();
                $stmtDoi->close();

                if (!$doiHopLe) {
                    throw new Exception("Đội được chọn không thuộc giải đấu này.");
                }
            }

            $sqlDemThanhVien = "SELECT COUNT(*) AS SoThanhVien
                                FROM DangKyGiai
                                WHERE MaDoi = ?
                                  AND (TrangThai IS NULL OR TrangThai <> 'Tu choi')";

            $stmtDem = $conn->prepare($sqlDemThanhVien);
            $stmtDem->bind_param("i", $maDoi);
            $stmtDem->execute();
            $soThanhVien = (int)$stmtDem->get_result()->fetch_assoc()["SoThanhVien"];
            $stmtDem->close();

            if ($soThanhVien >= $gioiHanThanhVien) {
                throw new Exception(
                    "Đội đã đủ 12 sinh viên. Cậu hãy chọn đội khác hoặc tạo đội mới."
                );
            }

            // Kiểm tra sinh viên đã có hồ sơ chưa
            $sqlSV = "SELECT MaSV, MaTK, HoTen, Lop, Khoa
                      FROM SinhVien
                      WHERE MaSV = ?";

            $stmtSV = $conn->prepare($sqlSV);
            $stmtSV->bind_param("s", $maSV);
            $stmtSV->execute();

            $sinhVien = $stmtSV->get_result()->fetch_assoc();
            $stmtSV->close();

            if ($sinhVien) {

                // Kiểm tra thông tin hồ sơ cũ
                if (
                    mb_strtolower(trim($sinhVien["HoTen"])) !== mb_strtolower($hoTen) ||
                    mb_strtolower(trim($sinhVien["Lop"])) !== mb_strtolower($lop) ||
                    mb_strtolower(trim($sinhVien["Khoa"])) !== mb_strtolower($khoa)
                ) {
                    throw new Exception(
                        "Mã sinh viên đã tồn tại nhưng thông tin họ tên, lớp hoặc khoa không khớp. Cậu hãy kiểm tra lại."
                    );
                }

            } else {

                // Tạo tài khoản nội bộ cho sinh viên
                $tenDangNhap = "SV_" . substr(
                    hash("sha256", strtoupper($maSV)),
                    0,
                    20
                );

                $matKhauNgauNhien = bin2hex(random_bytes(16));
                $matKhauHash = password_hash(
                    $matKhauNgauNhien,
                    PASSWORD_DEFAULT
                );

                $vaiTro = "SinhVien";
                $trangThaiTaiKhoan = 1;

                $sqlTK = "INSERT INTO TaiKhoan
                          (TenDangNhap, MatKhauHash, VaiTro, TrangThai)
                          VALUES (?, ?, ?, ?)";

                $stmtTK = $conn->prepare($sqlTK);
                $stmtTK->bind_param(
                    "sssi",
                    $tenDangNhap,
                    $matKhauHash,
                    $vaiTro,
                    $trangThaiTaiKhoan
                );
                $stmtTK->execute();

                $maTK = $conn->insert_id;
                $stmtTK->close();

                // Tạo hồ sơ sinh viên
                $sqlThemSV = "INSERT INTO SinhVien
                              (MaSV, MaTK, HoTen, Lop, Khoa, Email, SoDienThoai)
                              VALUES (?, ?, ?, ?, ?, ?, ?)";

                $emailDB = ($email === "") ? null : $email;
                $dienThoaiDB = ($soDienThoai === "") ? null : $soDienThoai;

                $stmtThemSV = $conn->prepare($sqlThemSV);
                $stmtThemSV->bind_param(
                    "sisssss",
                    $maSV,
                    $maTK,
                    $hoTen,
                    $lop,
                    $khoa,
                    $emailDB,
                    $dienThoaiDB
                );
                $stmtThemSV->execute();
                $stmtThemSV->close();
            }

            // Lưu đăng ký kèm đội sinh viên đã chọn
            $sqlDK = "INSERT INTO DangKyGiai
                      (MaSV, MaGiai, MaDoi, NgayDangKy, TrangThai)
                      VALUES (?, ?, ?, CURDATE(), 'Cho duyet')";

            $stmtDK = $conn->prepare($sqlDK);
            $stmtDK->bind_param("sii", $maSV, $maGiai, $maDoi);
            $stmtDK->execute();

            $maDangKy = $conn->insert_id;
            $stmtDK->close();

            $conn->commit();

            $thongBao = "Đăng ký thành công! Mã đăng ký của cậu là: " . $maDangKy;

        } catch (mysqli_sql_exception $e) {

            $conn->rollback();

            if ($e->getCode() == 1062) {
                $loi = "Sinh viên này đã đăng ký giải đấu rồi.";
            } else {
                $loi = "Có lỗi khi lưu dữ liệu. Cậu hãy kiểm tra lại thông tin.";
            }

        } catch (Exception $e) {

            $conn->rollback();
            $loi = $e->getMessage();
        }
    }
}

// Lấy các đội cùng số thành viên hiện tại để hiển thị lựa chọn
if ($giai) {
    $sqlDoi = "SELECT dt.MaDoi, dt.TenDoi, dt.TenLop,
                      (
                          SELECT COUNT(*)
                          FROM DangKyGiai dk
                          WHERE dk.MaDoi = dt.MaDoi
                            AND (dk.TrangThai IS NULL OR dk.TrangThai <> 'Tu choi')
                      ) AS SoThanhVien
               FROM DoiThamGia dt
               WHERE dt.MaGiai = ?
               ORDER BY dt.TenDoi";

    $stmtDoi = $conn->prepare($sqlDoi);
    $stmtDoi->bind_param("i", $maGiai);
    $stmtDoi->execute();

    $resultDoi = $stmtDoi->get_result();

    while ($row = $resultDoi->fetch_assoc()) {
        $row["SoThanhVien"] = (int)$row["SoThanhVien"];
        $danhSachDoi[] = $row;

        if ($row["SoThanhVien"] < $gioiHanThanhVien) {
            $coDoiConCho = true;
        }
    }

    $stmtDoi->close();
}

$maDoiDuocChon = $_POST["ma_doi"] ?? (
    count($danhSachDoi) === 0 ? "tao_moi" : ""
);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký giải đấu | SportsHub</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fc;
            color: #263247;
            padding: 35px 15px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #2864d2;
            margin-bottom: 10px;
        }

        .header p {
            color: #68758a;
            line-height: 1.6;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            margin-bottom: 20px;
        }

        .card h2 {
            margin-bottom: 18px;
        }

        .info {
            line-height: 1.9;
            color: #59677d;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dce8;
            border-radius: 8px;
            font-size: 15px;
            background: white;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2864d2;
        }

        .required {
            color: #e74c3c;
        }

        .note {
            font-size: 13px;
            color: #68758a;
            margin-top: 6px;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #2864d2;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4fae;
        }

        .success {
            background: #e3f5e9;
            color: #176b35;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .error {
            background: #fff0f0;
            color: #c0392b;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .back {
            display: inline-block;
            color: #2864d2;
            text-decoration: none;
            margin-top: 15px;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Đăng ký tham gia giải đấu</h1>
        <p>Chọn đội có sẵn hoặc tạo đội mới, điền thông tin và gửi yêu cầu để Admin phê duyệt.</p>
    </div>

    <?php if (!$giai): ?>

        <div class="card">
            <div class="error">Không tìm thấy giải đấu này.</div>
            <a class="back" href="index.php">← Quay lại danh sách giải đấu</a>
        </div>

    <?php else: ?>

        <div class="card">
            <h2>Thông tin giải đấu</h2>

            <div class="info">
                <p><strong>Tên giải:</strong> <?= e($giai["TenGiai"]) ?></p>
                <p><strong>Môn thể thao:</strong> <?= e($giai["TenMon"]) ?></p>
                <p><strong>Ngày bắt đầu:</strong> <?= e($giai["NgayBatDau"]) ?></p>
                <p><strong>Ngày kết thúc:</strong> <?= e($giai["NgayKetThuc"]) ?></p>
                <p><strong>Địa điểm:</strong> <?= e($giai["DiaDiem"] ?: "Chưa cập nhật") ?></p>
            </div>
        </div>

        <div class="card">

            <h2>Thông tin đăng ký</h2>

            <?php if ($thongBao !== ""): ?>

                <div class="success">
                    <?= e($thongBao) ?>
                    <br>
                    Cậu hãy lưu lại mã đăng ký để tra cứu kết quả duyệt.
                    <br>
                    <a href="tra_cuu_dang_ky.php">Tra cứu tình trạng đăng ký</a>
                </div>

            <?php else: ?>

                <p class="note">
                    Cậu tự điền và gửi đăng ký, không cần Admin tạo hồ sơ hoặc đội trước.
                    Nếu chưa có hồ sơ, hệ thống sẽ tự tạo; yêu cầu sẽ chờ Admin phê duyệt.
                </p>

                <?php if ($loi !== ""): ?>
                    <div class="error"><?= e($loi) ?></div>
                <?php endif; ?>

                <?php if ($giai["TrangThai"] !== "Sap dien ra"): ?>

                    <div class="error">
                        Giải đấu hiện không nhận đăng ký.
                    </div>

                <?php else: ?>

                    <form method="POST">

                        <input type="hidden" name="ma_giai"
                               value="<?= e($maGiai) ?>">

                        <?php if (count($danhSachDoi) === 0): ?>
                            <p class="note">
                                Giải chưa có đội. Cậu có thể tạo đội mới để đăng ký đầu tiên.
                            </p>
                        <?php elseif (!$coDoiConCho): ?>
                            <p class="note">
                                Các đội hiện có đã đủ 12 sinh viên. Cậu có thể tạo đội mới.
                            </p>
                        <?php endif; ?>

                        <div class="form-group">
                            <label>Chọn đội hoặc tạo đội mới <span class="required">*</span></label>

                            <select name="ma_doi" required>
                                <option value="" <?= $maDoiDuocChon === "" ? "selected" : "" ?>>
                                    -- Chọn đội --
                                </option>

                                <?php foreach ($danhSachDoi as $doi): ?>
                                    <option
                                        value="<?= e($doi["MaDoi"]) ?>"
                                        <?= (string)$maDoiDuocChon === (string)$doi["MaDoi"] ? "selected" : "" ?>
                                        <?= $doi["SoThanhVien"] >= $gioiHanThanhVien ? "disabled" : "" ?>>
                                        <?= e($doi["TenDoi"]) ?>
                                        <?= $doi["TenLop"] ? " - " . e($doi["TenLop"]) : "" ?>
                                        (<?= e($doi["SoThanhVien"]) ?>/<?= e($gioiHanThanhVien) ?> sinh viên)
                                    </option>
                                <?php endforeach; ?>

                                <option value="tao_moi"
                                    <?= $maDoiDuocChon === "tao_moi" ? "selected" : "" ?>>
                                    + Tạo đội mới
                                </option>

                            </select>

                            <p class="note">
                                Đội đã đủ 12 người sẽ không chọn được. Mỗi đội tối đa 12 sinh viên.
                            </p>
                        </div>

                        <div class="form-group">
                            <label for="ten_doi_moi">Tên đội mới</label>
                            <input type="text" id="ten_doi_moi" name="ten_doi_moi"
                                   maxlength="100"
                                   value="<?= e($_POST["ten_doi_moi"] ?? "") ?>"
                                   placeholder="Chỉ nhập nếu cậu chọn tạo đội mới">
                            <p class="note">
                                Tên đội mới phải chưa được sử dụng trong giải này.
                            </p>
                        </div>

                        <div class="form-group">
                            <label>Mã sinh viên <span class="required">*</span></label>
                            <input type="text" name="ma_sv"
                                   maxlength="20" required
                                   value="<?= e($_POST["ma_sv"] ?? "") ?>"
                                   placeholder="Nhập mã sinh viên">
                        </div>

                        <div class="form-group">
                            <label>Họ và tên <span class="required">*</span></label>
                            <input type="text" name="ho_ten"
                                   maxlength="100" required
                                   value="<?= e($_POST["ho_ten"] ?? "") ?>"
                                   placeholder="Nhập họ và tên">
                        </div>

                        <div class="form-group">
                            <label>Lớp <span class="required">*</span></label>
                            <input type="text" name="lop"
                                   maxlength="50" required
                                   value="<?= e($_POST["lop"] ?? "") ?>"
                                   placeholder="Nhập lớp">
                        </div>

                        <div class="form-group">
                            <label>Khoa <span class="required">*</span></label>
                            <input type="text" name="khoa"
                                   maxlength="100" required
                                   value="<?= e($_POST["khoa"] ?? "") ?>"
                                   placeholder="Nhập khoa">
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email"
                                   maxlength="100"
                                   value="<?= e($_POST["email"] ?? "") ?>"
                                   placeholder="Nhập email">
                        </div>

                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="text" name="so_dien_thoai"
                                   maxlength="15"
                                   value="<?= e($_POST["so_dien_thoai"] ?? "") ?>"
                                   placeholder="Nhập số điện thoại">
                        </div>

                        <p class="note">
                            * Các trường có dấu sao là bắt buộc.
                        </p>

                        <br>

                        <button type="submit">
                            Gửi yêu cầu đăng ký
                        </button>

                    </form>

                <?php endif; ?>

            <?php endif; ?>

            <a class="back" href="index.php">
                ← Quay lại danh sách giải đấu
            </a>

        </div>

    <?php endif; ?>

</div>

</body>
</html>

