
<?php
require_once __DIR__ . "/../includes/ket_noi.php";

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

// Lấy danh sách giải đấu
$dsGiai = $conn->query(
    "SELECT MaGiai, TenGiai
     FROM GiaiDau
     ORDER BY NgayBatDau DESC, TenGiai"
);

$danhSachGiai = [];
$giaiTheoMa = [];

while ($giai = $dsGiai->fetch_assoc()) {
    $danhSachGiai[] = $giai;
    $giaiTheoMa[(int)$giai["MaGiai"]] = $giai["TenGiai"];
}

// Kiểm tra bộ lọc giải đấu
$loi = "";
$maGiai = 0;
$locHopLe = true;

if (isset($_GET["ma_giai"]) && $_GET["ma_giai"] !== "") {
    $maGiaiNhap = $_GET["ma_giai"];

    if (
        !is_string($maGiaiNhap) ||
        !ctype_digit($maGiaiNhap) ||
        (int)$maGiaiNhap <= 0
    ) {
        $loi = "Mã giải đấu không hợp lệ.";
        $locHopLe = false;
    } else {
        $maGiai = (int)$maGiaiNhap;

        if (!isset($giaiTheoMa[$maGiai])) {
            $loi = "Không tìm thấy giải đấu này.";
            $locHopLe = false;
        }
    }
}

// Chỉ lấy sinh viên đã được duyệt
$sqlThanhVien = "SELECT
                    sv.MaSV,
                    sv.HoTen,
                    sv.Lop,
                    sv.Khoa,
                    m.TenMon,
                    g.MaGiai,
                    g.TenGiai,
                    dt.MaDoi,
                    dt.TenDoi
                 FROM DangKyGiai dk
                 INNER JOIN SinhVien sv
                    ON dk.MaSV = sv.MaSV
                 INNER JOIN GiaiDau g
                    ON dk.MaGiai = g.MaGiai
                 INNER JOIN MonTheThao m
                    ON g.MaMon = m.MaMon
                 INNER JOIN DoiThamGia dt
                    ON dk.MaDoi = dt.MaDoi
                   AND dt.MaGiai = dk.MaGiai
                 WHERE dk.TrangThai = 'Da duyet'
                   AND dk.MaDoi IS NOT NULL";

if (!$locHopLe) {
    $sqlThanhVien .= " AND 1 = 0";
} elseif ($maGiai > 0) {
    $sqlThanhVien .= " AND g.MaGiai = ?";
}

$sqlThanhVien .= "
    ORDER BY g.TenGiai, dt.TenDoi, sv.HoTen";

$stmtThanhVien = $conn->prepare($sqlThanhVien);

if ($locHopLe && $maGiai > 0) {
    $stmtThanhVien->bind_param("i", $maGiai);
}

$stmtThanhVien->execute();
$dsThanhVien = $stmtThanhVien->get_result();

// Nhóm sinh viên theo giải đấu và đội
$danhSachDoi = [];

while ($row = $dsThanhVien->fetch_assoc()) {
    $maGiaiHienTai = (int)$row["MaGiai"];
    $maDoiHienTai = (int)$row["MaDoi"];

    if (!isset($danhSachDoi[$maGiaiHienTai])) {
        $danhSachDoi[$maGiaiHienTai] = [
            "TenGiai" => $row["TenGiai"],
            "TenMon" => $row["TenMon"],
            "Doi" => []
        ];
    }

    if (!isset($danhSachDoi[$maGiaiHienTai]["Doi"][$maDoiHienTai])) {
        $danhSachDoi[$maGiaiHienTai]["Doi"][$maDoiHienTai] = [
            "TenDoi" => $row["TenDoi"],
            "ThanhVien" => []
        ];
    }

    $danhSachDoi[$maGiaiHienTai]["Doi"][$maDoiHienTai]["ThanhVien"][] = [
        "MaSV" => $row["MaSV"],
        "HoTen" => $row["HoTen"],
        "Lop" => $row["Lop"],
        "Khoa" => $row["Khoa"]
    ];
}

$tongSoDoi = 0;
$tongSoThanhVien = 0;

