
<?php
require_once __DIR__ . "/../includes/kiemtra_admin.php";
require_once __DIR__ . "/../includes/ket_noi.php";

$thongBao = "";
$loi = "";

// Xử lý khi Admin cập nhật đăng ký
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $maDangKy = (int)($_POST["ma_dang_ky"] ?? 0);
    $trangThai = $_POST["trang_thai"] ?? "";

    $trangThaiHopLe = ["Cho duyet", "Da duyet", "Tu choi"];

    if ($maDangKy <= 0 || !in_array($trangThai, $trangThaiHopLe, true)) {
        $loi = "Thông tin cập nhật không hợp lệ.";
    } else {

        try {
            $conn->begin_transaction();

            // Khóa yêu cầu để tránh cập nhật đồng thời
            $sqlKiemTra = "SELECT MaDangKy
                           FROM DangKyGiai
                           WHERE MaDangKy = ?
                           FOR UPDATE";

            $stmt = $conn->prepare($sqlKiemTra);
            $stmt->bind_param("i", $maDangKy);
            $stmt->execute();
            $dangKy = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$dangKy) {
                throw new Exception("Không tìm thấy yêu cầu đăng ký.");
            }

            if ($trangThai === "Tu choi") {
                $sqlCapNhat = "UPDATE DangKyGiai
                               SET TrangThai = ?, MaDoi = NULL
                               WHERE MaDangKy = ?";
                $stmtCapNhat = $conn->prepare($sqlCapNhat);
                $stmtCapNhat->bind_param("si", $trangThai, $maDangKy);
            } else {
                $sqlCapNhat = "UPDATE DangKyGiai
                               SET TrangThai = ?
                               WHERE MaDangKy = ?";
                $stmtCapNhat = $conn->prepare($sqlCapNhat);
                $stmtCapNhat->bind_param("si", $trangThai, $maDangKy);
            }

            $stmtCapNhat->execute();
            $stmtCapNhat->close();

            $conn->commit();

            $thongBao = "Đã cập nhật yêu cầu đăng ký thành công.";

        } catch (Exception $e) {
            $conn->rollback();
            $loi = $e->getMessage();

        } catch (mysqli_sql_exception $e) {
            $conn->rollback();

            $loi = "Có lỗi xảy ra khi cập nhật dữ liệu.";
        }
    }
}

// Lấy danh sách đăng ký
$sqlDanhSach = "SELECT
                    dk.MaDangKy,
                    dk.NgayDangKy,
                    dk.TrangThai,
                    dk.MaDoi,
                    sv.MaSV,
                    sv.HoTen,
                    sv.Lop,
                    sv.Khoa,
                    sv.Email,
                    sv.SoDienThoai,
                    g.MaGiai,
                    g.TenGiai,
                    m.TenMon,
                    dt.TenDoi
                FROM DangKyGiai dk
                INNER JOIN SinhVien sv ON dk.MaSV = sv.MaSV
                INNER JOIN GiaiDau g ON dk.MaGiai = g.MaGiai
                INNER JOIN MonTheThao m ON g.MaMon = m.MaMon
                LEFT JOIN DoiThamGia dt ON dk.MaDoi = dt.MaDoi
                ORDER BY
                    CASE
                        WHEN dk.TrangThai = 'Cho duyet' THEN 1
                        WHEN dk.TrangThai = 'Da duyet' THEN 2
                        ELSE 3
                    END,
                    dk.NgayDangKy DESC";

