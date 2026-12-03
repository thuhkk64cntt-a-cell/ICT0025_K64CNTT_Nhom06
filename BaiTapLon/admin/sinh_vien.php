
<?php
// Kiểm tra quyền Admin
require_once __DIR__ . "/../includes/kiemtra_admin.php";

// Kết nối cơ sở dữ liệu
require_once __DIR__ . "/../includes/ket_noi.php";

// Hàm hiển thị dữ liệu an toàn
function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$thongBao = "";
$loi = "";

// Tạo mã bảo vệ biểu mẫu
if (empty($_SESSION["csrf_sinhvien"])) {
    $_SESSION["csrf_sinhvien"] = bin2hex(random_bytes(32));
}

// =====================================
// XỬ LÝ THÊM, SỬA, XÓA SINH VIÊN
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";
    $hanhDong = $_POST["hanh_dong"] ?? "";

    if (!hash_equals($_SESSION["csrf_sinhvien"], $token)) {

        $loi = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";

    } elseif ($hanhDong === "them") {

        $maSV = trim($_POST["ma_sv"] ?? "");
        $maTKNhap = trim((string)($_POST["ma_tk"] ?? ""));
        $maTK = filter_var(
            $maTKNhap,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );
        $hoTen = trim($_POST["ho_ten"] ?? "");
        $lop = trim($_POST["lop"] ?? "");
        $khoa = trim($_POST["khoa"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $soDienThoai = trim($_POST["so_dien_thoai"] ?? "");

        // Kiểm tra dữ liệu
        if ($maSV === "" || $hoTen === "" || $lop === "" || $khoa === "") {

            $loi = "Vui lòng nhập đầy đủ các thông tin bắt buộc.";

        } elseif ($maTK === false) {

            $loi = "Mã tài khoản phải là số nguyên dương.";

        } elseif (strlen($maSV) > 20) {

            $loi = "Mã sinh viên không được vượt quá 20 ký tự.";

        } elseif (strlen($hoTen) > 100 || strlen($lop) > 50 ||
                  strlen($khoa) > 100) {

            $loi = "Một trong các thông tin nhập vào vượt quá độ dài cho phép.";

        } elseif ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $loi = "Địa chỉ email không hợp lệ.";

        } elseif (strlen($email) > 100 || strlen($soDienThoai) > 15) {

            $loi = "Email hoặc số điện thoại vượt quá độ dài cho phép.";

        } else {

            // Kiểm tra tài khoản có đúng vai trò SinhVien,
            // đang hoạt động và chưa có hồ sơ sinh viên
            $stmtCheck = $conn->prepare(
                "SELECT MaTK
                 FROM TaiKhoan t
                 WHERE MaTK = ?
                   AND VaiTro = 'SinhVien'
                   AND TrangThai = 1
                   AND NOT EXISTS (
                       SELECT 1 FROM SinhVien sv
                       WHERE sv.MaTK = t.MaTK
                   )"
            );

            $stmtCheck->bind_param("i", $maTK);
            $stmtCheck->execute();

            $taiKhoanHopLe = $stmtCheck->get_result()->fetch_assoc();
            $stmtCheck->close();

            if (!$taiKhoanHopLe) {

                $loi = "Tài khoản không hợp lệ, đã bị khóa hoặc đã có hồ sơ sinh viên.";

            } else {

                $email = ($email === "") ? null : $email;
                $soDienThoai = ($soDienThoai === "") ? null : $soDienThoai;

                try {

                    $sql = "INSERT INTO SinhVien
                            (MaSV, MaTK, HoTen, Lop, Khoa, Email, SoDienThoai)
                            VALUES (?, ?, ?, ?, ?, ?, ?)";

                    $stmt = $conn->prepare($sql);

                    $stmt->bind_param(
                        "sisssss",
                        $maSV,
                        $maTK,
                        $hoTen,
                        $lop,
                        $khoa,
                        $email,
                        $soDienThoai
                    );

                    $stmt->execute();
                    $stmt->close();

                    header("Location: sinh_vien.php?thongbao=them");
                    exit;

                } catch (mysqli_sql_exception $ex) {

                    $loi = "Không thể thêm sinh viên. Mã sinh viên hoặc email có thể đã tồn tại.";
                }
            }
        }

    } elseif ($hanhDong === "sua") {

        $maSV = trim($_POST["ma_sv"] ?? "");
        $hoTen = trim($_POST["ho_ten"] ?? "");
        $lop = trim($_POST["lop"] ?? "");
        $khoa = trim($_POST["khoa"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $soDienThoai = trim($_POST["so_dien_thoai"] ?? "");

        if ($maSV === "" || $hoTen === "" || $lop === "" || $khoa === "") {

            $loi = "Vui lòng nhập đầy đủ các thông tin bắt buộc.";

        } elseif (strlen($hoTen) > 100 || strlen($lop) > 50 ||
                  strlen($khoa) > 100) {

            $loi = "Một trong các thông tin nhập vào vượt quá độ dài cho phép.";

        } elseif ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $loi = "Địa chỉ email không hợp lệ.";

        } elseif (strlen($email) > 100 || strlen($soDienThoai) > 15) {

            $loi = "Email hoặc số điện thoại vượt quá độ dài cho phép.";

        } else {

            $email = ($email === "") ? null : $email;
            $soDienThoai = ($soDienThoai === "") ? null : $soDienThoai;

            try {

                $sql = "UPDATE SinhVien
                        SET HoTen = ?,
                            Lop = ?,
                            Khoa = ?,
                            Email = ?,
                            SoDienThoai = ?
                        WHERE MaSV = ?";

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "ssssss",
                    $hoTen,
                    $lop,
                    $khoa,
                    $email,
                    $soDienThoai,
                    $maSV
                );

                $stmt->execute();
                $stmt->close();

                header("Location: sinh_vien.php?thongbao=sua");
                exit;

            } catch (mysqli_sql_exception $ex) {

                $loi = "Không thể cập nhật. Email có thể đã được sử dụng bởi sinh viên khác.";
            }
        }

    } elseif ($hanhDong === "xoa") {

        $maSV = trim($_POST["ma_sv"] ?? "");

        if ($maSV === "") {

            $loi = "Mã sinh viên không hợp lệ.";

        } else {

            // Kiểm tra sinh viên đã đăng ký giải hay chưa
            $stmtCheck = $conn->prepare(
                "SELECT COUNT(*) AS tong
                 FROM DangKyGiai
                 WHERE MaSV = ?"
            );

            $stmtCheck->bind_param("s", $maSV);
            $stmtCheck->execute();

            $soDangKy = (int)$stmtCheck->get_result()
                                       ->fetch_assoc()["tong"];

            $stmtCheck->close();

            if ($soDangKy > 0) {

                $loi = "Không thể xóa sinh viên vì đã có dữ liệu đăng ký giải. Cần giữ lại hồ sơ để bảo toàn dữ liệu.";

            } else {

                try {

                    $stmt = $conn->prepare(
                        "DELETE FROM SinhVien WHERE MaSV = ?"
                    );

                    $stmt->bind_param("s", $maSV);
                    $stmt->execute();

                    if ($stmt->affected_rows > 0) {
                        $stmt->close();

                        header("Location: sinh_vien.php?thongbao=xoa");
                        exit;
                    }

                    $stmt->close();
                    $loi = "Không tìm thấy sinh viên cần xóa.";

                } catch (mysqli_sql_exception $ex) {

                    $loi = "Không thể xóa hồ sơ sinh viên do dữ liệu liên quan.";
                }
            }
        }

    } else {

        $loi = "Thao tác không hợp lệ.";
    }
}

