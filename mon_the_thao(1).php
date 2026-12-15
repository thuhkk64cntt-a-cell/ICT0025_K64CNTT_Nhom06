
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
if (empty($_SESSION["csrf_mon"])) {
    $_SESSION["csrf_mon"] = bin2hex(random_bytes(32));
}

// =====================================
// XỬ LÝ THÊM, SỬA, XÓA MÔN THỂ THAO
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";
    $hanhDong = $_POST["hanh_dong"] ?? "";

    if (!hash_equals($_SESSION["csrf_mon"], $token)) {

        $loi = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";

    } elseif ($hanhDong === "them") {

        $tenMon = trim($_POST["ten_mon"] ?? "");
        $moTa = trim($_POST["mo_ta"] ?? "");

        if ($tenMon === "") {
            $loi = "Vui lòng nhập tên môn thể thao.";

        } elseif (mb_strlen($tenMon, "UTF-8") > 100) {
            $loi = "Tên môn thể thao không được vượt quá 100 ký tự.";

        } else {

            $moTa = ($moTa === "") ? null : $moTa;

            $stmt = $conn->prepare(
                "INSERT INTO MonTheThao (TenMon, MoTa)
                 VALUES (?, ?)"
            );

            $stmt->bind_param("ss", $tenMon, $moTa);

            if ($stmt->execute()) {
                $stmt->close();

                header("Location: mon_the_thao.php?thongbao=them");
                exit;

            } else {
                $loi = "Không thể thêm môn thể thao.";
                $stmt->close();
            }
        }

    } elseif ($hanhDong === "sua") {

        $maMon = (int)($_POST["ma_mon"] ?? 0);
        $tenMon = trim($_POST["ten_mon"] ?? "");
        $moTa = trim($_POST["mo_ta"] ?? "");

        if ($maMon <= 0 || $tenMon === "") {
            $loi = "Vui lòng nhập đầy đủ thông tin môn thể thao.";

        } elseif (mb_strlen($tenMon, "UTF-8") > 100) {
            $loi = "Tên môn thể thao không được vượt quá 100 ký tự.";

        } else {

            $moTa = ($moTa === "") ? null : $moTa;

            $stmt = $conn->prepare(
                "UPDATE MonTheThao
                 SET TenMon = ?, MoTa = ?
                 WHERE MaMon = ?"
            );

            $stmt->bind_param("ssi", $tenMon, $moTa, $maMon);

            if ($stmt->execute()) {
                $stmt->close();

                header("Location: mon_the_thao.php?thongbao=sua");
                exit;

            } else {
                $loi = "Không thể cập nhật môn thể thao.";
                $stmt->close();
            }
        }

    } elseif ($hanhDong === "xoa") {

        $maMon = (int)($_POST["ma_mon"] ?? 0);

        if ($maMon <= 0) {
            $loi = "Mã môn thể thao không hợp lệ.";

        } else {

            $stmt = $conn->prepare(
                "UPDATE MonTheThao
                 SET TrangThai = 0
                 WHERE MaMon = ? AND TrangThai = 1"
            );

            $stmt->bind_param("i", $maMon);
            $stmt->execute();

            if ($stmt->affected_rows === 1) {
                $stmt->close();

                header("Location: mon_the_thao.php?thongbao=xoa");
                exit;

            } else {
                $stmt->close();
                $loi = "Không tìm thấy môn thể thao đang hoạt động cần xóa.";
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
        $thongBao = "Thêm môn thể thao thành công!";

    } elseif ($_GET["thongbao"] === "sua") {
        $thongBao = "Cập nhật môn thể thao thành công!";

    } elseif ($_GET["thongbao"] === "xoa") {
        $thongBao = "Môn thể thao đã được chuyển sang trạng thái Đã xóa. Dữ liệu vẫn được giữ lại.";
    }
}

// =====================================
// LẤY MÔN THỂ THAO ĐỂ SỬA
// =====================================

$duLieuSua = null;

if (isset($_GET["sua"])) {

    $maSua = (int)$_GET["sua"];

    $stmtSua = $conn->prepare(
        "SELECT MaMon, TenMon, MoTa, TrangThai
         FROM MonTheThao
         WHERE MaMon = ? AND TrangThai = 1"
    );

    $stmtSua->bind_param("i", $maSua);
    $stmtSua->execute();

    $duLieuSua = $stmtSua->get_result()->fetch_assoc();
    $stmtSua->close();

    if (!$duLieuSua) {
        $loi = "Không tìm thấy môn thể thao cần sửa.";
    }
}

// =====================================
// TÌM KIẾM MÔN THỂ THAO
// =====================================

$tuKhoa = trim($_GET["timkiem"] ?? "");

if ($tuKhoa !== "") {

    $sql = "SELECT MaMon, TenMon, MoTa, TrangThai
            FROM MonTheThao
            WHERE TenMon LIKE ?
               OR CAST(MaMon AS CHAR) LIKE ?
            ORDER BY MaMon DESC";

    $stmtTim = $conn->prepare($sql);

    $tim = "%" . $tuKhoa . "%";

    $stmtTim->bind_param("ss", $tim, $tim);
    $stmtTim->execute();

    $dsMon = $stmtTim->get_result();

} else {

    $dsMon = $conn->query(
        "SELECT MaMon, TenMon, MoTa, TrangThai
         FROM MonTheThao
         ORDER BY MaMon DESC"
    );
}

// Đếm tổng số môn thể thao
$resultDem = $conn->query(
    "SELECT COUNT(*) AS tong FROM MonTheThao"
);

$tongMon = (int)$resultDem->fetch_assoc()["tong"];

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý môn thể thao | SportsHub</title>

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
            max-width: 1200px;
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

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            color: #34445a;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d8e0eb;
            border-radius: 7px;
            outline: none;
            font-family: Arial, sans-serif;
            font-size: 13px;
        }

        .form-group input {
            height: 43px;
        }

        .form-group textarea {
            min-height: 95px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus {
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
            margin-top: 18px;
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
            min-width: 720px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 11px;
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

        .description {
            max-width: 300px;
            color: #65758b;
            line-height: 1.5;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-active {
            color: #187341;
            background: #e4f5eb;
        }

        .status-deleted {
            color: #697586;
            background: #edf0f5;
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
            <h1>Quản lý môn thể thao</h1>
            <p>Thêm, cập nhật và quản lý danh sách các môn thể thao của giải đấu.</p>
        </div>

        <div class="total">
            Tổng số môn: <?= number_format($tongMon) ?>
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

    <!-- FORM THEM HOAC SUA MON -->
    <section class="card">

        <h3>
            <?= $duLieuSua ? "Cập nhật môn thể thao" : "Thêm môn thể thao mới" ?>
        </h3>

        <form method="POST" action="mon_the_thao.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION["csrf_mon"]) ?>">

            <input
                type="hidden"
                name="hanh_dong"
                value="<?= $duLieuSua ? "sua" : "them" ?>">

            <?php if ($duLieuSua): ?>
                <input
                    type="hidden"
                    name="ma_mon"
                    value="<?= e($duLieuSua["MaMon"]) ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Tên môn thể thao *</label>

                <input
                    type="text"
                    name="ten_mon"
                    maxlength="100"
                    placeholder="Ví dụ: Bóng đá, Bóng chuyền, Cầu lông..."
                    value="<?= e($duLieuSua["TenMon"] ?? "") ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Mô tả môn thể thao</label>

                <textarea
                    name="mo_ta"
                    placeholder="Nhập mô tả về môn thể thao..."><?= e($duLieuSua["MoTa"] ?? "") ?></textarea>
            </div>

            <div class="actions">

                <button type="submit" class="btn btn-primary">
                    <?= $duLieuSua ? "Lưu thay đổi" : "+ Thêm môn thể thao" ?>
                </button>

                <?php if ($duLieuSua): ?>
                    <a href="mon_the_thao.php" class="btn btn-secondary">
                        Hủy sửa
                    </a>
                <?php endif; ?>

            </div>

        </form>

    </section>

    <!-- DANH SACH MON THE THAO -->
    <section class="card">

        <h3>Danh sách môn thể thao</h3>

        <form method="GET" class="search-form">

            <input
                type="text"
                name="timkiem"
                placeholder="Tìm theo mã môn hoặc tên môn..."
                value="<?= e($tuKhoa) ?>">

            <button type="submit" class="btn btn-primary">
                Tìm kiếm
            </button>

            <a href="mon_the_thao.php" class="btn btn-secondary">
                Làm mới
            </a>

        </form>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Mã môn</th>
                        <th>Tên môn thể thao</th>
                        <th>Mô tả</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($dsMon && $dsMon->num_rows > 0): ?>

                        <?php while ($mon = $dsMon->fetch_assoc()): ?>

                            <tr>

                                <td>MT<?= e($mon["MaMon"]) ?></td>

                                <td>
                                    <strong><?= e($mon["TenMon"]) ?></strong>
                                </td>

                                <td class="description">
                                    <?= e($mon["MoTa"] ?: "Chưa có mô tả") ?>
                                </td>

                                <td>
                                    <span class="status <?= (int)$mon["TrangThai"] === 1 ? "status-active" : "status-deleted" ?>">
                                        <?= (int)$mon["TrangThai"] === 1 ? "Đang hoạt động" : "Đã xóa" ?>
                                    </span>
                                </td>

                                <td>

                                    <div class="action-buttons">

                                        <?php if ((int)$mon["TrangThai"] === 1): ?>
                                            <a
                                                href="mon_the_thao.php?sua=<?= urlencode($mon["MaMon"]) ?>"
                                                class="btn btn-edit">
                                                Sửa
                                            </a>

                                            <form
                                                method="POST"
                                                onsubmit="return confirm('Cậu có chắc chắn muốn chuyển môn này sang trạng thái Đã xóa không? Dữ liệu vẫn được giữ lại.');">

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e($_SESSION["csrf_mon"]) ?>">

                                                <input
                                                    type="hidden"
                                                    name="hanh_dong"
                                                    value="xoa">

                                                <input
                                                    type="hidden"
                                                    name="ma_mon"
                                                    value="<?= e($mon["MaMon"]) ?>">

                                                <button type="submit" class="btn btn-delete">
                                                    Xóa
                                                </button>

                                            </form>
                                        <?php else: ?>
                                            <span>Đã xóa</span>
                                        <?php endif; ?>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty">
                                Chưa có môn thể thao nào trong hệ thống.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="note">
            Mã môn được hệ thống tự động tăng. Khi xóa, môn thể thao chỉ được
            chuyển sang trạng thái Đã xóa; dữ liệu vẫn được giữ trong MySQL.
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
