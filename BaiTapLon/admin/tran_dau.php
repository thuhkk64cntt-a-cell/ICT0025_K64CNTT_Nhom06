<?php
require_once __DIR__ . "/../includes/kiemtra_admin.php";
require_once __DIR__ . "/../includes/ket_noi.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if (empty($_SESSION["csrf_tran_dau"])) {
    $_SESSION["csrf_tran_dau"] = bin2hex(random_bytes(32));
}

$loi = "";
$thongBao = "";
$trangThaiHopLe = ["Chua dien ra", "Dang dien ra", "Da ket thuc"];

/* Xử lý thêm, sửa, xóa */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf"]) ||
        !hash_equals($_SESSION["csrf_tran_dau"], $_POST["csrf"])
    ) {
        $loi = "Yêu cầu không hợp lệ. Cậu hãy tải lại trang.";
    } else {

        $hanhDong = $_POST["hanh_dong"] ?? "";

        /* XÓA TRẬN ĐẤU */
        if ($hanhDong === "xoa") {
            $maTran = (int)($_POST["ma_tran"] ?? 0);

            try {
                $stmt = $conn->prepare("DELETE FROM TranDau WHERE MaTran = ?");
                $stmt->bind_param("i", $maTran);
                $stmt->execute();

                header("Location: tran_dau.php");
                exit;
            } catch (mysqli_sql_exception $ex) {
                $loi = "Không thể xóa trận đấu: " . $ex->getMessage();
            }
        }

        /* THÊM HOẶC SỬA TRẬN ĐẤU */
        if ($hanhDong === "them" || $hanhDong === "sua") {

            $maTran = (int)($_POST["ma_tran"] ?? 0);
            $maGiai = (int)($_POST["ma_giai"] ?? 0);
            $maDoi1 = (int)($_POST["ma_doi1"] ?? 0);
            $maDoi2 = (int)($_POST["ma_doi2"] ?? 0);

            $thoiGianNhap = trim($_POST["thoi_gian"] ?? "");
            $diaDiem = trim($_POST["dia_diem"] ?? "");
            $diem1Nhap = trim($_POST["diem_doi1"] ?? "");
            $diem2Nhap = trim($_POST["diem_doi2"] ?? "");
            $trangThai = $_POST["trang_thai"] ?? "";

            $diem1 = null;
            $diem2 = null;

            if ($maGiai <= 0 || $maDoi1 <= 0 || $maDoi2 <= 0) {
                $loi = "Cậu cần chọn giải đấu và hai đội thi đấu.";
            } elseif ($maDoi1 === $maDoi2) {
                $loi = "Hai đội thi đấu phải khác nhau.";
            } elseif (!in_array($trangThai, $trangThaiHopLe, true)) {
                $loi = "Trạng thái trận đấu không hợp lệ.";
            }

            /* Kiểm tra thời gian */
            $ngayGio = DateTime::createFromFormat("!Y-m-d\TH:i", $thoiGianNhap);

            if (!$loi && (!$ngayGio || $ngayGio->format("Y-m-d\TH:i") !== $thoiGianNhap)) {
                $loi = "Thời gian thi đấu không hợp lệ.";
            }

            $thoiGian = $ngayGio ? $ngayGio->format("Y-m-d H:i:s") : "";

            /* Kiểm tra điểm số */
            if (!$loi && $diem1Nhap !== "") {
                if (!ctype_digit($diem1Nhap)) {
                    $loi = "Điểm đội 1 phải là số nguyên không âm.";
                } else {
                    $diem1 = (int)$diem1Nhap;
                }
            }

            if (!$loi && $diem2Nhap !== "") {
                if (!ctype_digit($diem2Nhap)) {
                    $loi = "Điểm đội 2 phải là số nguyên không âm.";
                } else {
                    $diem2 = (int)$diem2Nhap;
                }
            }

            /* Kiểm tra hai đội có thuộc cùng giải đấu không */
            if (!$loi) {
                $stmt = $conn->prepare(
                    "SELECT COUNT(*) AS so_luong
                     FROM DoiThamGia
                     WHERE MaGiai = ?
                       AND MaDoi IN (?, ?)"
                );
                $stmt->bind_param("iii", $maGiai, $maDoi1, $maDoi2);
                $stmt->execute();
                $ketQua = $stmt->get_result()->fetch_assoc();

                if ((int)$ketQua["so_luong"] !== 2) {
                    $loi = "Hai đội được chọn phải thuộc cùng giải đấu.";
                }
            }

            if (!$loi) {
                try {
                    if ($hanhDong === "them") {
                        $stmt = $conn->prepare(
                            "INSERT INTO TranDau
                            (MaGiai, MaDoi1, MaDoi2, ThoiGian, DiaDiem,
                             DiemDoi1, DiemDoi2, TrangThai)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                        );

                        $stmt->bind_param(
                            "iiissiis",
                            $maGiai,
                            $maDoi1,
                            $maDoi2,
                            $thoiGian,
                            $diaDiem,
                            $diem1,
                            $diem2,
                            $trangThai
                        );
                    } else {
                        $stmt = $conn->prepare(
                            "UPDATE TranDau
                             SET MaGiai = ?, MaDoi1 = ?, MaDoi2 = ?,
                                 ThoiGian = ?, DiaDiem = ?,
                                 DiemDoi1 = ?, DiemDoi2 = ?, TrangThai = ?
                             WHERE MaTran = ?"
                        );

                        $stmt->bind_param(
                            "iiissiisi",
                            $maGiai,
                            $maDoi1,
                            $maDoi2,
                            $thoiGian,
                            $diaDiem,
                            $diem1,
                            $diem2,
                            $trangThai,
                            $maTran
                        );
                    }

                    $stmt->execute();

                    header("Location: tran_dau.php");
                    exit;

                } catch (mysqli_sql_exception $ex) {
                    $loi = "Không thể lưu trận đấu. Cậu hãy kiểm tra lại thông tin.";
                }
            }
        }
    }
}