// =====================================
// THÔNG BÁO
// =====================================

if (isset($_GET["thongbao"])) {

    if ($_GET["thongbao"] === "them") {
        $thongBao = "Thêm hồ sơ sinh viên thành công!";

    } elseif ($_GET["thongbao"] === "sua") {
        $thongBao = "Cập nhật hồ sơ sinh viên thành công!";

    } elseif ($_GET["thongbao"] === "xoa") {
        $thongBao = "Xóa hồ sơ sinh viên thành công!";
    }
}

// =====================================
// LẤY THÔNG TIN SINH VIÊN ĐỂ SỬA
// =====================================

$duLieuSua = null;

if (isset($_GET["sua"])) {

    $maSua = trim($_GET["sua"]);

    $stmtSua = $conn->prepare(
        "SELECT *
         FROM SinhVien
         WHERE MaSV = ?"
    );

    $stmtSua->bind_param("s", $maSua);
    $stmtSua->execute();

    $duLieuSua = $stmtSua->get_result()->fetch_assoc();
    $stmtSua->close();
}

// =====================================
// TÌM KIẾM VÀ HIỂN THỊ SINH VIÊN
// =====================================

$tuKhoa = trim($_GET["timkiem"] ?? "");

$sql = "SELECT sv.MaSV,
               sv.MaTK,
               sv.HoTen,
               sv.Lop,
               sv.Khoa,
               sv.Email,
               sv.SoDienThoai,
               tk.TenDangNhap
        FROM SinhVien sv
        INNER JOIN TaiKhoan tk ON sv.MaTK = tk.MaTK";

