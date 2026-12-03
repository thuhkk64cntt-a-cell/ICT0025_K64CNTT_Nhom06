
<?php
require_once __DIR__ . "/../includes/ket_noi.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Lấy danh sách giải đấu
$sql = "SELECT
            g.MaGiai,
            g.TenGiai,
            g.NgayBatDau,
            g.NgayKetThuc,
            g.DiaDiem,
            g.TrangThai,
            m.TenMon,
            m.MoTa
        FROM GiaiDau g
        INNER JOIN MonTheThao m ON g.MaMon = m.MaMon
        ORDER BY g.NgayBatDau DESC";

$dsGiai = $conn->query($sql);

$gioiHanThanhVien = 12;
$sqlDoi = "SELECT
               dt.MaGiai,
               dt.TenDoi,
               dt.TenLop,
               COUNT(dk.MaDangKy) AS SoThanhVien
           FROM DoiThamGia dt
           LEFT JOIN DangKyGiai dk
               ON dk.MaDoi = dt.MaDoi
              AND (dk.TrangThai IS NULL OR dk.TrangThai <> 'Tu choi')
           GROUP BY dt.MaDoi, dt.MaGiai, dt.TenDoi, dt.TenLop
           ORDER BY dt.TenDoi";

$resultDoi = $conn->query($sqlDoi);
$danhSachDoiTheoGiai = [];

while ($doi = $resultDoi->fetch_assoc()) {
    $danhSachDoiTheoGiai[(int)$doi["MaGiai"]][] = $doi;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Khu vực sinh viên | SportsHub</title>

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

        header {
            background: #2864d2;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-links {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .header-links a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
        }

        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .hero {
            background: linear-gradient(120deg, #2864d2, #5489ec);
            color: white;
            padding: 55px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 16px;
            line-height: 1.7;
        }

        .container {
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .section-title {
            margin-bottom: 10px;
            color: #1d4f91;
            font-size: 25px;
        }

        .section-description {
            color: #718096;
            margin-bottom: 25px;
        }

        .tournament-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 22px;
        }

        .tournament {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            transition: 0.2s;
        }

        .tournament:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.09);
        }

        .tournament h3 {
            color: #2864d2;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .tournament p {
            margin-bottom: 12px;
            line-height: 1.6;
            font-size: 14px;
        }

        .team-list {
            background: #f3f6fc;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 15px;
        }

        .team-list ul {
            margin: 8px 0 0 18px;
        }

        .team-list li {
            margin-bottom: 6px;
            font-size: 13px;
            line-height: 1.5;
        }

        .team-capacity {
            color: #68758a;
            white-space: nowrap;
        }

        .team-list-empty {
            margin: 8px 0 0;
            color: #68758a;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 5px;
            background: #e8efff;
            color: #2864d2;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .status-finished {
            background: #eeeeee;
            color: #666666;
        }

        .detail-btn {
            display: inline-block;
            padding: 11px 16px;
            background: #2864d2;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .detail-btn:hover {
            background: #1d4fba;
        }

        .empty {
            background: white;
            padding: 35px;
            text-align: center;
            border-radius: 10px;
            color: #718096;
        }

        .guide {
            margin-top: 40px;
            padding: 25px;
            background: white;
            border-radius: 12px;
        }

        .guide h3 {
            color: #2864d2;
            margin-bottom: 15px;
        }

        .guide p {
            line-height: 1.8;
            margin-bottom: 8px;
        }

        footer {
            margin-top: 50px;
            padding: 25px;
            background: #1d3557;
            color: white;
            text-align: center;
            line-height: 1.8;
        }

        @media (max-width: 600px) {
            header {
                flex-wrap: wrap;
                gap: 12px;
                padding: 17px 20px;
            }

            .header-links {
                width: 100%;
                justify-content: space-between;
                gap: 12px;
                font-size: 13px;
            }

            .hero h1 {
                font-size: 26px;
            }

            .container {
                margin-top: 25px;
            }
        }
    </style>
</head>

<body>

<!-- Thanh điều hướng -->
<header>
    <div class="logo">SportsHub</div>

    <nav class="header-links" aria-label="Điều hướng sinh viên">
        <a href="tra_cuu_dang_ky.php">Tra cứu đăng ký</a>
        <a href="../index.php">Trang chủ chung</a>
    </nav>
</header>

