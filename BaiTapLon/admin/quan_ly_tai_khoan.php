
<?php
// Kiểm tra quyền Admin
require_once __DIR__ . "/../includes/kiemtra_admin.php";

// Kết nối cơ sở dữ liệu
require_once __DIR__ . "/../includes/ket_noi.php";

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$thongBao = "";
$loi = "";

// Tạo mã bảo vệ biểu mẫu
if (empty($_SESSION["csrf_tai_khoan"])) {
    $_SESSION["csrf_tai_khoan"] = bin2hex(random_bytes(32));
}

// XỬ LÝ THÊM VÀ CẬP NHẬT TÀI KHOẢN
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";
    $hanhDong = $_POST["hanh_dong"] ?? "";

    if (!hash_equals($_SESSION["csrf_tai_khoan"], $token)) {
        $loi = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";

    } elseif ($hanhDong === "them") {

        $tenDangNhap = trim($_POST["ten_dang_nhap"] ?? "");
        $matKhau = $_POST["mat_khau"] ?? "";
        $vaiTro = $_POST["vai_tro"] ?? "";

        if ($tenDangNhap === "" || $matKhau === "") {
            $loi = "Vui lòng nhập tên đăng nhập và mật khẩu.";

        } elseif (strlen($tenDangNhap) < 4 || strlen($tenDangNhap) > 50) {
            $loi = "Tên đăng nhập phải từ 4 đến 50 ký tự.";

        } elseif (strlen($matKhau) < 8) {
            $loi = "Mật khẩu phải có ít nhất 8 ký tự.";

        } elseif (!in_array($vaiTro, ["QuanLy", "SinhVien"], true)) {
            $loi = "Vai trò tài khoản không hợp lệ.";

        } else {

            // Băm mật khẩu trước khi lưu vào CSDL
            $matKhauHash = password_hash($matKhau, PASSWORD_DEFAULT);

            try {
                $sql = "INSERT INTO TaiKhoan
                        (TenDangNhap, MatKhauHash, VaiTro, TrangThai)
                        VALUES (?, ?, ?, 1)";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "sss",
                    $tenDangNhap,
                    $matKhauHash,
                    $vaiTro
                );

                $stmt->execute();
                $stmt->close();

                header("Location: quan_ly_tai_khoan.php?thongbao=them");
                exit;

            } catch (mysqli_sql_exception $ex) {
                $loi = "Không thể tạo tài khoản. Tên đăng nhập có thể đã tồn tại.";
            }
        }

    } elseif ($hanhDong === "cap_nhat") {

        $maTK = (int)($_POST["ma_tk"] ?? 0);
        $vaiTroMoi = $_POST["vai_tro"] ?? "";
        $trangThaiMoi = $_POST["trang_thai"] ?? "";
        $matKhauMoi = $_POST["mat_khau_moi"] ?? "";

        $maTKHienTai = (int)($_SESSION["MaTK"] ?? 0);

        if ($maTK <= 0) {
            $loi = "Mã tài khoản không hợp lệ.";

        } elseif ($maTK === $maTKHienTai) {
            $loi = "Không thể thay đổi vai trò hoặc trạng thái của tài khoản đang đăng nhập.";

        } elseif (!in_array($vaiTroMoi, ["QuanLy", "SinhVien"], true)) {
            $loi = "Vai trò tài khoản không hợp lệ.";

        } elseif (!in_array($trangThaiMoi, ["0", "1"], true)) {
            $loi = "Trạng thái tài khoản không hợp lệ.";

        } elseif ($matKhauMoi !== "" && strlen($matKhauMoi) < 8) {
            $loi = "Mật khẩu mới phải có ít nhất 8 ký tự.";

        } else {

            // Lấy thông tin tài khoản cần cập nhật
            $stmtCheck = $conn->prepare(
                "SELECT VaiTro, TrangThai
                 FROM TaiKhoan
                 WHERE MaTK = ?"
            );

            $stmtCheck->bind_param("i", $maTK);
            $stmtCheck->execute();

            $taiKhoanCu = $stmtCheck->get_result()->fetch_assoc();
            $stmtCheck->close();

            if (!$taiKhoanCu) {
                $loi = "Không tìm thấy tài khoản cần cập nhật.";

            } else {

                // Không để hệ thống mất Admin hoạt động cuối cùng
                if (
                    $taiKhoanCu["VaiTro"] === "QuanLy" &&
                    (int)$taiKhoanCu["TrangThai"] === 1 &&
                    ($vaiTroMoi !== "QuanLy" || $trangThaiMoi !== "1")
                ) {
                    $resultAdmin = $conn->query(
                        "SELECT COUNT(*) AS tong
                         FROM TaiKhoan
                         WHERE VaiTro = 'QuanLy' AND TrangThai = 1"
                    );

                    $soAdmin = (int)$resultAdmin->fetch_assoc()["tong"];

                    if ($soAdmin <= 1) {
                        $loi = "Không thể khóa hoặc chuyển quyền Admin hoạt động cuối cùng.";
                    }
                }

                if ($loi === "") {
                    try {
                        if ($matKhauMoi !== "") {

                            $hashMoi = password_hash(
                                $matKhauMoi,
                                PASSWORD_DEFAULT
                            );

                            $sql = "UPDATE TaiKhoan
                                    SET VaiTro = ?, TrangThai = ?,
                                        MatKhauHash = ?
                                    WHERE MaTK = ?";

                            $stmt = $conn->prepare($sql);
                            $trangThaiSo = (int)$trangThaiMoi;

                            $stmt->bind_param(
                                "sisi",
                                $vaiTroMoi,
                                $trangThaiSo,
                                $hashMoi,
                                $maTK
                            );

                        } else {

                            $sql = "UPDATE TaiKhoan
                                    SET VaiTro = ?, TrangThai = ?
                                    WHERE MaTK = ?";

                            $stmt = $conn->prepare($sql);
                            $trangThaiSo = (int)$trangThaiMoi;

                            $stmt->bind_param(
                                "sii",
                                $vaiTroMoi,
                                $trangThaiSo,
                                $maTK
                            );
                        }

                        $stmt->execute();
                        $stmt->close();

                        header("Location: quan_ly_tai_khoan.php?thongbao=capnhat");
                        exit;

                    } catch (mysqli_sql_exception $ex) {
                        $loi = "Không thể cập nhật tài khoản.";
                    }
                }
            }
        }

    } else {
        $loi = "Thao tác không hợp lệ.";
    }
}