foreach ($danhSachDoi as $giai) {
    $tongSoDoi += count($giai["Doi"]);

    foreach ($giai["Doi"] as $doi) {
        $tongSoThanhVien += count($doi["ThanhVien"]);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách thành viên | SportsHub</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f6fc;
            color: #263247;
            font-family: Arial, sans-serif;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 18px 7%;
            background: #2864d2;
            color: white;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .header-links {
            display: flex;
            gap: 22px;
        }

        .header-links a {
            color: white;
            font-weight: bold;
            text-decoration: none;
        }

        main {
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h1 {
            margin: 0 0 10px;
            color: #1d4f91;
        }

        .description {
            margin: 0 0 25px;
            color: #718096;
            line-height: 1.6;
        }

        .filter, .team-card, .error, .empty {
            padding: 20px;
            border-radius: 10px;
            background: white;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        }

        .filter {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
        }

        select, button {
            min-height: 40px;
            padding: 8px 12px;
            border: 1px solid #ccd3df;
            border-radius: 6px;
            font: inherit;
        }

        button {
            border: 0;
            background: #2864d2;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #1d4fae;
        }

        .reset {
            color: #2864d2;
            font-weight: bold;
            text-decoration: none;
        }

        .summary {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .summary-item {
            flex: 1;
            min-width: 160px;
            padding: 17px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        }

        .summary-item strong {
            display: block;
            color: #2864d2;
            font-size: 25px;
            margin-bottom: 5px;
        }

        .tournament {
            margin-bottom: 28px;
        }

        .tournament-title {
            color: #1d4f91;
            margin-bottom: 6px;
        }

        .sport-name {
            color: #718096;
            margin-bottom: 15px;
        }

        .team-card {
            margin-bottom: 15px;
        }

        .team-card h3 {
            margin: 0 0 15px;
            color: #2864d2;
        }

        .team-count {
            color: #718096;
            font-size: 13px;
            font-weight: normal;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e8ee;
            text-align: left;
        }

        th {
            background: #edf2fa;
            color: #1d4f91;
        }

        .error {
            margin-bottom: 20px;
            color: #a32121;
            background: #ffe8e8;
        }

        .empty {
            color: #718096;
            text-align: center;
        }

        .privacy-note {
            margin-top: 18px;
            color: #718096;
            font-size: 13px;
        }

        footer {
            margin-top: 50px;
            padding: 25px;
            background: #1d3557;
            color: white;
            line-height: 1.8;
            text-align: center;
        }

        @media (max-width: 700px) {
            header {
                flex-wrap: wrap;
                padding: 17px 20px;
            }

            .header-links {
                width: 100%;
                justify-content: space-between;
                gap: 12px;
                font-size: 13px;
            }

            .filter {
                align-items: stretch;
                flex-direction: column;
            }

            .team-card {
                overflow-x: auto;
            }

            table {
                min-width: 550px;
            }
        }
    </style>
</head>

<body>

<header>
    <a class="logo" href="index.php">SportsHub</a>

    <nav class="header-links" aria-label="Điều hướng sinh viên">
        <a href="index.php">Các giải đấu</a>
        <a href="ket_qua.php">Kết quả thi đấu</a>
        <a href="../index.php">Trang chủ chung</a>
    </nav>
</header>

<main>

    <h1>Danh sách thành viên các đội</h1>

    <p class="description">
        Xem danh sách sinh viên chính thức của từng đội trong các giải đấu.
        Chỉ những sinh viên đã được quản lý duyệt mới xuất hiện tại đây.
    </p>

    <form class="filter" method="GET">

        <label for="ma_giai">Lọc theo giải đấu:</label>

        <select id="ma_giai" name="ma_giai">
            <option value="">Tất cả giải đấu</option>

            <?php foreach ($danhSachGiai as $giai): ?>
                <option
                    value="<?= (int)$giai["MaGiai"] ?>"
                    <?= $maGiai === (int)$giai["MaGiai"] ? "selected" : "" ?>
                >
                    <?= e($giai["TenGiai"]) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <button type="submit">Lọc danh sách</button>

        <a class="reset" href="danh_sach_thanh_vien.php">
            Xem tất cả
        </a>

    </form>

    <?php if ($loi !== ""): ?>

        <div class="error">
            <?= e($loi) ?>
        </div>

    <?php elseif ($tongSoThanhVien > 0): ?>

        <div class="summary">

            <div class="summary-item">
                <strong><?= $tongSoDoi ?></strong>
                Đội có thành viên chính thức
            </div>

            <div class="summary-item">
                <strong><?= $tongSoThanhVien ?></strong>
                Thành viên đã được duyệt
            </div>

        </div>

        <?php foreach ($danhSachDoi as $giai): ?>

            <section class="tournament">

                <h2 class="tournament-title">
                    <?= e($giai["TenGiai"]) ?>
                </h2>

                <p class="sport-name">
                    Môn thể thao: <?= e($giai["TenMon"]) ?>
                </p>

                <?php foreach ($giai["Doi"] as $doi): ?>

                    <div class="team-card">

                        <h3>
                            <?= e($doi["TenDoi"]) ?>

                            <span class="team-count">
                                (<?= count($doi["ThanhVien"]) ?> thành viên)
                            </span>
                        </h3>

                        <table>
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Mã sinh viên</th>
                                    <th>Họ và tên</th>
                                    <th>Lớp</th>
                                    <th>Khoa</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($doi["ThanhVien"] as $index => $tv): ?>

                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= e($tv["MaSV"]) ?></td>
                                        <td><?= e($tv["HoTen"]) ?></td>
                                        <td><?= e($tv["Lop"]) ?></td>
                                        <td><?= e($tv["Khoa"]) ?></td>
                                    </tr>

                                <?php endforeach; ?>

                            </tbody>
                        </table>

                    </div>

                <?php endforeach; ?>

            </section>

        <?php endforeach; ?>

        <p class="privacy-note">
            Danh sách chỉ hiển thị mã sinh viên, họ tên, lớp và khoa.
            Email và số điện thoại cá nhân không được công khai.
        </p>

    <?php else: ?>

        <div class="empty">
            Hiện chưa có sinh viên nào được duyệt tham gia đội trong giải đấu này.
        </div>

    <?php endif; ?>

</main>

<footer>
    <strong>SportsHub - Quản lý giải thể thao sinh viên</strong>
    <br>
    Danh sách thành viên chính thức theo giải đấu và đội tham gia.
</footer>

</body>
</html>

<?php
$stmtThanhVien->close();
?>