<!-- Phần giới thiệu -->
<section class="hero">
    <h1>Chào mừng đến với SportsHub</h1>

    <p>
        Hệ thống quản lý giải thể thao sinh viên.
        <br>
        Theo dõi các giải đấu và đăng ký tham gia những hoạt động thể thao yêu thích.
    </p>
</section>

<!-- Danh sách giải đấu -->
<main class="container">

    <h2 class="section-title">Các giải đấu hiện có</h2>

    <p class="section-description">
        Xem thông tin giải đấu, danh sách đội và chọn giải đấu mà cậu muốn tham gia.
    </p>

    <div class="tournament-list">

        <?php if ($dsGiai->num_rows > 0): ?>

            <?php while ($giai = $dsGiai->fetch_assoc()): ?>

                <?php
                $doiCuaGiai = $danhSachDoiTheoGiai[(int)$giai["MaGiai"]] ?? [];
                ?>

                <div class="tournament">

                    <h3><?= e($giai["TenGiai"]) ?></h3>

                    <p>
                        <strong>Môn thể thao:</strong>
                        <?= e($giai["TenMon"]) ?>
                    </p>

                    <p>
                        <strong>Ngày bắt đầu:</strong>
                        <?= date("d/m/Y", strtotime($giai["NgayBatDau"])) ?>
                    </p>

                    <p>
                        <strong>Ngày kết thúc:</strong>
                        <?= date("d/m/Y", strtotime($giai["NgayKetThuc"])) ?>
                    </p>

                    <p>
                        <strong>Địa điểm:</strong>
                        <?= e($giai["DiaDiem"] ?: "Chưa cập nhật") ?>
                    </p>

                    <p>
                        <strong>Mô tả:</strong>
                        <?= e($giai["MoTa"] ?: "Chưa có mô tả.") ?>
                    </p>

                    <div class="team-list">
                        <strong>Danh sách đội</strong>

                        <?php if (count($doiCuaGiai) > 0): ?>
                            <ul>
                                <?php foreach ($doiCuaGiai as $doi): ?>
                                    <li>
                                        <?= e($doi["TenDoi"]) ?>
                                        <?php if ($doi["TenLop"]): ?>
                                            - <?= e($doi["TenLop"]) ?>
                                        <?php endif; ?>
                                        <span class="team-capacity">
                                            (<?= e($doi["SoThanhVien"]) ?>/<?= e($gioiHanThanhVien) ?> sinh viên)
                                        </span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="team-list-empty">
                                Chưa có đội. Cậu có thể tạo đội khi đăng ký.
                            </p>
                        <?php endif; ?>
                    </div>

                    <span class="status <?= $giai["TrangThai"] === "Ket thuc" ? "status-finished" : "" ?>">
                        <?= e($giai["TrangThai"]) ?>
                    </span>

                    <br>

                    <a
                        class="detail-btn"
                        href="chi_tiet_giai.php?ma_giai=<?= (int)$giai["MaGiai"] ?>"
                    >
                        Xem chi tiết và đăng ký
                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty">
                <h3>Chưa có giải đấu nào</h3>
                <p>Hiện tại hệ thống chưa cập nhật giải đấu mới.</p>
            </div>

        <?php endif; ?>

    </div>

    <!-- Hướng dẫn -->
    <section class="guide">

        <h3>Hướng dẫn tự đăng ký tham gia</h3>

        <p>1. Xem danh sách các giải đấu đang được tổ chức.</p>

        <p>2. Chọn giải đấu mà cậu muốn tham gia.</p>

        <p>3. Tự điền thông tin, chọn đội còn chỗ hoặc tạo đội mới (mỗi đội tối đa 12 sinh viên). Không cần Admin tạo hồ sơ hay đội trước.</p>

        <p>4. Gửi yêu cầu đăng ký; hệ thống sẽ tạo hồ sơ sinh viên và chuyển yêu cầu sang trạng thái chờ Admin phê duyệt.</p>

        <p>5. Lưu mã đăng ký để tra cứu. Sau khi Admin phê duyệt, cậu có thể tham gia giải đấu.</p>

    </section>

</main>

<!-- Chân trang -->
<footer>
    <strong>SportsHub - Quản lý giải thể thao sinh viên</strong>
    <br>
    Hệ thống hỗ trợ tổ chức và đăng ký các giải thể thao sinh viên.
</footer>

</body>
</html>