$result = $conn->query($sqlDanhSach);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đăng ký giải | SportsHub</title>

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
        }

        .container {
            max-width: 1250px;
            margin: 35px auto;
            padding: 0 18px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            color: #2864d2;
            margin-bottom: 10px;
        }

        .header p {
            color: #68758a;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.05);
            margin-bottom: 22px;
        }

        .message {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .success {
            background: #e3f5e9;
            color: #176b35;
        }

        .error {
            background: #fff0f0;
            color: #c0392b;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th, td {
            padding: 13px 12px;
            border-bottom: 1px solid #e9edf4;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #f3f6fc;
            color: #43516a;
            white-space: nowrap;
        }

        td {
            font-size: 14px;
        }

        select {
            width: 100%;
            min-width: 130px;
            padding: 9px;
            border: 1px solid #d5dce8;
            border-radius: 7px;
            background: white;
        }

        .btn {
            border: none;
            background: #2864d2;
            color: white;
            padding: 10px 13px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn:hover {
            background: #1d4fae;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            white-space: nowrap;
        }

        .waiting {
            background: #fff3cd;
            color: #856404;
        }

        .approved {
            background: #d4edda;
            color: #155724;
        }

        .rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .action-form {
            min-width: 190px;
        }

        .action-form select {
            margin-bottom: 8px;
        }

        .action-form button {
            width: 100%;
        }

        .back {
            display: inline-block;
            color: #2864d2;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .back:hover {
            text-decoration: underline;
        }

        .empty {
            text-align: center;
            color: #68758a;
            padding: 25px;
        }
    </style>
</head>

<body>

<div class="container">

    <a class="back" href="index.php">← Quay lại trang quản trị</a>

    <div class="header">
        <h1>Quản lý đăng ký giải đấu</h1>
        <p>Sinh viên tự chọn hoặc tạo đội; Admin chỉ cần duyệt hoặc từ chối yêu cầu.</p>
    </div>

    <div class="card">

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

        <h2 style="margin-bottom: 18px;">Danh sách yêu cầu đăng ký</h2>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>Mã đăng ký</th>
                        <th>Thông tin sinh viên</th>
                        <th>Giải đấu</th>
                        <th>Ngày đăng ký</th>
                        <th>Đội tham gia</th>
                        <th>Trạng thái</th>
                        <th>Cập nhật</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($result->num_rows > 0): ?>

                    <?php while ($row = $result->fetch_assoc()): ?>

                        <?php
                        $classTrangThai = "waiting";

                        if ($row["TrangThai"] === "Da duyet") {
                            $classTrangThai = "approved";
                        } elseif ($row["TrangThai"] === "Tu choi") {
                            $classTrangThai = "rejected";
                        }
                        ?>

                        <tr>

                            <td>
                                <strong>#<?= e($row["MaDangKy"]) ?></strong>
                            </td>

                            <td>
                                <strong><?= e($row["HoTen"]) ?></strong><br>
                                Mã SV: <?= e($row["MaSV"]) ?><br>
                                Lớp: <?= e($row["Lop"]) ?><br>
                                Khoa: <?= e($row["Khoa"]) ?><br>
                                Email: <?= e($row["Email"] ?: "Chưa có") ?><br>
                                SĐT: <?= e($row["SoDienThoai"] ?: "Chưa có") ?>
                            </td>

                            <td>
                                <strong><?= e($row["TenGiai"]) ?></strong><br>
                                Môn: <?= e($row["TenMon"]) ?>
                            </td>

                            <td>
                                <?= e($row["NgayDangKy"]) ?>
                            </td>

                            <td>
                                <?= e($row["TenDoi"] ?: "Chưa chọn đội") ?>
                            </td>

                            <td>
                                <span class="status <?= e($classTrangThai) ?>">
                                    <?php
                                    if ($row["TrangThai"] === "Da duyet") {
                                        echo "Đã duyệt";
                                    } elseif ($row["TrangThai"] === "Tu choi") {
                                        echo "Từ chối";
                                    } else {
                                        echo "Chờ duyệt";
                                    }
                                    ?>
                                </span>
                            </td>

                            <td>

                                <form method="POST" class="action-form">

                                    <input type="hidden"
                                           name="ma_dang_ky"
                                           value="<?= e($row["MaDangKy"]) ?>">

                                    <select name="trang_thai" required>
                                        <option value="Cho duyet"
                                            <?= $row["TrangThai"] === "Cho duyet" ? "selected" : "" ?>>
                                            Chờ duyệt
                                        </option>

                                        <option value="Da duyet"
                                            <?= $row["TrangThai"] === "Da duyet" ? "selected" : "" ?>>
                                            Đã duyệt
                                        </option>

                                        <option value="Tu choi"
                                            <?= $row["TrangThai"] === "Tu choi" ? "selected" : "" ?>>
                                            Từ chối
                                        </option>
                                    </select>

                                    <button type="submit" class="btn">
                                        Lưu duyệt
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="empty">
                            Chưa có sinh viên nào đăng ký giải đấu.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

</div>

</body>
</html>
