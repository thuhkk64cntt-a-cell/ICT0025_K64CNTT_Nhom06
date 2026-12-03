
<?php
require_once __DIR__ . "/../includes/kiemtra_admin.php";
require_once __DIR__ . "/../includes/ket_noi.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if (empty($_SESSION["csrf_ket_qua"])) {
    $_SESSION["csrf_ket_qua"] = bin2hex(random_bytes(32));
}

$loi = "";
$thongBao = "";

$trangThaiHopLe = [
    "Chua dien ra",
    "Dang dien ra",
    "Da ket thuc"
];

/* XỬ LÝ CẬP NHẬT KẾT QUẢ */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf"]) ||
        !hash_equals($_SESSION["csrf_ket_qua"], $_POST["csrf"])
    ) {
        $loi = "Yêu cầu không hợp lệ. Cậu hãy tải lại trang.";
    } else {

        $maTran = (int)($_POST["ma_tran"] ?? 0);
        $diem1Nhap = trim($_POST["diem_doi1"] ?? "");
        $diem2Nhap = trim($_POST["diem_doi2"] ?? "");
        $trangThai = $_POST["trang_thai"] ?? "";

        $diem1 = null;
        $diem2 = null;

        if ($maTran <= 0) {
            $loi = "Mã trận đấu không hợp lệ.";
        } elseif (!in_array($trangThai, $trangThaiHopLe, true)) {
            $loi = "Trạng thái trận đấu không hợp lệ.";
        }

        /* Kiểm tra điểm đội 1 */
        if (!$loi && $diem1Nhap !== "") {
            if (!ctype_digit($diem1Nhap)) {
                $loi = "Điểm đội 1 phải là số nguyên không âm.";
            } else {
                $diem1 = (int)$diem1Nhap;
            }
        }

        /* Kiểm tra điểm đội 2 */
        if (!$loi && $diem2Nhap !== "") {
            if (!ctype_digit($diem2Nhap)) {
                $loi = "Điểm đội 2 phải là số nguyên không âm.";
            } else {
                $diem2 = (int)$diem2Nhap;
            }
        }

        /* Hai đội phải có đủ điểm hoặc cùng để trống */
        if (!$loi && (($diem1 === null) !== ($diem2 === null))) {
            $loi = "Cậu cần nhập điểm cho cả hai đội hoặc để trống cả hai.";
        }

        /* Trận đã kết thúc phải có kết quả */
        if (
            !$loi &&
            $trangThai === "Da ket thuc" &&
            ($diem1 === null || $diem2 === null)
        ) {
            $loi = "Trận đấu đã kết thúc cần có đầy đủ tỷ số.";
        }

        if (!$loi) {
            try {
                /* Kiểm tra trận đấu có tồn tại */
                $stmt = $conn->prepare(
                    "SELECT MaTran FROM TranDau WHERE MaTran = ?"
                );
                $stmt->bind_param("i", $maTran);
                $stmt->execute();

                $tranTonTai = $stmt->get_result()->fetch_assoc();

                if (!$tranTonTai) {
                    $loi = "Không tìm thấy trận đấu cần cập nhật.";
                } else {

                    /* Cập nhật tỷ số và trạng thái */
                    $stmt = $conn->prepare(
                        "UPDATE TranDau
                         SET DiemDoi1 = ?,
                             DiemDoi2 = ?,
                             TrangThai = ?
                         WHERE MaTran = ?"
                    );

                    $stmt->bind_param(
                        "iisi",
                        $diem1,
                        $diem2,
                        $trangThai,
                        $maTran
                    );

                    $stmt->execute();

                    header("Location: ket_qua.php?thanh_cong=1");
                    exit;
                }

            } catch (mysqli_sql_exception $ex) {
                $loi = "Không thể cập nhật kết quả. Cậu hãy thử lại.";
            }
        }
    }
}

/* Thông báo sau khi cập nhật */
if (isset($_GET["thanh_cong"])) {
    $thongBao = "Cập nhật kết quả trận đấu thành công!";
}

/* TÌM KIẾM TRẬN ĐẤU */
$tuKhoa = trim($_GET["tim"] ?? "");

$sql = "SELECT
            t.MaTran,
            t.ThoiGian,
            t.DiemDoi1,
            t.DiemDoi2,
            t.TrangThai,
            g.TenGiai,
            d1.TenDoi AS TenDoi1,
            d2.TenDoi AS TenDoi2
        FROM TranDau t
        JOIN GiaiDau g ON t.MaGiai = g.MaGiai
        JOIN DoiThamGia d1 ON t.MaDoi1 = d1.MaDoi
        JOIN DoiThamGia d2 ON t.MaDoi2 = d2.MaDoi";

if ($tuKhoa !== "") {
    $sql .= " WHERE g.TenGiai LIKE ?
              OR d1.TenDoi LIKE ?
              OR d2.TenDoi LIKE ?";
}

