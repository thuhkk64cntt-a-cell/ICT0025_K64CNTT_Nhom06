
<?php
// Kiểm tra quyền Admin
require_once __DIR__ . "/../includes/kiemtra_admin.php";

// Kết nối cơ sở dữ liệu
require_once __DIR__ . "/../includes/ket_noi.php";

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

function ngayHopLe($ngay) {
    if ($ngay === "") {
        return true;
    }

    $date = DateTime::createFromFormat("!Y-m-d", $ngay);
    return $date && $date->format("Y-m-d") === $ngay;
}

$thongBao = "";
$loi = "";

// Tạo mã bảo vệ biểu mẫu
if (empty($_SESSION["csrf_doi"])) {
    $_SESSION["csrf_doi"] = bin2hex(random_bytes(32));
}

// =====================================
// XỬ LÝ THÊM, SỬA, XÓA ĐỘI THAM GIA
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";
    $hanhDong = $_POST["hanh_dong"] ?? "";

    if (!hash_equals($_SESSION["csrf_doi"], $token)) {

        $loi = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";

    } elseif ($hanhDong === "them" || $hanhDong === "sua") {

        $maGiai = (int)($_POST["ma_giai"] ?? 0);
        $tenDoi = trim($_POST["ten_doi"] ?? "");
        $tenLop = trim($_POST["ten_lop"] ?? "");
        $ngayThanhLap = trim($_POST["ngay_thanh_lap"] ?? "");

        if ($maGiai <= 0 || $tenDoi === "") {
            $loi = "Vui lòng chọn giải đấu và nhập tên đội.";

        } elseif (mb_strlen($tenDoi, "UTF-8") > 100) {
            $loi = "Tên đội không được vượt quá 100 ký tự.";

        } elseif (mb_strlen($tenLop, "UTF-8") > 50) {
            $loi = "Tên lớp không được vượt quá 50 ký tự.";

        } elseif (!ngayHopLe($ngayThanhLap)) {
            $loi = "Ngày thành lập không hợp lệ.";

        } else {

            // Kiểm tra giải đấu có tồn tại không
            $stmtCheck = $conn->prepare(
                "SELECT MaGiai FROM GiaiDau WHERE MaGiai = ?"
            );

            $stmtCheck->bind_param("i", $maGiai);
            $stmtCheck->execute();

            $giaiHopLe = $stmtCheck->get_result()->fetch_assoc();
            $stmtCheck->close();

            if (!$giaiHopLe) {

                $loi = "Giải đấu không tồn tại. Vui lòng chọn lại.";

            } else {

                $tenLop = ($tenLop === "") ? null : $tenLop;
                $ngayThanhLap = ($ngayThanhLap === "")
                    ? null
                    : $ngayThanhLap;

                try {

                    if ($hanhDong === "them") {

                        $sql = "INSERT INTO DoiThamGia
                                (MaGiai, TenDoi, TenLop, NgayThanhLap)
                                VALUES (?, ?, ?, ?)";

                        $stmt = $conn->prepare($sql);

                        $stmt->bind_param(
                            "isss",
                            $maGiai,
                            $tenDoi,
                            $tenLop,
                            $ngayThanhLap
                        );

                    } else {

                        $maDoi = (int)($_POST["ma_doi"] ?? 0);

                        if ($maDoi <= 0) {
                            $loi = "Mã đội không hợp lệ.";
                        } else {

                            $sql = "UPDATE DoiThamGia
                                    SET MaGiai = ?,
                                        TenDoi = ?,
                                        TenLop = ?,
                                        NgayThanhLap = ?
                                    WHERE MaDoi = ?";

                            $stmt = $conn->prepare($sql);

                            $stmt->bind_param(
                                "isssi",
                                $maGiai,
                                $tenDoi,
                                $tenLop,
                                $ngayThanhLap,
                                $maDoi
                            );
                        }
                    }

                    if (isset($stmt)) {

                        $stmt->execute();
                        $stmt->close();

                        $loaiThongBao = ($hanhDong === "them")
                            ? "them"
                            : "sua";

                        header(
                            "Location: doi_tham_gia.php?thongbao=" . $loaiThongBao
                        );
                        exit;
                    }

                } catch (mysqli_sql_exception $ex) {

                    $loi = "Không thể lưu thông tin đội tham gia. Vui lòng kiểm tra lại dữ liệu.";
                }
            }
        }

    } elseif ($hanhDong === "xoa") {

        $maDoi = (int)($_POST["ma_doi"] ?? 0);

        if ($maDoi <= 0) {

            $loi = "Mã đội không hợp lệ.";

        } else {

            try {

                $stmt = $conn->prepare(
                    "DELETE FROM DoiThamGia WHERE MaDoi = ?"
                );

                $stmt->bind_param("i", $maDoi);
                $stmt->execute();

                if ($stmt->affected_rows > 0) {

                    $stmt->close();

                    header("Location: doi_tham_gia.php?thongbao=xoa");
                    exit;
                }

                $stmt->close();
                $loi = "Không tìm thấy đội cần xóa.";

            } catch (mysqli_sql_exception $ex) {

                $loi = "Không thể xóa đội vì đã có đăng ký hoặc trận đấu liên quan.";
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
        $thongBao = "Thêm đội tham gia thành công!";

    } elseif ($_GET["thongbao"] === "sua") {
        $thongBao = "Cập nhật đội tham gia thành công!";

    } elseif ($_GET["thongbao"] === "xoa") {
        $thongBao = "Xóa đội tham gia thành công!";
    }
}

// =====================================
// LẤY DỮ LIỆU ĐỘI ĐỂ SỬA
// =====================================

$duLieuSua = null;

if (isset($_GET["sua"])) {

    $maSua = (int)$_GET["sua"];

    $stmtSua = $conn->prepare(
        "SELECT * FROM DoiThamGia WHERE MaDoi = ?"
    );

    $stmtSua->bind_param("i", $maSua);
    $stmtSua->execute();

    $duLieuSua = $stmtSua->get_result()->fetch_assoc();
    $stmtSua->close();

    if (!$duLieuSua) {
        $loi = "Không tìm thấy đội cần sửa.";
    }
}

// =====================================
// LẤY DANH SÁCH GIẢI ĐẤU
// =====================================

$dsGiai = $conn->query(
    "SELECT gd.MaGiai, gd.TenGiai, mt.TenMon
     FROM GiaiDau gd
     INNER JOIN MonTheThao mt ON gd.MaMon = mt.MaMon
     ORDER BY gd.NgayBatDau DESC"
);

// =====================================
// TÌM KIẾM ĐỘI THAM GIA
// =====================================

$tuKhoa = trim($_GET["timkiem"] ?? "");

$sql = "SELECT
            d.MaDoi,
            d.MaGiai,
            d.TenDoi,
            d.TenLop,
            d.NgayThanhLap,
            gd.TenGiai,
            mt.TenMon
        FROM DoiThamGia d
        INNER JOIN GiaiDau gd ON d.MaGiai = gd.MaGiai
        INNER JOIN MonTheThao mt ON gd.MaMon = mt.MaMon";

if ($tuKhoa !== "") {

    $sql .= " WHERE d.TenDoi LIKE ?
              OR d.TenLop LIKE ?
              OR gd.TenGiai LIKE ?
              OR mt.TenMon LIKE ?
              OR CAST(d.MaDoi AS CHAR) LIKE ?";

    $sql .= " ORDER BY d.MaDoi DESC";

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
    $dsDoi = $stmtTim->get_result();

} else {

    $sql .= " ORDER BY d.MaDoi DESC";
    $dsDoi = $conn->query($sql);
}

// Đếm tổng số đội
$resultDem = $conn->query(
    "SELECT COUNT(*) AS tong FROM DoiThamGia"
);

$tongDoi = (int)$resultDem->fetch_assoc()["tong"];

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý đội tham gia | SportsHub</title>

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
            line-height: 1.6;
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
            background: white;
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
            min-width: 900px;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px 10px;
            border-bottom: 1px solid #edf0f5;
            text-align: left;
            font-size: 12px;
            vertical-align: middle;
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

        .note {
            color: #7a8798;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 13px;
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
            <h1>Quản lý đội tham gia</h1>
            <p>Quản lý các đội đăng ký tham gia từng giải thể thao sinh viên.</p>
        </div>

        <div class="total">
            Tổng số đội: <?= number_format($tongDoi) ?>
        </div>

    </section>

    <?php if ($thongBao !== ""): ?>
        <div class="message success"><?= e($thongBao) ?></div>
    <?php endif; ?>

    <?php if ($loi !== ""): ?>
        <div class="message error"><?= e($loi) ?></div>
    <?php endif; ?>

    <!-- FORM THEM VA SUA DOI -->
    <section class="card">

        <h3>
            <?= $duLieuSua ? "Cập nhật thông tin đội" : "Thêm đội tham gia mới" ?>
        </h3>

        <?php if (!$dsGiai || $dsGiai->num_rows === 0): ?>

            <div class="message error">
                Chưa có giải đấu nào. Cậu cần tạo giải đấu trước khi thêm đội.
            </div>

            <a href="giai_dau.php" class="btn btn-primary">
                Đi đến quản lý giải đấu
            </a>

        <?php else: ?>

            <form method="POST" action="doi_tham_gia.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION["csrf_doi"]) ?>">

                <input
                    type="hidden"
                    name="hanh_dong"
                    value="<?= $duLieuSua ? "sua" : "them" ?>">

                <?php if ($duLieuSua): ?>
                    <input
                        type="hidden"
                        name="ma_doi"
                        value="<?= e($duLieuSua["MaDoi"]) ?>">
                <?php endif; ?>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Giải đấu *</label>

                        <select name="ma_giai" required>

                            <option value="">-- Chọn giải đấu --</option>

                            <?php
                            $dsGiai->data_seek(0);

                            while ($giai = $dsGiai->fetch_assoc()):
                            ?>

                                <option
                                    value="<?= e($giai["MaGiai"]) ?>"
                                    <?= ((int)($duLieuSua["MaGiai"] ?? 0) === (int)$giai["MaGiai"]) ? "selected" : "" ?>>

                                    <?= e($giai["TenGiai"]) ?>
                                    - <?= e($giai["TenMon"]) ?>

                                </option>

                            <?php endwhile; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tên đội *</label>

                        <input
                            type="text"
                            name="ten_doi"
                            maxlength="100"
                            placeholder="Ví dụ: CNTT K64 A"
                            value="<?= e($duLieuSua["TenDoi"] ?? "") ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Lớp hoặc đơn vị đại diện</label>

                        <input
                            type="text"
                            name="ten_lop"
                            maxlength="50"
                            placeholder="Ví dụ: K64 CNTT A"
                            value="<?= e($duLieuSua["TenLop"] ?? "") ?>">
                    </div>

                    <div class="form-group">
                        <label>Ngày thành lập đội</label>

                        <input
                            type="date"
                            name="ngay_thanh_lap"
                            value="<?= e($duLieuSua["NgayThanhLap"] ?? "") ?>">
                    </div>

                </div>

                <div class="actions">

                    <button type="submit" class="btn btn-primary">
                        <?= $duLieuSua ? "Lưu thay đổi" : "+ Thêm đội tham gia" ?>
                    </button>

                    <?php if ($duLieuSua): ?>
                        <a href="doi_tham_gia.php" class="btn btn-secondary">
                            Hủy sửa
                        </a>
                    <?php endif; ?>

                </div>

            </form>

        <?php endif; ?>

        <p class="note">
            Mã đội được hệ thống tự động tăng. Mỗi đội thuộc một giải đấu cụ thể.
        </p>

    </section>

    <!-- DANH SACH DOI -->
    <section class="card">

        <h3>Danh sách đội tham gia</h3>

        <form method="GET" class="search-form">

            <input
                type="text"
                name="timkiem"
                placeholder="Tìm theo mã đội, tên đội, lớp hoặc giải đấu..."
                value="<?= e($tuKhoa) ?>">

            <button type="submit" class="btn btn-primary">
                Tìm kiếm
            </button>

            <a href="doi_tham_gia.php" class="btn btn-secondary">
                Làm mới
            </a>

        </form>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Mã đội</th>
                        <th>Tên đội</th>
                        <th>Giải đấu</th>
                        <th>Môn thể thao</th>
                        <th>Lớp / Đơn vị</th>
                        <th>Ngày thành lập</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($dsDoi && $dsDoi->num_rows > 0): ?>

                        <?php while ($doi = $dsDoi->fetch_assoc()): ?>

                            <tr>

                                <td>Đ<?= e($doi["MaDoi"]) ?></td>

                                <td>
                                    <strong><?= e($doi["TenDoi"]) ?></strong>
                                </td>

                                <td><?= e($doi["TenGiai"]) ?></td>

                                <td><?= e($doi["TenMon"]) ?></td>

                                <td><?= e($doi["TenLop"] ?: "Chưa cập nhật") ?></td>

                                <td>
                                    <?= $doi["NgayThanhLap"]
                                        ? date("d/m/Y", strtotime($doi["NgayThanhLap"]))
                                        : "Chưa cập nhật" ?>
                                </td>

                                <td>

                                    <div class="action-buttons">

                                        <a
                                            href="doi_tham_gia.php?sua=<?= urlencode($doi["MaDoi"]) ?>"
                                            class="btn btn-edit">
                                            Sửa
                                        </a>

                                        <form
                                            method="POST"
                                            onsubmit="return confirm('Cậu có chắc muốn xóa đội này không?');">

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e($_SESSION["csrf_doi"]) ?>">

                                            <input
                                                type="hidden"
                                                name="hanh_dong"
                                                value="xoa">

                                            <input
                                                type="hidden"
                                                name="ma_doi"
                                                value="<?= e($doi["MaDoi"]) ?>">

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
                            <td colspan="7" class="empty">
                                Chưa có đội tham gia nào trong hệ thống.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="note">
            Không thể xóa đội đã được sử dụng trong đăng ký giải hoặc trận đấu.
            Hệ thống giữ nguyên dữ liệu liên quan để đảm bảo tính toàn vẹn.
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