// THÔNG BÁO
if (isset($_GET["thongbao"])) {
    if ($_GET["thongbao"] === "them") {
        $thongBao = "Thêm tài khoản thành công!";
    } elseif ($_GET["thongbao"] === "capnhat") {
        $thongBao = "Cập nhật tài khoản thành công!";
    }
}

// LẤY DANH SÁCH TÀI KHOẢN
$tuKhoa = trim($_GET["timkiem"] ?? "");

if ($tuKhoa !== "") {

    $sql = "SELECT MaTK, TenDangNhap, VaiTro, TrangThai
            FROM TaiKhoan
            WHERE TenDangNhap LIKE ?
               OR CAST(MaTK AS CHAR) LIKE ?
            ORDER BY MaTK DESC";

    $stmtTim = $conn->prepare($sql);
    $tim = "%" . $tuKhoa . "%";
    $stmtTim->bind_param("ss", $tim, $tim);
    $stmtTim->execute();

    $dsTaiKhoan = $stmtTim->get_result();

} else {

    $dsTaiKhoan = $conn->query(
        "SELECT MaTK, TenDangNhap, VaiTro, TrangThai
         FROM TaiKhoan
         ORDER BY MaTK DESC"
    );
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý tài khoản | SportsHub</title>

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
            background: #102f67;
            color: white;
            min-height: 70px;
            padding: 15px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header h2 {
            font-size: 23px;
        }

        .header a {
            color: white;
            font-size: 13px;
        }

        .container {
            width: 92%;
            max-width: 1200px;
            margin: 32px auto;
        }

        .page-title {
            margin-bottom: 23px;
        }

        .page-title h1 {
            color: #173d78;
            font-size: 27px;
            margin-bottom: 7px;
        }

        .page-title p {
            color: #718096;
            font-size: 14px;
        }

        .card {
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 23px;
            box-shadow: 0 3px 12px rgba(20,50,90,.04);
        }

        .card h3 {
            color: #174da9;
            font-size: 19px;
            margin-bottom: 19px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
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

        .btn-primary:hover {
            background: #1049b6;
        }

        .btn-secondary {
            color: #34445a;
            background: #e8edf5;
        }

        .btn-save {
            color: white;
            background: #16834a;
        }

        .actions {
            margin-top: 18px;
        }

        .message {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            color: #187341;
            background: #e4f5eb;
        }

        .error {
            color: #a62626;
            background: #ffebeb;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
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
            min-width: 900px;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px 11px;
            border-bottom: 1px solid #edf0f5;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #edf4ff;
            color: #174da9;
        }

        tr:hover {
            background: #f8faff;
        }

        .role {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #eaf1ff;
            color: #2459ad;
            font-size: 11px;
        }

        .role.student {
            background: #e8f7ed;
            color: #187341;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
        }

        .active-status {
            background: #e4f5eb;
            color: #187341;
        }

        .locked-status {
            background: #ffebeb;
            color: #a62626;
        }

        .row-form {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .row-form select,
        .row-form input {
            height: 34px;
            padding: 0 7px;
            border: 1px solid #d8e0eb;
            border-radius: 5px;
            font-size: 11px;
        }

        .row-form input {
            width: 135px;
        }

        .row-form select {
            max-width: 120px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #7a8798;
        }

        .note {
            margin-top: 13px;
            color: #7a8798;
            font-size: 12px;
            line-height: 1.6;
        }

        footer {
            text-align: center;
            padding: 23px;
            color: #8995a5;
            font-size: 12px;
        }

        @media (max-width: 800px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 19px;
            }

            .container {
                width: 95%;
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
        <h1>Quản lý tài khoản</h1>
        <p>Thêm tài khoản, phân quyền và quản lý trạng thái truy cập của người dùng.</p>
    </section>

    <?php if ($thongBao !== ""): ?>
        <div class="message success"><?= e($thongBao) ?></div>
    <?php endif; ?>

    <?php if ($loi !== ""): ?>
        <div class="message error"><?= e($loi) ?></div>
    <?php endif; ?>

    <!-- FORM THEM TAI KHOAN -->
    <section class="card">
        <h3>Thêm tài khoản mới</h3>

        <form method="POST" action="quan_ly_tai_khoan.php">

            <input type="hidden" name="csrf_token"
                   value="<?= e($_SESSION["csrf_tai_khoan"]) ?>">

            <input type="hidden" name="hanh_dong" value="them">

            <div class="form-grid">

                <div class="form-group">
                    <label>Tên đăng nhập</label>
                    <input
                        type="text"
                        name="ten_dang_nhap"
                        minlength="4"
                        maxlength="50"
                        placeholder="Nhập tên đăng nhập"
                        required>
                </div>

                <div class="form-group">
                    <label>Mật khẩu</label>
                    <input
                        type="password"
                        name="mat_khau"
                        minlength="8"
                        placeholder="Ít nhất 8 ký tự"
                        required>
                </div>

                <div class="form-group">
                    <label>Vai trò</label>
                    <select name="vai_tro" required>
                        <option value="SinhVien">Sinh viên</option>
                        <option value="QuanLy">Quản lý</option>
                    </select>
                </div>

            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">
                    + Thêm tài khoản
                </button>
            </div>

        </form>

        <p class="note">
            Mật khẩu sẽ được mã hóa trước khi lưu vào cơ sở dữ liệu.
            Tài khoản mới được đặt trạng thái hoạt động mặc định.
        </p>
    </section>

    <!-- DANH SACH TAI KHOAN -->
    <section class="card">

        <h3>Danh sách tài khoản</h3>

        <form method="GET" class="search-form">
            <input
                type="text"
                name="timkiem"
                placeholder="Tìm theo mã tài khoản hoặc tên đăng nhập..."
                value="<?= e($tuKhoa) ?>">

            <button type="submit" class="btn btn-primary">
                Tìm kiếm
            </button>

            <a href="quan_ly_tai_khoan.php" class="btn btn-secondary">
                Làm mới
            </a>
        </form>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>Mã TK</th>
                        <th>Tên đăng nhập</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Cập nhật tài khoản</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($dsTaiKhoan && $dsTaiKhoan->num_rows > 0): ?>

                        <?php while ($tk = $dsTaiKhoan->fetch_assoc()): ?>

                            <tr>

                                <td><?= e($tk["MaTK"]) ?></td>

                                <td><?= e($tk["TenDangNhap"]) ?></td>

                                <td>
                                    <?php if ($tk["VaiTro"] === "QuanLy"): ?>
                                        <span class="role">Quản lý</span>
                                    <?php else: ?>
                                        <span class="role student">Sinh viên</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ((int)$tk["TrangThai"] === 1): ?>
                                        <span class="status active-status">Đang hoạt động</span>
                                    <?php else: ?>
                                        <span class="status locked-status">Đã khóa</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ((int)$tk["MaTK"] === (int)$_SESSION["MaTK"]): ?>

                                        <span class="note">
                                            Tài khoản đang đăng nhập
                                        </span>

                                    <?php else: ?>

                                        <form method="POST" class="row-form">

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e($_SESSION["csrf_tai_khoan"]) ?>">

                                            <input
                                                type="hidden"
                                                name="hanh_dong"
                                                value="cap_nhat">

                                            <input
                                                type="hidden"
                                                name="ma_tk"
                                                value="<?= e($tk["MaTK"]) ?>">

                                            <select name="vai_tro">
                                                <option
                                                    value="SinhVien"
                                                    <?= $tk["VaiTro"] === "SinhVien" ? "selected" : "" ?>>
                                                    Sinh viên
                                                </option>

                                                <option
                                                    value="QuanLy"
                                                    <?= $tk["VaiTro"] === "QuanLy" ? "selected" : "" ?>>
                                                    Quản lý
                                                </option>
                                            </select>

                                            <select name="trang_thai">
                                                <option
                                                    value="1"
                                                    <?= (int)$tk["TrangThai"] === 1 ? "selected" : "" ?>>
                                                    Hoạt động
                                                </option>

                                                <option
                                                    value="0"
                                                    <?= (int)$tk["TrangThai"] === 0 ? "selected" : "" ?>>
                                                    Khóa
                                                </option>
                                            </select>

                                            <input
                                                type="password"
                                                name="mat_khau_moi"
                                                placeholder="Mật khẩu mới (nếu đổi)"
                                                minlength="8">

                                            <button type="submit" class="btn btn-save">
                                                Lưu
                                            </button>

                                        </form>

                                    <?php endif; ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty">
                                Không tìm thấy tài khoản nào.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

        <p class="note">
            Lưu ý: Không thể tự khóa hoặc tự chuyển vai trò của tài khoản Admin
            đang đăng nhập. Mỗi hệ thống cần giữ ít nhất một Admin đang hoạt động.
            Để đổi mật khẩu, nhập mật khẩu mới ở cột cập nhật; để trống nếu không đổi.
        </p>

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