if ($tuKhoa !== "") {

    $sql .= " WHERE sv.MaSV LIKE ?
              OR sv.HoTen LIKE ?
              OR sv.Lop LIKE ?
              OR sv.Khoa LIKE ?
              OR tk.TenDangNhap LIKE ?";

    $sql .= " ORDER BY sv.MaSV";

    $stmtTim = $conn->prepare($sql);

    $tim = "%" . $tuKhoa . "%";

    $stmtTim->bind_param(
        "sssss",
        $tim,
        $tim,
        $tim,
        $tim,
        $tim
    );

    $stmtTim->execute();
    $dsSinhVien = $stmtTim->get_result();

} else {

    $sql .= " ORDER BY sv.MaSV";

    $dsSinhVien = $conn->query($sql);
}

// Đếm tổng số sinh viên
$resultDem = $conn->query(
    "SELECT COUNT(*) AS tong FROM SinhVien"
);

$tongSinhVien = (int)$resultDem->fetch_assoc()["tong"];

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý sinh viên | SportsHub</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #263445;
        }

        a {
            text-decoration: none;
        }

        .header {
            min-height: 70px;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #102f67;
            color: white;
        }

        .header h2 {
            font-size: 22px;
        }

        .header a {
            color: white;
            font-size: 13px;
        }

        .container {
            width: 94%;
            max-width: 1250px;
            margin: 32px auto;
        }

        .page-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 23px;
        }

        .page-title h1 {
            color: #173d78;
            font-size: 27px;
            margin-bottom: 7px;
        }

        .page-title p {
            color: #718096;
            font-size: 13px;
        }

        .total {
            padding: 12px 18px;
            background: #eaf1ff;
            color: #1557d5;
            border-radius: 9px;
            font-weight: bold;
            white-space: nowrap;
        }

        .card {
            padding: 25px;
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 12px;
            margin-bottom: 23px;
            box-shadow: 0 3px 12px rgba(20,50,90,.04);
        }

        .card h3 {
            color: #174da9;
            font-size: 19px;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
        }

        .form-group label {
            display: block;
            color: #34445a;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 43px;
            padding: 0 11px;
            border: 1px solid #d8e0eb;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #1557d5;
        }

        .form-group input[readonly] {
            background: #f0f3f8;
        }

        button, .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 16px;
            font-size: 13px;
            cursor: pointer;
            display: inline-block;
        }

        .btn-primary {
            color: white;
            background: #1557d5;
        }

        .btn-secondary {
            color: #34445a;
            background: #e8edf5;
        }

        .btn-edit {
            padding: 7px 11px;
            background: #fff1d5;
            color: #946200;
        }

        .btn-delete {
            padding: 7px 11px;
            background: #ffe5e5;
            color: #bb2525;
        }

        .actions {
            display: flex;
            gap: 9px;
            margin-top: 20px;
        }

        .message {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.6;
        }

        .success {
            color: #187341;
            background: #e4f5eb;
        }

        .error {
            color: #a62626;
            background: #ffebeb;
        }

        .note {
            color: #7a8798;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 13px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 19px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #d8e0eb;
            border-radius: 7px;
            font-size: 13px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px 10px;
            border-bottom: 1px solid #edf0f5;
            text-align: left;
            font-size: 12px;
        }

        th {
            background: #edf4ff;
            color: #174da9;
            white-space: nowrap;
        }

        tr:hover {
            background: #f8faff;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #7a8798;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        footer {
            text-align: center;
            padding: 23px;
            color: #8995a5;
            font-size: 12px;
        }

        @media (max-width: 750px) {
            .container {
                width: 95%;
            }

            .card {
                padding: 19px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .page-title {
                align-items: flex-start;
                flex-direction: column;
            }

            .search-form {
                flex-wrap: wrap;
            }

            .search-form input {
                flex-basis: 100%;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>SportsHub | Admin</h2>
    <a href="index.php">← Quay lại bảng điều khiển</a>
</header>

<main class="container">

    <section class="page-title">

        <div>
            <h1>Quản lý sinh viên</h1>
            <p>Quản lý hồ sơ và thông tin sinh viên tham gia hệ thống.</p>
        </div>

        <div class="total">
            Tổng sinh viên: <?= number_format($tongSinhVien) ?>
        </div>

    </section>

    <?php if ($thongBao !== ""): ?>
        <div class="message success">
            <?= e($thongBao) ?>
        </div>
    <?php endif; ?>

    <?php if ($loi !== ""): ?>
        <div class="message error">
            <?= e($loi) ?>
        </div>
    <?php endif; ?>

    <!-- FORM THEM HOAC SUA SINH VIEN -->
    <section class="card">

        <h3>
            <?= $duLieuSua ? "Cập nhật thông tin sinh viên" : "Thêm hồ sơ sinh viên" ?>
        </h3>

        <form method="POST" action="sinh_vien.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION["csrf_sinhvien"]) ?>">

            <input
                type="hidden"
                name="hanh_dong"
                value="<?= $duLieuSua ? "sua" : "them" ?>">

            <div class="form-grid">

                <div class="form-group">
                    <label>Mã sinh viên *</label>

                    <input
                        type="text"
                        name="ma_sv"
                        maxlength="20"
                        placeholder="Ví dụ: SV001"
                        value="<?= e($duLieuSua["MaSV"] ?? "") ?>"
                        <?= $duLieuSua ? "readonly" : "" ?>
                        required>
                </div>

                <?php if (!$duLieuSua): ?>

                    <div class="form-group">
                        <label for="ma-tk">Mã tài khoản sinh viên *</label>
                        <input
                            type="number"
                            id="ma-tk"
                            name="ma_tk"
                            min="1"
                            step="1"
                            placeholder="Nhập mã tài khoản (MaTK)"
                            required>
                        <p class="note">
                            Nhập mã tài khoản Sinh viên đang hoạt động, chưa liên kết hồ sơ.
                            Có thể tra mã tại mục Quản lý tài khoản.
                        </p>
                    </div>

                <?php else: ?>

                    <div class="form-group">
                        <label>Tài khoản liên kết</label>

                        <?php
                        $stmtTaiKhoan = $conn->prepare(
                            "SELECT TenDangNhap, MaTK
                             FROM TaiKhoan
                             WHERE MaTK = ?"
                        );

                        $stmtTaiKhoan->bind_param("i", $duLieuSua["MaTK"]);
                        $stmtTaiKhoan->execute();

                        $taiKhoanLienKet = $stmtTaiKhoan->get_result()->fetch_assoc();
                        $stmtTaiKhoan->close();
                        ?>

                        <input
                            type="text"
                            value="<?= e($taiKhoanLienKet["TenDangNhap"] ?? "") ?>"
                            readonly>
                    </div>

                <?php endif; ?>

                <div class="form-group">
                    <label>Họ và tên *</label>

                    <input
                        type="text"
                        name="ho_ten"
                        maxlength="100"
                        placeholder="Nhập họ và tên"
                        value="<?= e($duLieuSua["HoTen"] ?? "") ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Lớp *</label>

                    <input
                        type="text"
                        name="lop"
                        maxlength="50"
                        placeholder="Ví dụ: K64 CNTT A"
                        value="<?= e($duLieuSua["Lop"] ?? "") ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Khoa *</label>

                    <input
                        type="text"
                        name="khoa"
                        maxlength="100"
                        placeholder="Nhập khoa"
                        value="<?= e($duLieuSua["Khoa"] ?? "") ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        maxlength="100"
                        placeholder="example@gmail.com"
                        value="<?= e($duLieuSua["Email"] ?? "") ?>">
                </div>

                <div class="form-group">
                    <label>Số điện thoại</label>

                    <input
                        type="text"
                        name="so_dien_thoai"
                        maxlength="15"
                        placeholder="Nhập số điện thoại"
                        value="<?= e($duLieuSua["SoDienThoai"] ?? "") ?>">
                </div>

            </div>

            <div class="actions">

                <button type="submit" class="btn btn-primary">
                    <?= $duLieuSua ? "Lưu thay đổi" : "+ Thêm sinh viên" ?>
                </button>

                <?php if ($duLieuSua): ?>
                    <a href="sinh_vien.php" class="btn btn-secondary">
                        Hủy sửa
                    </a>
                <?php endif; ?>

            </div>

        </form>

    </section>

    <!-- DANH SACH SINH VIEN -->
    <section class="card">

        <h3>Danh sách sinh viên</h3>

        <form method="GET" class="search-form">

            <input
                type="text"
                name="timkiem"
                placeholder="Tìm theo mã SV, họ tên, lớp, khoa hoặc tên tài khoản..."
                value="<?= e($tuKhoa) ?>">

            <button type="submit" class="btn btn-primary">
                Tìm kiếm
            </button>

            <a href="sinh_vien.php" class="btn btn-secondary">
                Làm mới
            </a>

        </form>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Mã SV</th>
                        <th>Tài khoản</th>
                        <th>Họ và tên</th>
                        <th>Lớp</th>
                        <th>Khoa</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($dsSinhVien && $dsSinhVien->num_rows > 0): ?>

                        <?php while ($sv = $dsSinhVien->fetch_assoc()): ?>

                            <tr>

                                <td><?= e($sv["MaSV"]) ?></td>

                                <td><?= e($sv["TenDangNhap"]) ?></td>

                                <td><?= e($sv["HoTen"]) ?></td>

                                <td><?= e($sv["Lop"]) ?></td>

                                <td><?= e($sv["Khoa"]) ?></td>

                                <td><?= e($sv["Email"]) ?></td>

                                <td><?= e($sv["SoDienThoai"]) ?></td>

                                <td>

                                    <div class="action-buttons">

                                        <a
                                            href="sinh_vien.php?sua=<?= urlencode($sv["MaSV"]) ?>"
                                            class="btn btn-edit">
                                            Sửa
                                        </a>

                                        <form
                                            method="POST"
                                            onsubmit="return confirm('Cậu có chắc chắn muốn xóa hồ sơ sinh viên này không?');">

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e($_SESSION["csrf_sinhvien"]) ?>">

                                            <input
                                                type="hidden"
                                                name="hanh_dong"
                                                value="xoa">

                                            <input
                                                type="hidden"
                                                name="ma_sv"
                                                value="<?= e($sv["MaSV"]) ?>">

                                            <button type="submit" class="btn btn-delete">
                                                Xóa
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="empty">
                                Chưa có sinh viên nào trong hệ thống.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

<footer>
    © 2026 SportsHub - Hệ thống quản lý giải thể thao sinh viên
</footer>

</body>
</html>

<?php
$conn->close();
?>