/* Lấy danh sách giải đấu */
$dsGiai = $conn->query(
    "SELECT MaGiai, TenGiai FROM GiaiDau ORDER BY MaGiai DESC"
);

/* Lấy danh sách đội */
$dsDoi = $conn->query(
    "SELECT d.MaDoi, d.TenDoi, d.MaGiai, g.TenGiai
     FROM DoiThamGia d
     JOIN GiaiDau g ON d.MaGiai = g.MaGiai
     ORDER BY g.MaGiai DESC, d.TenDoi ASC"
);

/* Lấy thông tin trận đấu cần sửa */
$tranSua = null;

if (isset($_GET["sua"])) {
    $maTranSua = (int)$_GET["sua"];

    $stmt = $conn->prepare("SELECT * FROM TranDau WHERE MaTran = ?");
    $stmt->bind_param("i", $maTranSua);
    $stmt->execute();
    $tranSua = $stmt->get_result()->fetch_assoc();
}

/* Tìm kiếm trận đấu */
$tuKhoa = trim($_GET["tim"] ?? "");

$sql = "SELECT
            t.MaTran, t.MaGiai, t.MaDoi1, t.MaDoi2,
            t.ThoiGian, t.DiaDiem, t.DiemDoi1, t.DiemDoi2,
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
    <title>Quản lý trận đấu</title>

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

        h2 {
            margin-top: 0;
            color: #1d4f91;
        }

        .card {
            background: white;
            padding: 22px;
            margin-bottom: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccd3df;
            border-radius: 6px;
        }

        button, .btn {
            display: inline-block;
            padding: 10px 15px;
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

        .btn-red {
            background: #d64545;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }

        .error {
            padding: 12px;
            margin-bottom: 15px;
            color: #a32121;
            background: #ffe8e8;
            border-radius: 6px;
        }

        .search {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .search input {
            max-width: 350px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e8ee;
            text-align: left;
        }

        th {
            background: #edf2fa;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2864d2;
            text-decoration: none;
        }

        @media (max-width: 650px) {
            body {
                padding: 12px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <a class="back" href="index.php">← Quay lại trang quản lý</a>

    <div class="card">
        <h2>
            <?= $tranSua ? "Cập nhật trận đấu" : "Thêm trận đấu mới" ?>
        </h2>

        <?php if ($loi !== ""): ?>
            <div class="error"><?= e($loi) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf" value="<?= e($_SESSION["csrf_tran_dau"]) ?>">
            <input type="hidden" name="hanh_dong" value="<?= $tranSua ? "sua" : "them" ?>">

            <?php if ($tranSua): ?>
                <input type="hidden" name="ma_tran" value="<?= (int)$tranSua["MaTran"] ?>">
            <?php endif; ?>

            <div class="form-grid">

                <div>
                    <label>Giải đấu</label>
                    <select name="ma_giai" required>
                        <option value="">-- Chọn giải đấu --</option>

                        <?php while ($giai = $dsGiai->fetch_assoc()): ?>
                            <option value="<?= (int)$giai["MaGiai"] ?>"
                                <?= $tranSua && $tranSua["MaGiai"] == $giai["MaGiai"] ? "selected" : "" ?>>
                                <?= e($giai["TenGiai"]) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label>Thời gian thi đấu</label>
                    <input type="datetime-local"
                           name="thoi_gian"
                           required
                           value="<?= $tranSua ? e(date("Y-m-d\TH:i", strtotime($tranSua["ThoiGian"]))) : "" ?>">
                </div>

                <div>
                    <label>Đội thi đấu thứ nhất</label>
                    <select name="ma_doi1" required>
                        <option value="">-- Chọn đội thứ nhất --</option>

                        <?php
                        $dsDoi->data_seek(0);
                        while ($doi = $dsDoi->fetch_assoc()):
                        ?>
                            <option value="<?= (int)$doi["MaDoi"] ?>"
                                <?= $tranSua && $tranSua["MaDoi1"] == $doi["MaDoi"] ? "selected" : "" ?>>
                                <?= e($doi["TenDoi"]) ?> - <?= e($doi["TenGiai"]) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label>Đội thi đấu thứ hai</label>
                    <select name="ma_doi2" required>
                        <option value="">-- Chọn đội thứ hai --</option>

                        <?php
                        $dsDoi->data_seek(0);
                        while ($doi = $dsDoi->fetch_assoc()):
                        ?>
                            <option value="<?= (int)$doi["MaDoi"] ?>"
                                <?= $tranSua && $tranSua["MaDoi2"] == $doi["MaDoi"] ? "selected" : "" ?>>
                                <?= e($doi["TenDoi"]) ?> - <?= e($doi["TenGiai"]) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label>Địa điểm thi đấu</label>
                    <input type="text"
                           name="dia_diem"
                           maxlength="150"
                           placeholder="Ví dụ: Sân vận động trường"
                           value="<?= $tranSua ? e($tranSua["DiaDiem"]) : "" ?>">
                </div>

                <div>
                    <label>Trạng thái</label>
                    <select name="trang_thai" required>
                        <?php foreach ($trangThaiHopLe as $tt): ?>
                            <option value="<?= e($tt) ?>"
                                <?= $tranSua && $tranSua["TrangThai"] === $tt ? "selected" : "" ?>>
                                <?= e($tt) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label>Điểm đội thứ nhất</label>
                    <input type="number"
                           name="diem_doi1"
                           min="0"
                           placeholder="Để trống nếu chưa có kết quả"
                           value="<?= $tranSua && $tranSua["DiemDoi1"] !== null ? e($tranSua["DiemDoi1"]) : "" ?>">
                </div>

                <div>
                    <label>Điểm đội thứ hai</label>
                    <input type="number"
                           name="diem_doi2"
                           min="0"
                           placeholder="Để trống nếu chưa có kết quả"
                           value="<?= $tranSua && $tranSua["DiemDoi2"] !== null ? e($tranSua["DiemDoi2"]) : "" ?>">
                </div>

            </div>

            <br>

            <button type="submit">
                <?= $tranSua ? "Lưu thay đổi" : "Thêm trận đấu" ?>
            </button>

            <?php if ($tranSua): ?>
                <a class="btn btn-gray" href="tran_dau.php">Hủy sửa</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>Danh sách trận đấu</h2>

        <form method="GET" class="search">
            <input type="text"
                   name="tim"
                   placeholder="Tìm theo giải đấu hoặc tên đội..."
                   value="<?= e($tuKhoa) ?>">

            <button type="submit">Tìm kiếm</button>
            <a class="btn btn-gray" href="tran_dau.php">Làm mới</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Mã trận</th>
                        <th>Giải đấu</th>
                        <th>Hai đội thi đấu</th>
                        <th>Tỷ số</th>
                        <th>Thời gian</th>
                        <th>Địa điểm</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($dsTran->num_rows > 0): ?>
                    <?php while ($tran = $dsTran->fetch_assoc()): ?>
                        <tr>
                            <td><?= (int)$tran["MaTran"] ?></td>
                            <td><?= e($tran["TenGiai"]) ?></td>
                            <td>
                                <?= e($tran["TenDoi1"]) ?>
                                <strong> - </strong>
                                <?= e($tran["TenDoi2"]) ?>
                            </td>
                            <td>
                                <?= $tran["DiemDoi1"] === null ? "-" : (int)$tran["DiemDoi1"] ?>
                                :
                                <?= $tran["DiemDoi2"] === null ? "-" : (int)$tran["DiemDoi2"] ?>
                            </td>
                            <td><?= e(date("d/m/Y H:i", strtotime($tran["ThoiGian"]))) ?></td>
                            <td><?= e($tran["DiaDiem"] ?? "") ?></td>
                            <td><?= e($tran["TrangThai"]) ?></td>
                            <td>
                                <div class="actions">
                                    <a class="btn" href="tran_dau.php?sua=<?= (int)$tran["MaTran"] ?>">
                                        Sửa
                                    </a>

                                    <form method="POST"
                                          onsubmit="return confirm('Cậu có chắc muốn xóa trận đấu này không?');">
                                        <input type="hidden" name="csrf" value="<?= e($_SESSION["csrf_tran_dau"]) ?>">
                                        <input type="hidden" name="hanh_dong" value="xoa">
                                        <input type="hidden" name="ma_tran" value="<?= (int)$tran["MaTran"] ?>">
                                        <button type="submit" class="btn-red">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">Chưa có trận đấu nào.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>