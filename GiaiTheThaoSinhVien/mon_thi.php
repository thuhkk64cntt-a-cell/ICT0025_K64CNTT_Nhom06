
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
        "CREATE TABLE IF NOT EXISTS monthi (
            ma_mon VARCHAR(20) NOT NULL PRIMARY KEY,
            ten_mon VARCHAR(150) NOT NULL,
            loai_mon VARCHAR(20) NOT NULL,
            so_luong_vdv INT NOT NULL,
            mo_ta TEXT NULL,
            trang_thai VARCHAR(30) NOT NULL DEFAULT 'Đang tổ chức'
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

// Hàm hiển thị dữ liệu an toàn
function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

// Xử lý thêm hoặc cập nhật môn thi
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["luu"])) {
    $ma_mon = trim($_POST["ma_mon"] ?? "");
    $ten_mon = trim($_POST["ten_mon"] ?? "");
    $loai_mon = $_POST["loai_mon"] ?? "";
    $so_luong_vdv = (int)($_POST["so_luong_vdv"] ?? 0);
    $mo_ta = trim($_POST["mo_ta"] ?? "");
    $trang_thai = $_POST["trang_thai"] ?? "Đang tổ chức";

    if ($ma_mon == "" || $ten_mon == "") {
        $thongBao = "Vui lòng nhập mã môn thi và tên môn thi!";
        $loaiThongBao = "error";
    } elseif ($so_luong_vdv < 1) {
        $thongBao = "Số lượng vận động viên phải lớn hơn 0!";
        $loaiThongBao = "error";
    } elseif (!in_array($loai_mon, ["Cá nhân", "Đồng đội"], true)) {
        $thongBao = "Vui lòng chọn loại môn thi hợp lệ!";
        $loaiThongBao = "error";
    } elseif (!in_array($trang_thai, ["Đang tổ chức", "Tạm dừng"], true)) {
        $thongBao = "Trạng thái môn thi không hợp lệ!";
        $loaiThongBao = "error";
    } elseif (isset($_POST["cap_nhat"])) {

        // Cập nhật môn thi
        $sql = "UPDATE monthi SET
                ten_mon=?, loai_mon=?, so_luong_vdv=?,
                mo_ta=?, trang_thai=?
                WHERE ma_mon=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssisss",
            $ten_mon,
            $loai_mon,
            $so_luong_vdv,
            $mo_ta,
            $trang_thai,
            $ma_mon
        );

        if ($stmt->execute()) {
            header("Location: mon_thi.php?thongbao=capnhat");
            exit;
        } else {
            $thongBao = "Cập nhật môn thi thất bại!";
            $loaiThongBao = "error";
        }

        $stmt->close();

    } else {

        // Thêm môn thi mới
        $sql = "INSERT INTO monthi
                (ma_mon, ten_mon, loai_mon, so_luong_vdv, mo_ta, trang_thai)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssiss",
            $ma_mon,
            $ten_mon,
            $loai_mon,
            $so_luong_vdv,
            $mo_ta,
            $trang_thai
        );

        if ($stmt->execute()) {
            header("Location: mon_thi.php?thongbao=them");
            exit;
        } else {
            $thongBao = "Thêm thất bại! Mã môn thi có thể đã tồn tại.";
            $loaiThongBao = "error";
        }

        $stmt->close();
    }
}

// Xử lý xóa môn thi
if (isset($_GET["xoa"])) {
    $ma_mon = $_GET["xoa"];

    $stmt = $conn->prepare("DELETE FROM monthi WHERE ma_mon=?");
    $stmt->bind_param("s", $ma_mon);

    if ($stmt->execute()) {
        header("Location: mon_thi.php?thongbao=xoa");
        exit;
    } else {
        $thongBao = "Không thể xóa môn thi!";
        $loaiThongBao = "error";
    }

    $stmt->close();
}

// Hiển thị thông báo
if (isset($_GET["thongbao"])) {
    switch ($_GET["thongbao"]) {
        case "them":
            $thongBao = "Thêm môn thi thành công!";
            break;
        case "capnhat":
            $thongBao = "Cập nhật môn thi thành công!";
            break;
        case "xoa":
            $thongBao = "Xóa môn thi thành công!";
            break;
    }
}

// Lấy thông tin môn thi cần sửa
$sua = null;

