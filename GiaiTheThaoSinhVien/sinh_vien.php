
<?php
// Kết nối MySQL và khởi tạo database/bảng nếu chưa tồn tại.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli("localhost", "root", "");
    $conn->set_charset("utf8mb4");
    $conn->query(
        "CREATE DATABASE IF NOT EXISTS sportshub
         CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
    );
    $conn->select_db("sportshub");
    $conn->query(
        "CREATE TABLE IF NOT EXISTS sinhvien (
            ma_sv VARCHAR(20) NOT NULL PRIMARY KEY,
            ho_ten VARCHAR(150) NOT NULL,
            ngay_sinh DATE NULL,
            gioi_tinh VARCHAR(10) NULL,
            lop VARCHAR(50) NOT NULL,
            khoa VARCHAR(100) NOT NULL,
            so_dien_thoai VARCHAR(20) NULL,
            email VARCHAR(255) NULL,
            dia_chi VARCHAR(255) NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit(
        "Không thể khởi tạo cơ sở dữ liệu SportsHub. "
        . "Hãy kiểm tra MySQL trong XAMPP đang chạy và tài khoản có quyền tạo database. "
        . "Chi tiết: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8")
    );
}

$thongBao = "";
$loaiThongBao = "success";

// Xử lý thêm hoặc cập nhật sinh viên
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["luu"])) {
    $ma_sv = trim($_POST["ma_sv"] ?? "");
    $ho_ten = trim($_POST["ho_ten"] ?? "");
    $ngay_sinh = $_POST["ngay_sinh"] ?? "";
    $gioi_tinh = $_POST["gioi_tinh"] ?? "";
    $lop = trim($_POST["lop"] ?? "");
    $khoa = trim($_POST["khoa"] ?? "");
    $so_dien_thoai = trim($_POST["so_dien_thoai"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $dia_chi = trim($_POST["dia_chi"] ?? "");

    if ($ma_sv == "" || $ho_ten == "" || $lop == "" || $khoa == "") {
        $thongBao = "Vui lòng nhập đầy đủ các thông tin bắt buộc!";
        $loaiThongBao = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) && $email != "") {
        $thongBao = "Địa chỉ email không hợp lệ!";
        $loaiThongBao = "error";
    } elseif (isset($_POST["cap_nhat"])) {
        $sql = "UPDATE sinhvien SET
                ho_ten=?, ngay_sinh=?, gioi_tinh=?,
                lop=?, khoa=?, so_dien_thoai=?,
                email=?, dia_chi=?
                WHERE ma_sv=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssssss",
            $ho_ten, $ngay_sinh, $gioi_tinh,
            $lop, $khoa, $so_dien_thoai,
            $email, $dia_chi, $ma_sv
        );

        if ($stmt->execute()) {
            header("Location: sinh_vien.php?thongbao=capnhat");
            exit;
        } else {
            $thongBao = "Cập nhật sinh viên thất bại!";
            $loaiThongBao = "error";
        }
        $stmt->close();
    } else {
        $sql = "INSERT INTO sinhvien
                (ma_sv, ho_ten, ngay_sinh, gioi_tinh, lop,
                khoa, so_dien_thoai, email, dia_chi)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssssss",
            $ma_sv, $ho_ten, $ngay_sinh, $gioi_tinh,
            $lop, $khoa, $so_dien_thoai, $email, $dia_chi
        );

        if ($stmt->execute()) {
            header("Location: sinh_vien.php?thongbao=them");
            exit;
        } else {
            $thongBao = "Thêm thất bại! Mã sinh viên có thể đã tồn tại.";
            $loaiThongBao = "error";
        }
        $stmt->close();
    }
}

// Xử lý xóa sinh viên
if (isset($_GET["xoa"])) {
    $ma_sv = $_GET["xoa"];

    $stmt = $conn->prepare("DELETE FROM sinhvien WHERE ma_sv=?");
    $stmt->bind_param("s", $ma_sv);

    if ($stmt->execute()) {
        header("Location: sinh_vien.php?thongbao=xoa");
        exit;
    } else {
        $thongBao = "Không thể xóa sinh viên!";
        $loaiThongBao = "error";
    }

    $stmt->close();
}

// Hiển thị thông báo sau khi thực hiện thao tác
if (isset($_GET["thongbao"])) {
    switch ($_GET["thongbao"]) {
        case "them":
            $thongBao = "Thêm sinh viên thành công!";
            break;
        case "capnhat":
            $thongBao = "Cập nhật sinh viên thành công!";
            break;
        case "xoa":
            $thongBao = "Xóa sinh viên thành công!";
            break;
    }
}

