
<?php
// Kết nối MySQL và khởi tạo các bảng cần thiết nếu chưa tồn tại.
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
    $conn->query(
        "CREATE TABLE IF NOT EXISTS doithi (
            ma_doi VARCHAR(20) NOT NULL PRIMARY KEY,
            ten_doi VARCHAR(150) NOT NULL,
            ma_mon VARCHAR(20) NOT NULL,
            doi_truong VARCHAR(150) NULL,
            so_luong_thanh_vien INT NOT NULL,
            lop VARCHAR(100) NULL,
            ngay_dang_ky DATE NULL,
            trang_thai VARCHAR(30) NOT NULL DEFAULT 'Chờ duyệt'
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
    $conn->query(
        "CREATE TABLE IF NOT EXISTS lichthidau (
            ma_lich VARCHAR(20) NOT NULL PRIMARY KEY,
            ma_mon VARCHAR(20) NOT NULL,
            doi_1 VARCHAR(20) NOT NULL,
            doi_2 VARCHAR(20) NOT NULL,
            ngay_thi DATE NOT NULL,
            gio_thi TIME NOT NULL,
            dia_diem VARCHAR(255) NOT NULL,
            trang_thai VARCHAR(30) NOT NULL DEFAULT 'Sắp diễn ra'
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

// Hàm hiển thị dữ liệu an toàn
function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$thongBao = "";

// Lấy danh sách môn thi
$dsMon = $conn->query(
    "SELECT ma_mon, ten_mon FROM monthi ORDER BY ten_mon"
);

// Lấy danh sách đội thi đã được duyệt
$dsDoi = $conn->query(
    "SELECT ma_doi, ten_doi, ma_mon
     FROM doithi
     WHERE trang_thai = 'Đã duyệt'
     ORDER BY ten_doi"
);

// XỬ LÝ THÊM VÀ CẬP NHẬT
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $ma_lich = trim($_POST["ma_lich"] ?? "");
    $ma_mon = trim($_POST["ma_mon"] ?? "");
    $doi_1 = trim($_POST["doi_1"] ?? "");
    $doi_2 = trim($_POST["doi_2"] ?? "");
    $ngay_thi = $_POST["ngay_thi"] ?? "";
    $gio_thi = $_POST["gio_thi"] ?? "";
    $dia_diem = trim($_POST["dia_diem"] ?? "");
    $trang_thai = $_POST["trang_thai"] ?? "Sắp diễn ra";
    $hanhDong = $_POST["hanh_dong"] ?? "";

    $cacTrangThai = [
        "Sắp diễn ra",
        "Đang diễn ra",
        "Đã kết thúc",
        "Đã hủy"
    ];

    if (
        $ma_lich === "" ||
        $ma_mon === "" ||
        $doi_1 === "" ||
        $doi_2 === "" ||
        $ngay_thi === "" ||
        $gio_thi === "" ||
        $dia_diem === ""
    ) {
        $thongBao = "Vui lòng nhập đầy đủ thông tin lịch thi đấu.";

    } elseif ($doi_1 === $doi_2) {
        $thongBao = "Hai đội thi đấu không được trùng nhau.";

    } elseif (!in_array($trang_thai, $cacTrangThai, true)) {
        $thongBao = "Trạng thái thi đấu không hợp lệ.";

    } else {
        // Kiểm tra hai đội có cùng môn thi đã chọn không
        $stmtKiemTra = $conn->prepare(
            "SELECT COUNT(*) AS so_luong
             FROM doithi
             WHERE ma_doi IN (?, ?)
             AND ma_mon = ?
             AND trang_thai = 'Đã duyệt'"
        );

        $stmtKiemTra->bind_param("sss", $doi_1, $doi_2, $ma_mon);
        $stmtKiemTra->execute();

        $ketQuaKiemTra = $stmtKiemTra->get_result()->fetch_assoc();
        $stmtKiemTra->close();

        if ((int)$ketQuaKiemTra["so_luong"] !== 2) {
            $thongBao = "Hai đội phải được duyệt và thuộc cùng môn thi đã chọn.";

        } else {
            if ($hanhDong === "them") {

                $sql = "INSERT INTO lichthidau
                        (ma_lich, ma_mon, doi_1, doi_2,
                         ngay_thi, gio_thi, dia_diem, trang_thai)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "ssssssss",
                    $ma_lich,
                    $ma_mon,
                    $doi_1,
                    $doi_2,
                    $ngay_thi,
                    $gio_thi,
                    $dia_diem,
                    $trang_thai
                );

            } elseif ($hanhDong === "sua") {

                $sql = "UPDATE lichthidau SET
                        ma_mon = ?,
                        doi_1 = ?,
                        doi_2 = ?,
                        ngay_thi = ?,
                        gio_thi = ?,
                        dia_diem = ?,
                        trang_thai = ?
                        WHERE ma_lich = ?";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "ssssssss",
                    $ma_mon,
                    $doi_1,
                    $doi_2,
                    $ngay_thi,
                    $gio_thi,
                    $dia_diem,
                    $trang_thai,
                    $ma_lich
                );
            }

            if (isset($stmt)) {
                try {
                    $stmt->execute();
                    $stmt->close();

                    header("Location: lich_thi_dau.php?thanhcong=1");
                    exit;

                } catch (mysqli_sql_exception $ex) {
                    $thongBao = "Không thể lưu lịch thi đấu. Mã lịch có thể đã tồn tại hoặc dữ liệu không hợp lệ.";
                    $stmt->close();
                }
            }
        }
    }
}

