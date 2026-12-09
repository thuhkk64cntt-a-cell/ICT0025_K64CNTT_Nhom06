
<?php
require_once __DIR__ . "/../includes/ket_noi.php";

$danhSachThongTin = [];
$loi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $maSV = trim($_POST["ma_sv"] ?? "");

    if ($maSV === "") {
        $loi = "Vui lòng nhập mã sinh viên.";
    } else {
        $sql = "SELECT
                    dk.MaDangKy,
                    dk.NgayDangKy,
                    dk.TrangThai AS TrangThaiDangKy,
                    sv.MaSV,
                    sv.HoTen,
                    sv.Lop,
                    g.TenGiai,
                    g.NgayBatDau,
                    g.NgayKetThuc,
                    m.TenMon,
                    dt.TenDoi
                FROM DangKyGiai dk
                INNER JOIN SinhVien sv ON dk.MaSV = sv.MaSV
                INNER JOIN GiaiDau g ON dk.MaGiai = g.MaGiai
                INNER JOIN MonTheThao m ON g.MaMon = m.MaMon
                LEFT JOIN DoiThamGia dt ON dk.MaDoi = dt.MaDoi
                WHERE dk.MaSV = ?
                ORDER BY dk.MaDangKy DESC";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $maSV);
        $stmt->execute();

        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $danhSachThongTin[] = $row;
        }

        if (count($danhSachThongTin) === 0) {
            $loi = "Không tìm thấy đăng ký nào của mã sinh viên này.";
        }

        $stmt->close();
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function hienThiTrangThai($trangThai) {
    if ($trangThai === "Da duyet") {
        return "Đã được duyệt";
    }

    if ($trangThai === "Tu choi") {
        return "Đã bị từ chối";
    }

    return "Đang chờ duyệt";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tra cứu đăng ký | SportsHub</title>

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
            padding: 35px 15px;
        }

        .container {
            width: 100%;
            max-width: 700px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #2864d2;
            margin-bottom: 10px;
        }

        .header p {
            color: #68758a;
            line-height: 1.6;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 20px;
        }

        .card h2 {
            font-size: 21px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dce8;
            border-radius: 8px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2864d2;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #2864d2;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4fae;
        }

        .error {
            background: #fff0f0;
            color: #c0392b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .result {
            margin-top: 20px;
            border-top: 1px solid #e5eaf2;
            padding-top: 20px;
        }

        .result h2 {
            color: #2864d2;
            margin-bottom: 18px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #edf0f5;
        }

        .info-row span:first-child {
            color: #68758a;
        }

        .info-row strong {
            text-align: right;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #fff3cd;
            color: #856404;
        }

        .status.approved {
            background: #d4edda;
            color: #155724;
        }

        .status.rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            color: #2864d2;
            text-decoration: none;
        }

        .back:hover {
            text-decoration: underline;
        }

        @media (max-width: 500px) {
            .info-row {
                flex-direction: column;
                gap: 5px;
            }

            .info-row strong {
                text-align: left;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Tra cứu đăng ký giải đấu</h1>
        <p>Nhập mã sinh viên để xem toàn bộ các đăng ký giải đấu và tình trạng duyệt.</p>
    </div>

    <div class="card">

        <h2>Nhập thông tin tra cứu</h2>

        <?php if ($loi !== ""): ?>
            <div class="error">
                <?= e($loi) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label for="ma_sv">Mã sinh viên</label>
                <input
                    type="text"
                    id="ma_sv"
                    name="ma_sv"
                    required
                    placeholder="Nhập mã sinh viên"
                    value="<?= e($_POST["ma_sv"] ?? "") ?>"
                >
            </div>

            <button type="submit">Tra cứu thông tin</button>

        </form>

        <?php if (count($danhSachThongTin) > 0): ?>

            <div class="result">
                <h2>Kết quả tra cứu (<?= count($danhSachThongTin) ?> đăng ký)</h2>

                <?php foreach ($danhSachThongTin as $thongTin): ?>
                    <?php
                    $trangThai = $thongTin["TrangThaiDangKy"];
                    $classTrangThai = "";
                    if ($trangThai === "Da duyet") {
                        $classTrangThai = "approved";
                    } elseif ($trangThai === "Tu choi") {
                        $classTrangThai = "rejected";
                    }
                    ?>

                    <div style="margin-bottom: 22px; padding-bottom: 8px; border-bottom: 2px solid #e5eaf2;">
                        <div class="info-row">
                            <span>Mã đăng ký</span>
                            <strong><?= e($thongTin["MaDangKy"]) ?></strong>
                        </div>

                        <div class="info-row">
                            <span>Họ tên sinh viên</span>
                            <strong><?= e($thongTin["HoTen"]) ?></strong>
                        </div>

                        <div class="info-row">
                            <span>Mã sinh viên</span>
                            <strong><?= e($thongTin["MaSV"]) ?></strong>
                        </div>

                        <div class="info-row">
                            <span>Lớp</span>
                            <strong><?= e($thongTin["Lop"]) ?></strong>
                        </div>

                        <div class="info-row">
                            <span>Giải đấu</span>
                            <strong><?= e($thongTin["TenGiai"]) ?></strong>
                        </div>

                        <div class="info-row">
                            <span>Môn thể thao</span>
                            <strong><?= e($thongTin["TenMon"]) ?></strong>
                        </div>

                        <div class="info-row">
                            <span>Ngày đăng ký</span>
                            <strong><?= e($thongTin["NgayDangKy"]) ?></strong>
                        </div>

                        <div class="info-row">
                            <span>Đội tham gia</span>
                            <strong><?= e($thongTin["TenDoi"] ?? "Chưa được phân đội") ?></strong>
                        </div>

                        <div class="info-row">
                            <span>Tình trạng</span>
                            <strong>
                                <span class="status <?= e($classTrangThai) ?>">
                                    <?= e(hienThiTrangThai($trangThai)) ?>
                                </span>
                            </strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

        <a class="back" href="index.php">← Quay lại trang sinh viên</a>

    </div>

</div>

</body>
</html>