// Lấy thông tin sinh viên cần sửa
$sua = null;

if (isset($_GET["sua"])) {
    $ma_sv = $_GET["sua"];

    $stmt = $conn->prepare("SELECT * FROM sinhvien WHERE ma_sv=?");
    $stmt->bind_param("s", $ma_sv);
    $stmt->execute();

    $sua = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Xử lý tìm kiếm
$tuKhoa = trim($_GET["timkiem"] ?? "");

if ($tuKhoa != "") {
    $sql = "SELECT * FROM sinhvien
            WHERE ma_sv LIKE ? OR ho_ten LIKE ?
            ORDER BY ma_sv";

    $stmt = $conn->prepare($sql);
    $tim = "%" . $tuKhoa . "%";
    $stmt->bind_param("ss", $tim, $tim);
    $stmt->execute();
    $danhSach = $stmt->get_result();
} else {
    $danhSach = $conn->query("SELECT * FROM sinhvien ORDER BY ma_sv");
}

// Hàm hiển thị dữ liệu an toàn
function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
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
            color: #26344a;
        }

        /* Thanh điều hướng */
        .topbar {
            background: #1359d8;
            padding: 17px 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .topbar-content {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }

        .topbar nav {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .topbar nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .topbar nav a:hover,
        .topbar nav a.active {
            font-weight: bold;
            text-decoration: underline;
            text-underline-offset: 6px;
        }

        /* Nội dung chính */
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .page-heading {
            background: linear-gradient(120deg, #1359d8, #3986f5);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .page-heading p {
            font-size: 14px;
            line-height: 1.6;
        }

        .back-link {
            display: inline-block;
            color: #1557c0;
            text-decoration: none;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .panel h2 {
            color: #1557c0;
            font-size: 19px;
            margin-bottom: 20px;
        }

        /* Form sinh viên */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dce8;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #1557c0;
        }

        .full {
            grid-column: 1 / -1;
        }

        /* Nút chức năng */
        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #1557c0;
            color: white;
            margin-top: 18px;
        }

        .btn-primary:hover {
            background: #10469c;
        }

        .btn-edit {
            background: #e9a323;
            color: white;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
            margin-top: 18px;
            margin-left: 7px;
        }

        /* Thông báo */
        .message {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #e4f5e9;
            color: #23743b;
        }

        .error {
            background: #fde8e8;
            color: #b42318;
        }

        /* Tìm kiếm */
        .search {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search input {
            flex: 1;
            min-width: 0;
            padding: 12px;
            border: 1px solid #d5dce8;
            border-radius: 7px;
            font-size: 14px;
        }

        .search .btn-primary {
            margin-top: 0;
        }

        /* Bảng danh sách */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px 10px;
            border-bottom: 1px solid #e8edf4;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #edf3fc;
            color: #1557c0;
        }

        tr:hover td {
            background: #f8faff;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #718096;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            .topbar-content {
                flex-direction: column;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .search {
                flex-wrap: wrap;
            }

            .search input {
                flex-basis: 100%;
            }
        }
    </style>
</head>

<body>

<!-- Thanh điều hướng SportsHub -->
<header class="topbar">
    <div class="topbar-content">
        <a href="index.php" class="logo">SportsHub</a>

        <nav>
            <a href="index.php">Trang chủ</a>
            <a href="quan_ly.php">Trung tâm quản lý</a>
            <a href="sinh_vien.php" class="active">Sinh viên</a>
        </nav>
    </div>
</header>

<main class="container">

    <a href="quan_ly.php" class="back-link">
        ← Quay lại trung tâm quản lý
    </a>

    <section class="page-heading">
        <h1>QUẢN LÝ SINH VIÊN</h1>
        <p>
            Quản lý thông tin sinh viên tham gia các giải đấu thể thao.
            Theo dõi và cập nhật danh sách sinh viên một cách thuận tiện.
        </p>
    </section>

    <?php if ($thongBao != ""): ?>
        <div class="message <?= e($loaiThongBao) ?>">
            <?= e($thongBao) ?>
        </div>
    <?php endif; ?>

    <!-- Form thêm và sửa sinh viên -->
    <section class="panel">
        <h2>
            <?= $sua ? "CẬP NHẬT SINH VIÊN" : "THÊM SINH VIÊN MỚI" ?>
        </h2>

        <form method="POST" action="sinh_vien.php">
            <div class="form-grid">

                <div class="form-group">
                    <label>Mã sinh viên *</label>
                    <input
                        type="text"
                        name="ma_sv"
                        value="<?= e($sua['ma_sv'] ?? '') ?>"
                        <?= $sua ? 'readonly' : '' ?>
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Họ và tên *</label>
                    <input
                        type="text"
                        name="ho_ten"
                        value="<?= e($sua['ho_ten'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Ngày sinh</label>
                    <input
                        type="date"
                        name="ngay_sinh"
                        value="<?= e($sua['ngay_sinh'] ?? '') ?>"
                    >
                </div>

                <div class="form-group">
                    <label>Giới tính</label>
                    <select name="gioi_tinh">
                        <option value="">-- Chọn giới tính --</option>
                        <option value="Nam" <?= (($sua['gioi_tinh'] ?? '') == 'Nam') ? 'selected' : '' ?>>Nam</option>
                        <option value="Nữ" <?= (($sua['gioi_tinh'] ?? '') == 'Nữ') ? 'selected' : '' ?>>Nữ</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Lớp *</label>
                    <input
                        type="text"
                        name="lop"
                        value="<?= e($sua['lop'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Khoa *</label>
                    <input
                        type="text"
                        name="khoa"
                        value="<?= e($sua['khoa'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Số điện thoại</label>
                    <input
                        type="text"
                        name="so_dien_thoai"
                        value="<?= e($sua['so_dien_thoai'] ?? '') ?>"
                    >
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        value="<?= e($sua['email'] ?? '') ?>"
                    >
                </div>

                <div class="form-group full">
                    <label>Địa chỉ</label>
                    <input
                        type="text"
                        name="dia_chi"
                        value="<?= e($sua['dia_chi'] ?? '') ?>"
                    >
                </div>

            </div>

            <?php if ($sua): ?>
                <input type="hidden" name="cap_nhat" value="1">
            <?php endif; ?>

            <button type="submit" name="luu" class="btn btn-primary">
                <?= $sua ? "Cập nhật sinh viên" : "Thêm sinh viên" ?>
            </button>

            <?php if ($sua): ?>
                <a href="sinh_vien.php" class="btn btn-cancel">Hủy sửa</a>
            <?php endif; ?>
        </form>
    </section>

    <!-- Danh sách sinh viên -->
    <section class="panel">
        <h2>DANH SÁCH SINH VIÊN</h2>

        <form method="GET" action="sinh_vien.php" class="search">
            <input
                type="text"
                name="timkiem"
                placeholder="Nhập mã sinh viên hoặc họ tên..."
                value="<?= e($tuKhoa) ?>"
            >

            <button type="submit" class="btn btn-primary">
                Tìm kiếm
            </button>

            <a href="sinh_vien.php" class="btn btn-cancel">
                Làm mới
            </a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã sinh viên</th>
                        <th>Họ và tên</th>
                        <th>Ngày sinh</th>
                        <th>Giới tính</th>
                        <th>Lớp</th>
                        <th>Khoa</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($danhSach && $danhSach->num_rows > 0): ?>
                        <?php $i = 1; ?>

                        <?php while ($sv = $danhSach->fetch_assoc()): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= e($sv['ma_sv']) ?></td>
                                <td><?= e($sv['ho_ten']) ?></td>
                                <td><?= e($sv['ngay_sinh']) ?></td>
                                <td><?= e($sv['gioi_tinh']) ?></td>
                                <td><?= e($sv['lop']) ?></td>
                                <td><?= e($sv['khoa']) ?></td>
                                <td>
                                    <div class="actions">
                                        <a
                                            href="?sua=<?= urlencode($sv['ma_sv']) ?>"
                                            class="btn btn-edit"
                                        >Sửa</a>

                                        <a
                                            href="?xoa=<?= urlencode($sv['ma_sv']) ?>"
                                            class="btn btn-delete"
                                            onclick="return confirm('Cậu có chắc chắn muốn xóa sinh viên này không?')"
                                        >Xóa</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align:center;">
                                Chưa có sinh viên nào trong danh sách.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<footer class="footer">
    © 2026 SportsHub - Hệ thống quản lý giải thể thao sinh viên
</footer>

</body>
</html>

<?php
$conn->close();
?>