$sql .= " ORDER BY t.ThoiGian DESC";

$stmt = $conn->prepare($sql);

if ($tuKhoa !== "") {
    $timKiem = "%" . $tuKhoa . "%";
    $stmt->bind_param("sss", $timKiem, $timKiem, $timKiem);
}

$stmt->execute();
$dsTran = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý kết quả thi đấu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            color: #263247;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 22px;
            margin-bottom: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        h2 {
            margin-top: 0;
            color: #1d4f91;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2864d2;
            text-decoration: none;
        }

        .success, .error {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .success {
            color: #176b35;
            background: #e4f7e9;
        }

        .error {
            color: #a32121;
            background: #ffe8e8;
        }

        .search {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }

        input, select {
            padding: 9px;
            border: 1px solid #ccd3df;
            border-radius: 6px;
        }

        .search input {
            width: 320px;
        }

        button, .btn {
            display: inline-block;
            padding: 9px 14px;
            border: none;
            border-radius: 6px;
            color: white;
            background: #2864d2;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-gray {
            background: #687386;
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
            padding: 12px;
            border-bottom: 1px solid #e5e8ee;
            text-align: left;
        }

        th {
            background: #edf2fa;
        }

        .score-form {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .score-form input {
            width: 65px;
        }

        .score-form select {
            max-width: 150px;
        }

        .score {
            font-weight: bold;
            color: #1d4f91;
        }

        @media (max-width: 650px) {
            body {
                padding: 12px;
            }

            .search {
                flex-wrap: wrap;
            }

            .search input {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="index.php" class="back">
        ← Quay lại trang quản lý
    </a>

    <div class="card">
        <h2>Quản lý kết quả thi đấu</h2>

        <p>
            Xem và cập nhật tỷ số, trạng thái các trận đấu trong giải.
        </p>

        <?php if ($thongBao !== ""): ?>
            <div class="success"><?= e($thongBao) ?></div>
        <?php endif; ?>

        <?php if ($loi !== ""): ?>
            <div class="error"><?= e($loi) ?></div>
        <?php endif; ?>

        <form method="GET" class="search">
            <input
                type="text"
                name="tim"
                placeholder="Tìm theo giải đấu hoặc tên đội..."
                value="<?= e($tuKhoa) ?>"
            >

            <button type="submit">Tìm kiếm</button>

            <a href="ket_qua.php" class="btn btn-gray">
                Làm mới
            </a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Mã trận</th>
                        <th>Giải đấu</th>
                        <th>Hai đội thi đấu</th>
                        <th>Tỷ số hiện tại</th>
                        <th>Thời gian</th>
                        <th>Cập nhật kết quả</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($dsTran->num_rows > 0): ?>

                    <?php while ($tran = $dsTran->fetch_assoc()): ?>

                        <tr>
                            <td><?= (int)$tran["MaTran"] ?></td>

                            <td><?= e($tran["TenGiai"]) ?></td>

                            <td>
                                <strong><?= e($tran["TenDoi1"]) ?></strong>
                                <br>
                                <span>vs</span>
                                <br>
                                <strong><?= e($tran["TenDoi2"]) ?></strong>
                            </td>

                            <td class="score">
                                <?= $tran["DiemDoi1"] === null
                                    ? "-"
                                    : (int)$tran["DiemDoi1"] ?>

                                :

                                <?= $tran["DiemDoi2"] === null
                                    ? "-"
                                    : (int)$tran["DiemDoi2"] ?>
                            </td>

                            <td>
                                <?= e(date(
                                    "d/m/Y H:i",
                                    strtotime($tran["ThoiGian"])
                                )) ?>
                            </td>

                            <td>
                                <form method="POST" class="score-form">

                                    <input
                                        type="hidden"
                                        name="csrf"
                                        value="<?= e($_SESSION["csrf_ket_qua"]) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="ma_tran"
                                        value="<?= (int)$tran["MaTran"] ?>"
                                    >

                                    <input
                                        type="number"
                                        name="diem_doi1"
                                        min="0"
                                        placeholder="Đội 1"
                                        value="<?= $tran["DiemDoi1"] === null
                                            ? ""
                                            : (int)$tran["DiemDoi1"] ?>"
                                    >

                                    <span>:</span>

                                    <input
                                        type="number"
                                        name="diem_doi2"
                                        min="0"
                                        placeholder="Đội 2"
                                        value="<?= $tran["DiemDoi2"] === null
                                            ? ""
                                            : (int)$tran["DiemDoi2"] ?>"
                                    >

                                    <select name="trang_thai" required>
                                        <?php foreach ($trangThaiHopLe as $tt): ?>
                                            <option
                                                value="<?= e($tt) ?>"
                                                <?= $tran["TrangThai"] === $tt
                                                    ? "selected"
                                                    : "" ?>
                                            >
                                                <?= e($tt) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button type="submit">
                                        Lưu
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">
                            Chưa có trận đấu nào.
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