// XÓA LỊCH THI ĐẤU
if (isset($_GET["xoa"])) {
    $maXoa = $_GET["xoa"];

    $stmt = $conn->prepare(
        "DELETE FROM lichthidau WHERE ma_lich = ?"
    );

    $stmt->bind_param("s", $maXoa);

    try {
        $stmt->execute();
        $stmt->close();

        header("Location: lich_thi_dau.php?daxoa=1");
        exit;

    } catch (mysqli_sql_exception $ex) {
        $thongBao = "Không thể xóa lịch thi đấu.";
        $stmt->close();
    }
}

// THÔNG BÁO
if (isset($_GET["thanhcong"])) {
    $thongBao = "Lưu lịch thi đấu thành công!";
}

if (isset($_GET["daxoa"])) {
    $thongBao = "Đã xóa lịch thi đấu thành công!";
}

// LẤY LỊCH ĐỂ SỬA
$duLieuSua = null;

if (isset($_GET["sua"])) {
    $maSua = $_GET["sua"];

    $stmt = $conn->prepare(
        "SELECT * FROM lichthidau WHERE ma_lich = ?"
    );

    $stmt->bind_param("s", $maSua);
    $stmt->execute();

    $duLieuSua = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// TÌM KIẾM LỊCH THI ĐẤU
$tuKhoa = trim($_GET["timkiem"] ?? "");

if ($tuKhoa !== "") {
    $sql = "SELECT l.*,
                   m.ten_mon,
                   d1.ten_doi AS ten_doi_1,
                   d2.ten_doi AS ten_doi_2
            FROM lichthidau l
            LEFT JOIN monthi m ON l.ma_mon = m.ma_mon
            LEFT JOIN doithi d1 ON l.doi_1 = d1.ma_doi
            LEFT JOIN doithi d2 ON l.doi_2 = d2.ma_doi
            WHERE l.ma_lich LIKE ?
               OR m.ten_mon LIKE ?
               OR d1.ten_doi LIKE ?
               OR d2.ten_doi LIKE ?
            ORDER BY l.ngay_thi, l.gio_thi";

    $stmt = $conn->prepare($sql);
    $tim = "%" . $tuKhoa . "%";
    $stmt->bind_param("ssss", $tim, $tim, $tim, $tim);
    $stmt->execute();
    $dsLich = $stmt->get_result();

} else {
    $sql = "SELECT l.*,
                   m.ten_mon,
                   d1.ten_doi AS ten_doi_1,
                   d2.ten_doi AS ten_doi_2
            FROM lichthidau l
            LEFT JOIN monthi m ON l.ma_mon = m.ma_mon
            LEFT JOIN doithi d1 ON l.doi_1 = d1.ma_doi
            LEFT JOIN doithi d2 ON l.doi_2 = d2.ma_doi
            ORDER BY l.ngay_thi, l.gio_thi";

    $dsLich = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý lịch thi đấu | SportsHub</title>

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

        .header {
            background: #1359d8;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            font-size: 23px;
        }

        .header a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            width: 90%;
            max-width: 1250px;
            margin: 35px auto;
        }

        .page-title {
            margin-bottom: 22px;
        }

        .page-title h1 {
            color: #174da9;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #6b7788;
        }

        .content-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .content-box h3 {
            margin-bottom: 20px;
            color: #174da9;
        }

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
            padding: 11px;
            border: 1px solid #d8e0eb;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #1359d8;
        }

        .actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }

        button, .btn {
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
        }

        .btn-primary {
            background: #1359d8;
            color: white;
        }

        .btn-secondary {
            background: #e8edf5;
            color: #34445a;
        }

        .btn-edit {
            background: #fff0c2;
            color: #946200;
            padding: 7px 10px;
        }

        .btn-delete {
            background: #ffe0e0;
            color: #c62828;
            padding: 7px 10px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }

        .search-form input {
            flex: 1;
            padding: 11px;
            border: 1px solid #d8e0eb;
            border-radius: 7px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 13px 10px;
            border-bottom: 1px solid #edf0f5;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #edf4ff;
            color: #174da9;
        }

        tr:hover {
            background: #f8faff;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
        }

        .waiting {
            background: #e1edff;
            color: #1755a5;
        }

        .playing {
            background: #fff0c2;
            color: #946200;
        }

        .finished {
            background: #d9f6e5;
            color: #187a43;
        }

        .cancelled {
            background: #ffe0e0;
            color: #c62828;
        }

        .message {
            background: #e1f5e9;
            color: #187a43;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #7a8798;
        }

        footer {
            text-align: center;
            padding: 22px;
            color: #7a8798;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .header {
                padding: 16px 5%;
            }

            .container {
                width: 94%;
            }

            .content-box {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>SportsHub</h2>
    <a href="quan_ly.php">← Quay lại trung tâm quản lý</a>
</header>

<main class="container">

    <div class="page-title">
        <h1>Quản lý lịch thi đấu</h1>
        <p>Sắp xếp và theo dõi lịch thi đấu của các đội trong giải thể thao sinh viên.</p>
    </div>

    <?php if ($thongBao !== ""): ?>
        <div class="message"><?= e($thongBao) ?></div>
    <?php endif; ?>

    <section class="content-box">
        <h3><?= $duLieuSua ? "Cập nhật lịch thi đấu" : "Thêm lịch thi đấu mới" ?></h3>

        <form method="POST" action="lich_thi_dau.php">

            <div class="form-grid">

                <div class="form-group">
                    <label>Mã lịch thi đấu *</label>
                    <input
                        type="text"
                        name="ma_lich"
                        placeholder="Ví dụ: LT01"
                        value="<?= e($duLieuSua["ma_lich"] ?? "") ?>"
                        <?= $duLieuSua ? "readonly" : "" ?>
                        required>
                </div>

                <div class="form-group">
                    <label>Môn thi *</label>
                    <select name="ma_mon" id="ma_mon" required>
                        <option value="">-- Chọn môn thi --</option>

                        <?php
                        $dsMon->data_seek(0);
                        while ($mon = $dsMon->fetch_assoc()):
                        ?>
                            <option
                                value="<?= e($mon["ma_mon"]) ?>"
                                <?= (($duLieuSua["ma_mon"] ?? "") === $mon["ma_mon"]) ? "selected" : "" ?>>
                                <?= e($mon["ten_mon"]) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Đội thi thứ nhất *</label>
                    <select name="doi_1" id="doi_1" required>
                        <option value="">-- Chọn đội thứ nhất --</option>

                        <?php
                        $dsDoi->data_seek(0);
                        while ($doi = $dsDoi->fetch_assoc()):
                        ?>
                            <option
                                value="<?= e($doi["ma_doi"]) ?>"
                                data-mon="<?= e($doi["ma_mon"]) ?>"
                                <?= (($duLieuSua["doi_1"] ?? "") === $doi["ma_doi"]) ? "selected" : "" ?>>
                                <?= e($doi["ten_doi"]) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Đội thi thứ hai *</label>
                    <select name="doi_2" id="doi_2" required>
                        <option value="">-- Chọn đội thứ hai --</option>

                        <?php
                        $dsDoi->data_seek(0);
                        while ($doi = $dsDoi->fetch_assoc()):
                        ?>
                            <option
                                value="<?= e($doi["ma_doi"]) ?>"
                                data-mon="<?= e($doi["ma_mon"]) ?>"
                                <?= (($duLieuSua["doi_2"] ?? "") === $doi["ma_doi"]) ? "selected" : "" ?>>
                                <?= e($doi["ten_doi"]) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Ngày thi đấu *</label>
                    <input
                        type="date"
                        name="ngay_thi"
                        value="<?= e($duLieuSua["ngay_thi"] ?? "") ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Giờ thi đấu *</label>
                    <input
                        type="time"
                        name="gio_thi"
                        value="<?= e($duLieuSua["gio_thi"] ?? "") ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Địa điểm thi đấu *</label>
                    <input
                        type="text"
                        name="dia_diem"
                        placeholder="Ví dụ: Sân vận động trường"
                        value="<?= e($duLieuSua["dia_diem"] ?? "") ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Trạng thái</label>
                    <select name="trang_thai">
                        <?php
                        $trangThaiHienTai = $duLieuSua["trang_thai"] ?? "Sắp diễn ra";
                        $cacTrangThai = [
                            "Sắp diễn ra",
                            "Đang diễn ra",
                            "Đã kết thúc",
                            "Đã hủy"
                        ];

                        foreach ($cacTrangThai as $tt):
                        ?>
                            <option
                                value="<?= e($tt) ?>"
                                <?= $trangThaiHienTai === $tt ? "selected" : "" ?>>
                                <?= e($tt) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>

            <div class="actions">
                <?php if ($duLieuSua): ?>
                    <button type="submit" name="hanh_dong" value="sua" class="btn-primary">
                        Cập nhật lịch
                    </button>

                    <a href="lich_thi_dau.php" class="btn btn-secondary">
                        Hủy sửa
                    </a>
                <?php else: ?>
                    <button type="submit" name="hanh_dong" value="them" class="btn-primary">
                        + Thêm lịch thi đấu
                    </button>
                <?php endif; ?>
            </div>

        </form>
    </section>

    <section class="content-box">
        <h3>Danh sách lịch thi đấu</h3>

        <form method="GET" class="search-form">
            <input
                type="text"
                name="timkiem"
                placeholder="Tìm theo mã lịch, môn thi hoặc tên đội..."
                value="<?= e($tuKhoa) ?>">

            <button type="submit" class="btn-primary">Tìm kiếm</button>

            <a href="lich_thi_dau.php" class="btn btn-secondary">Làm mới</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Mã lịch</th>
                        <th>Môn thi</th>
                        <th>Đội thi đấu</th>
                        <th>Ngày thi</th>
                        <th>Giờ thi</th>
                        <th>Địa điểm</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($dsLich && $dsLich->num_rows > 0): ?>

                        <?php while ($lich = $dsLich->fetch_assoc()): ?>

                            <tr>
                                <td><?= e($lich["ma_lich"]) ?></td>
                                <td><?= e($lich["ten_mon"]) ?></td>

                                <td>
                                    <?= e($lich["ten_doi_1"]) ?>
                                    <strong> - </strong>
                                    <?= e($lich["ten_doi_2"]) ?>
                                </td>

                                <td><?= e($lich["ngay_thi"]) ?></td>
                                <td><?= e(substr($lich["gio_thi"], 0, 5)) ?></td>
                                <td><?= e($lich["dia_diem"]) ?></td>

                                <td>
                                    <?php
                                    $classTrangThai = "waiting";

                                    if ($lich["trang_thai"] === "Đang diễn ra") {
                                        $classTrangThai = "playing";
                                    } elseif ($lich["trang_thai"] === "Đã kết thúc") {
                                        $classTrangThai = "finished";
                                    } elseif ($lich["trang_thai"] === "Đã hủy") {
                                        $classTrangThai = "cancelled";
                                    }
                                    ?>

                                    <span class="status <?= $classTrangThai ?>">
                                        <?= e($lich["trang_thai"]) ?>
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="lich_thi_dau.php?sua=<?= urlencode($lich["ma_lich"]) ?>"
                                        class="btn btn-edit">
                                        Sửa
                                    </a>

                                    <a
                                        href="lich_thi_dau.php?xoa=<?= urlencode($lich["ma_lich"]) ?>"
                                        class="btn btn-delete"
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa lịch thi đấu này không?')">
                                        Xóa
                                    </a>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="empty">
                                Chưa có lịch thi đấu nào.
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

<script>
// Chỉ hiển thị các đội thuộc môn thi đã chọn
const monThi = document.getElementById("ma_mon");
const doiMot = document.getElementById("doi_1");
const doiHai = document.getElementById("doi_2");

function locDoiTheoMon() {
    const maMon = monThi.value;

    [doiMot, doiHai].forEach(function(select) {
        Array.from(select.options).forEach(function(option, index) {
            if (index === 0) return;

            const dungMon = option.dataset.mon === maMon;
            option.hidden = maMon !== "" && !dungMon;
        });

        const luaChon = select.options[select.selectedIndex];

        if (luaChon && luaChon.hidden) {
            select.value = "";
        }
    });
}

monThi.addEventListener("change", locDoiTheoMon);
locDoiTheoMon();
</script>

</body>
</html>

<?php
$conn->close();
?>
