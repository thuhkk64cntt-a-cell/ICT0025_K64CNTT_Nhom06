
<?php
// Kiểm tra quyền Admin
require_once __DIR__ . "/../includes/kiemtra_admin.php";

// Kết nối cơ sở dữ liệu
require_once __DIR__ . "/../includes/ket_noi.php";

// Hàm hiển thị dữ liệu an toàn
function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

// Kiểm tra định dạng ngày
function ngayHopLe($ngay) {
    $date = DateTime::createFromFormat("!Y-m-d", $ngay);
    return $date && $date->format("Y-m-d") === $ngay;
}

$thongBao = "";
$loi = "";

$cacTrangThai = [
    "Sap dien ra" => "Sắp diễn ra",
    "Dang dien ra" => "Đang diễn ra",
    "Ket thuc" => "Kết thúc"
];

// Tạo mã bảo vệ biểu mẫu
if (empty($_SESSION["csrf_giaidau"])) {
    $_SESSION["csrf_giaidau"] = bin2hex(random_bytes(32));
}

// =====================================
// XỬ LÝ THÊM, SỬA, XÓA GIẢI ĐẤU
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";
    $hanhDong = $_POST["hanh_dong"] ?? "";

    if (!hash_equals($_SESSION["csrf_giaidau"], $token)) {

        $loi = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";

    } elseif ($hanhDong === "them" || $hanhDong === "sua") {

        $maMon = (int)($_POST["ma_mon"] ?? 0);
        $tenGiai = trim($_POST["ten_giai"] ?? "");
        $ngayBatDau = trim($_POST["ngay_bat_dau"] ?? "");
        $ngayKetThuc = trim($_POST["ngay_ket_thuc"] ?? "");
        $diaDiem = trim($_POST["dia_diem"] ?? "");
        $trangThai = $_POST["trang_thai"] ?? "";

        if (
            $maMon <= 0 ||
            $tenGiai === "" ||
            $ngayBatDau === "" ||
            $ngayKetThuc === ""
        ) {
            $loi = "Vui lòng nhập đầy đủ các thông tin bắt buộc.";

        } elseif (mb_strlen($tenGiai, "UTF-8") > 150) {

            $loi = "Tên giải đấu không được vượt quá 150 ký tự.";

        } elseif (mb_strlen($diaDiem, "UTF-8") > 150) {

            $loi = "Địa điểm không được vượt quá 150 ký tự.";

        } elseif (
            !ngayHopLe($ngayBatDau) ||
            !ngayHopLe($ngayKetThuc)
        ) {

            $loi = "Ngày bắt đầu hoặc ngày kết thúc không hợp lệ.";

        } elseif ($ngayKetThuc < $ngayBatDau) {

            $loi = "Ngày kết thúc không được sớm hơn ngày bắt đầu.";

        } elseif (!array_key_exists($trangThai, $cacTrangThai)) {

            $loi = "Trạng thái giải đấu không hợp lệ.";

        } else {

            // Môn đã xóa chỉ được giữ nguyên trên giải đấu đang dùng môn đó.
            $stmtCheck = $conn->prepare(
                "SELECT MaMon, TrangThai
                 FROM MonTheThao
                 WHERE MaMon = ?"
            );

            $stmtCheck->bind_param("i", $maMon);
            $stmtCheck->execute();

            $monHopLe = $stmtCheck->get_result()->fetch_assoc();
            $stmtCheck->close();

            $monDaXoaHienTai = false;

            if (
                $hanhDong === "sua" &&
                $monHopLe &&
                (int)$monHopLe["TrangThai"] !== 1
            ) {
                $maGiaiHienTai = (int)($_POST["ma_giai"] ?? 0);
                $stmtGiai = $conn->prepare(
                    "SELECT MaGiai
                     FROM GiaiDau
                     WHERE MaGiai = ? AND MaMon = ?"
                );
                $stmtGiai->bind_param("ii", $maGiaiHienTai, $maMon);
                $stmtGiai->execute();
                $monDaXoaHienTai = (bool)$stmtGiai->get_result()->fetch_assoc();
                $stmtGiai->close();
            }

            if (
                !$monHopLe ||
                (
                    (int)$monHopLe["TrangThai"] !== 1 &&
                    !$monDaXoaHienTai
                )
            ) {

                $loi = "Môn thể thao không tồn tại hoặc đã bị xóa. Vui lòng chọn lại.";

            } else {

                $diaDiem = ($diaDiem === "") ? null : $diaDiem;

                try {

                    if ($hanhDong === "them") {

                        $sql = "INSERT INTO GiaiDau
                                (MaMon, TenGiai, NgayBatDau,
                                 NgayKetThuc, DiaDiem, TrangThai)
                                VALUES (?, ?, ?, ?, ?, ?)";

                        $stmt = $conn->prepare($sql);

                        $stmt->bind_param(
                            "isssss",
                            $maMon,
                            $tenGiai,
                            $ngayBatDau,
                            $ngayKetThuc,
                            $diaDiem,
                            $trangThai
                        );

                    } else {

                        $maGiai = (int)($_POST["ma_giai"] ?? 0);

                        if ($maGiai <= 0) {
                            throw new Exception("Mã giải đấu không hợp lệ.");
                        }

                        $sql = "UPDATE GiaiDau
                                SET MaMon = ?,
                                    TenGiai = ?,
                                    NgayBatDau = ?,
                                    NgayKetThuc = ?,
                                    DiaDiem = ?,
                                    TrangThai = ?
                                WHERE MaGiai = ?";

                        $stmt = $conn->prepare($sql);

                        $stmt->bind_param(
                            "isssssi",
                            $maMon,
                            $tenGiai,
                            $ngayBatDau,
                            $ngayKetThuc,
                            $diaDiem,
                            $trangThai,
                            $maGiai
                        );
                    }

                    $stmt->execute();
                    $stmt->close();

                    $loiHoacThongBao = $hanhDong === "them" ? "them" : "sua";

                    header(
                        "Location: giai_dau.php?thongbao=" . $loiHoacThongBao
                    );
                    exit;

                } catch (mysqli_sql_exception $ex) {

                    $loi = "Không thể lưu thông tin giải đấu. Vui lòng kiểm tra lại dữ liệu.";

                } catch (Exception $ex) {

                    $loi = $ex->getMessage();
                }
            }
        }

    } elseif ($hanhDong === "xoa") {

        $maGiai = (int)($_POST["ma_giai"] ?? 0);

        if ($maGiai <= 0) {

            $loi = "Mã giải đấu không hợp lệ.";

        } else {

            try {

                $stmt = $conn->prepare(
                    "DELETE FROM GiaiDau WHERE MaGiai = ?"
                );

                $stmt->bind_param("i", $maGiai);
                $stmt->execute();

                if ($stmt->affected_rows > 0) {
                    $stmt->close();

                    header("Location: giai_dau.php?thongbao=xoa");
                    exit;
                }

                $stmt->close();
                $loi = "Không tìm thấy giải đấu cần xóa.";

            } catch (mysqli_sql_exception $ex) {

                $loi = "Không thể xóa giải đấu vì giải đã có đội tham gia, đăng ký hoặc trận đấu liên quan.";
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
        $thongBao = "Thêm giải đấu thành công!";

    } elseif ($_GET["thongbao"] === "sua") {
        $thongBao = "Cập nhật giải đấu thành công!";

    } elseif ($_GET["thongbao"] === "xoa") {
        $thongBao = "Xóa giải đấu thành công!";
    }
}

// =====================================
// LẤY DỮ LIỆU GIẢI ĐẤU ĐỂ SỬA
// =====================================

$duLieuSua = null;

if (isset($_GET["sua"])) {

    $maSua = (int)$_GET["sua"];

    $stmtSua = $conn->prepare(
        "SELECT * FROM GiaiDau WHERE MaGiai = ?"
    );

    $stmtSua->bind_param("i", $maSua);
    $stmtSua->execute();

    $duLieuSua = $stmtSua->get_result()->fetch_assoc();
    $stmtSua->close();

    if (!$duLieuSua) {
        $loi = "Không tìm thấy giải đấu cần sửa.";
    }
}

// =====================================
// LẤY DANH SÁCH MÔN THỂ THAO
// =====================================

if ($duLieuSua) {
    $dsMon = $conn->prepare(
        "SELECT MaMon, TenMon, TrangThai
         FROM MonTheThao
         WHERE TrangThai = 1 OR MaMon = ?
         ORDER BY TenMon"
    );
    $dsMon->bind_param("i", $duLieuSua["MaMon"]);
    $dsMon->execute();
    $dsMon = $dsMon->get_result();
} else {
    $dsMon = $conn->query(
        "SELECT MaMon, TenMon, TrangThai
         FROM MonTheThao
         WHERE TrangThai = 1
         ORDER BY TenMon"
    );
}

// =====================================
// TÌM KIẾM GIẢI ĐẤU
// =====================================

$tuKhoa = trim($_GET["timkiem"] ?? "");

$sql = "SELECT gd.*,
               mt.TenMon
        FROM GiaiDau gd
        INNER JOIN MonTheThao mt
            ON gd.MaMon = mt.MaMon";

if ($tuKhoa !== "") {

    $sql .= " WHERE gd.TenGiai LIKE ?
              OR mt.TenMon LIKE ?
              OR gd.DiaDiem LIKE ?
              OR CAST(gd.MaGiai AS CHAR) LIKE ?";

    $sql .= " ORDER BY gd.MaGiai DESC";

    $stmtTim = $conn->prepare($sql);

    $tim = "%" . $tuKhoa . "%";

    $stmtTim->bind_param(
        "ssss",
        $tim,
        $tim,
        $tim,
        $tim
    );

    $stmtTim->execute();
    $dsGiai = $stmtTim->get_result();

} else {

    $sql .= " ORDER BY gd.MaGiai DESC";
    $dsGiai = $conn->query($sql);
}

// Đếm tổng số giải đấu
$resultDem = $conn->query(
    "SELECT COUNT(*) AS tong FROM GiaiDau"
);

$tongGiai = (int)$resultDem->fetch_assoc()["tong"];

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý giải đấu | SportsHub</title>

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
            align-items: center;
            justify-content: space-between;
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
            align-items: center;
            justify-content: space-between;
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
            border-radius: 9px;
            background: #eaf1ff;
            color: #1557d5;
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

        .form-group {
            margin-bottom: 3px;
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
            min-width: 950px;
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

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 11px;
            white-space: nowrap;
        }

        .status-upcoming {
            background: #eaf1ff;
            color: #2459ad;
        }

        .status-ongoing {
            background: #fff1d5;
            color: #946200;
        }

        .status-finished {
            background: #e4f5eb;
            color: #187341;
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
            margin-top: 12px;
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
            <h1>Quản lý giải đấu</h1>
            <p>Quản lý thông tin, môn thể thao, thời gian và địa điểm tổ chức các giải đấu.</p>
        </div>

        <div class="total">
            Tổng số giải: <?= number_format($tongGiai) ?>
        </div>

    </section>

    <?php if ($thongBao !== ""): ?>
        <div class="message success"><?= e($thongBao) ?></div>
    <?php endif; ?>

    <?php if ($loi !== ""): ?>
        <div class="message error"><?= e($loi) ?></div>
    <?php endif; ?>

    <!-- FORM THEM VA SUA GIAI DAU -->
    <section class="card">

        <h3>
            <?= $duLieuSua ? "Cập nhật thông tin giải đấu" : "Thêm giải đấu mới" ?>
        </h3>

        <?php if (!$dsMon || $dsMon->num_rows === 0): ?>

            <div class="message error">
                Chưa có môn thể thao nào. Cậu hãy thêm môn thể thao trước khi tạo giải đấu.
            </div>

            <a href="mon_the_thao.php" class="btn btn-primary">
                Đi đến quản lý môn thể thao
            </a>

        <?php else: ?>

            <form method="POST" action="giai_dau.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION["csrf_giaidau"]) ?>">

                <input
                    type="hidden"
                    name="hanh_dong"
                    value="<?= $duLieuSua ? "sua" : "them" ?>">

                <?php if ($duLieuSua): ?>
                    <input
                        type="hidden"
                        name="ma_giai"
                        value="<?= e($duLieuSua["MaGiai"]) ?>">
                <?php endif; ?>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Môn thể thao *</label>

                        <select name="ma_mon" required>

                            <option value="">-- Chọn môn thể thao --</option>

                            <?php
                            $dsMon->data_seek(0);

                            while ($mon = $dsMon->fetch_assoc()):
                            ?>

                                <option
                                    value="<?= e($mon["MaMon"]) ?>"
                                    <?= ((int)($duLieuSua["MaMon"] ?? 0) === (int)$mon["MaMon"]) ? "selected" : "" ?>>

                                    <?= e($mon["TenMon"]) ?>
                                    <?= (int)$mon["TrangThai"] === 1 ? "" : " (Đã xóa)" ?>

                                </option>

                            <?php endwhile; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tên giải đấu *</label>

                        <input
                            type="text"
                            name="ten_giai"
                            maxlength="150"
                            placeholder="Ví dụ: Giải bóng đá sinh viên 2026"
                            value="<?= e($duLieuSua["TenGiai"] ?? "") ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Ngày bắt đầu *</label>

                        <input
                            type="date"
                            name="ngay_bat_dau"
                            value="<?= e($duLieuSua["NgayBatDau"] ?? "") ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Ngày kết thúc *</label>

                        <input
                            type="date"
                            name="ngay_ket_thuc"
                            value="<?= e($duLieuSua["NgayKetThuc"] ?? "") ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Địa điểm tổ chức</label>

                        <input
                            type="text"
                            name="dia_diem"
                            maxlength="150"
                            placeholder="Ví dụ: Sân vận động trường"
                            value="<?= e($duLieuSua["DiaDiem"] ?? "") ?>">
                    </div>

                    <div class="form-group">
                        <label>Trạng thái giải đấu *</label>

                        <select name="trang_thai" required>

                            <?php
                            $trangThaiHienTai = $duLieuSua["TrangThai"] ?? "Sap dien ra";

                            foreach ($cacTrangThai as $giaTri => $tenHienThi):
                            ?>

                                <option
                                    value="<?= e($giaTri) ?>"
                                    <?= $trangThaiHienTai === $giaTri ? "selected" : "" ?>>

                                    <?= e($tenHienThi) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                </div>

                <div class="actions">

                    <button type="submit" class="btn btn-primary">
                        <?= $duLieuSua ? "Lưu thay đổi" : "+ Thêm giải đấu" ?>
                    </button>

                    <?php if ($duLieuSua): ?>

                        <a href="giai_dau.php" class="btn btn-secondary">
                            Hủy sửa
                        </a>

                    <?php endif; ?>

                </div>

            </form>

        <?php endif; ?>

        <p class="note">
            Mã giải đấu được hệ thống tự động tăng. Ngày kết thúc không được sớm hơn ngày bắt đầu.
        </p>

    </section>

    <!-- DANH SACH GIAI DAU -->
    <section class="card">

        <h3>Danh sách giải đấu</h3>

        <form method="GET" class="search-form">

            <input
                type="text"
                name="timkiem"
                placeholder="Tìm theo mã giải, tên giải, môn thể thao hoặc địa điểm..."
                value="<?= e($tuKhoa) ?>">

            <button type="submit" class="btn btn-primary">
                Tìm kiếm
            </button>

            <a href="giai_dau.php" class="btn btn-secondary">
                Làm mới
            </a>

        </form>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Mã giải</th>
                        <th>Tên giải đấu</th>
                        <th>Môn thể thao</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th>Địa điểm</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($dsGiai && $dsGiai->num_rows > 0): ?>

                        <?php while ($giai = $dsGiai->fetch_assoc()): ?>

                            <tr>

                                <td>GD<?= e($giai["MaGiai"]) ?></td>

                                <td>
                                    <strong><?= e($giai["TenGiai"]) ?></strong>
                                </td>

                                <td><?= e($giai["TenMon"]) ?></td>

                                <td>
                                    <?= date("d/m/Y", strtotime($giai["NgayBatDau"])) ?>
                                </td>

                                <td>
                                    <?= date("d/m/Y", strtotime($giai["NgayKetThuc"])) ?>
                                </td>

                                <td>
                                    <?= e($giai["DiaDiem"] ?: "Chưa cập nhật") ?>
                                </td>

                                <td>

                                    <?php
                                    $trangThai = $giai["TrangThai"] ?? "";
                                    $tenTrangThai = $cacTrangThai[$trangThai] ?? $trangThai;
                                    $classTrangThai = "status-upcoming";

                                    if ($trangThai === "Dang dien ra") {
                                        $classTrangThai = "status-ongoing";
                                    } elseif ($trangThai === "Ket thuc") {
                                        $classTrangThai = "status-finished";
                                    }
                                    ?>

                                    <span class="status <?= $classTrangThai ?>">
                                        <?= e($tenTrangThai) ?>
                                    </span>

                                </td>

                                <td>

                                    <div class="action-buttons">

                                        <a
                                            href="giai_dau.php?sua=<?= urlencode($giai["MaGiai"]) ?>"
                                            class="btn btn-edit">
                                            Sửa
                                        </a>

                                        <form
                                            method="POST"
                                            onsubmit="return confirm('Cậu có chắc chắn muốn xóa giải đấu này không?');">

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e($_SESSION["csrf_giaidau"]) ?>">

                                            <input
                                                type="hidden"
                                                name="hanh_dong"
                                                value="xoa">

                                            <input
                                                type="hidden"
                                                name="ma_giai"
                                                value="<?= e($giai["MaGiai"]) ?>">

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
                                Chưa có giải đấu nào trong hệ thống.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="note">
            Không thể xóa giải đấu khi đã có đội tham gia, đăng ký sinh viên hoặc trận đấu liên quan.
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