if (isset($_GET["sua"])) {
    $ma_mon = $_GET["sua"];

    $stmt = $conn->prepare("SELECT * FROM monthi WHERE ma_mon=?");
    $stmt->bind_param("s", $ma_mon);
    $stmt->execute();

    $sua = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Xử lý tìm kiếm
$tuKhoa = trim($_GET["timkiem"] ?? "");

if ($tuKhoa != "") {
    $sql = "SELECT * FROM monthi
            WHERE ma_mon LIKE ? OR ten_mon LIKE ?
            ORDER BY ma_mon";

    $stmt = $conn->prepare($sql);
    $tim = "%" . $tuKhoa . "%";
    $stmt->bind_param("ss", $tim, $tim);
    $stmt->execute();

    $danhSach = $stmt->get_result();
} else {
    $danhSach = $conn->query("SELECT * FROM monthi ORDER BY ma_mon");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý môn thi | SportsHub</title>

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

        /* Nội dung */
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .back-link {
            display: inline-block;
            color: #1557c0;
            text-decoration: none;
            margin-bottom: 18px;
            font-size: 14px;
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

        /* Form */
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
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dce8;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        .form-group textarea {
            min-height: 90px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #1557c0;
        }

        .full {
            grid-column: 1 / -1;
        }

        /* Các nút */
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

        /* Bảng */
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

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #e4f5e9;
            color: #23743b;
            font-size: 12px;
        }

        .status.paused {
            background: #fff0d5;
            color: #946200;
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
            <a href="sinh_vien.php">Sinh viên</a>
            <a href="quan_ly.php">Trung tâm quản lý</a>
            <a href="mon_thi.php" class="active">Môn thi</a>
        </nav>
    </div>
</header>

<main class="container">

    <a href="quan_ly.php" class="back-link">
        ← Quay lại trung tâm quản lý
    </a>

    <section class="page-heading">
        <h1>QUẢN LÝ MÔN THI</h1>
        <p>
            Quản lý danh sách các môn thể thao được tổ chức
            trong giải đấu sinh viên.
        </p>
    </section>

    <?php if ($thongBao != ""): ?>
        <div class="message <?= e($loaiThongBao) ?>">
            <?= e($thongBao) ?>
        </div>
    <?php endif; ?>

    <!-- Form thêm và sửa môn thi -->
    <section class="panel">
        <h2>
            <?= $sua ? "CẬP NHẬT MÔN THI" : "THÊM MÔN THI MỚI" ?>
        </h2>

        <form method="POST" action="mon_thi.php">
            <div class="form-grid">

                <div class="form-group">
                    <label>Mã môn thi *</label>
                    <input
                        type="text"
                        name="ma_mon"
                        placeholder="Ví dụ: MT01"
                        value="<?= e($sua['ma_mon'] ?? '') ?>"
                        <?= $sua ? 'readonly' : '' ?>
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Tên môn thi *</label>
                    <input
                        type="text"
                        name="ten_mon"
                        placeholder="Ví dụ: Bóng đá"
                        value="<?= e($sua['ten_mon'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Loại môn thi</label>
                    <select name="loai_mon" required>
                        <option value="">-- Chọn loại môn --</option>
                        <option value="Cá nhân"
                            <?= (($sua['loai_mon'] ?? '') == 'Cá nhân') ? 'selected' : '' ?>>
                            Cá nhân
                        </option>
                        <option value="Đồng đội"
                            <?= (($sua['loai_mon'] ?? '') == 'Đồng đội') ? 'selected' : '' ?>>
                            Đồng đội
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Số lượng vận động viên *</label>
                    <input
                        type="number"
                        name="so_luong_vdv"
                        min="1"
                        placeholder="Nhập số lượng"
                        value="<?= e($sua['so_luong_vdv'] ?? '1') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Trạng thái</label>
                    <select name="trang_thai">
                        <option value="Đang tổ chức"
                            <?= (($sua['trang_thai'] ?? 'Đang tổ chức') == 'Đang tổ chức') ? 'selected' : '' ?>>
                            Đang tổ chức
                        </option>
                        <option value="Tạm dừng"
                            <?= (($sua['trang_thai'] ?? '') == 'Tạm dừng') ? 'selected' : '' ?>>
                            Tạm dừng
                        </option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Mô tả môn thi</label>
                    <textarea
                        name="mo_ta"
                        placeholder="Nhập mô tả hoặc quy định của môn thi..."
                    ><?= e($sua['mo_ta'] ?? '') ?></textarea>
                </div>

            </div>

            <?php if ($sua): ?>
                <input type="hidden" name="cap_nhat" value="1">
            <?php endif; ?>

            <button type="submit" name="luu" class="btn btn-primary">
                <?= $sua ? "Cập nhật môn thi" : "Thêm môn thi" ?>
            </button>

            <?php if ($sua): ?>
                <a href="mon_thi.php" class="btn btn-cancel">
                    Hủy sửa
                </a>
            <?php endif; ?>
        </form>
    </section>

    <!-- Danh sách môn thi -->
    <section class="panel">
        <h2>DANH SÁCH MÔN THI</h2>

        <form method="GET" action="mon_thi.php" class="search">
            <input
                type="text"
                name="timkiem"
                placeholder="Nhập mã môn hoặc tên môn thi..."
                value="<?= e($tuKhoa) ?>"
            >

            <button type="submit" class="btn btn-primary">
                Tìm kiếm
            </button>

            <a href="mon_thi.php" class="btn btn-cancel">
                Làm mới
            </a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã môn</th>
                        <th>Tên môn thi</th>
                        <th>Loại môn</th>
                        <th>Số lượng VĐV</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($danhSach && $danhSach->num_rows > 0): ?>
                        <?php $i = 1; ?>

                        <?php while ($mon = $danhSach->fetch_assoc()): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= e($mon['ma_mon']) ?></td>
                                <td><?= e($mon['ten_mon']) ?></td>
                                <td><?= e($mon['loai_mon']) ?></td>
                                <td><?= e($mon['so_luong_vdv']) ?></td>
                                <td>
                                    <span class="status <?= $mon['trang_thai'] == 'Tạm dừng' ? 'paused' : '' ?>">
                                        <?= e($mon['trang_thai']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a
                                            href="?sua=<?= urlencode($mon['ma_mon']) ?>"
                                            class="btn btn-edit"
                                        >Sửa</a>

                                        <a
                                            href="?xoa=<?= urlencode($mon['ma_mon']) ?>"
                                            class="btn btn-delete"
                                            onclick="return confirm('Cậu có chắc chắn muốn xóa môn thi này không?')"
                                        >Xóa</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align:center;">
                                Chưa có môn thi nào trong danh sách.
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
