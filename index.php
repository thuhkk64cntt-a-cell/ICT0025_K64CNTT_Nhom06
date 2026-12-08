
<?php
// Kiểm tra quyền Admin
require_once __DIR__ . "/../includes/kiemtra_admin.php";

// Kết nối cơ sở dữ liệu
require_once __DIR__ . "/../includes/ket_noi.php";

// Hàm hiển thị dữ liệu an toàn
function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

// Đếm số bản ghi trong các bảng
function demBanGhi($conn, $tenBang) {
    $cacBangHopLe = [
        "SinhVien",
        "GiaiDau",
        "DoiThamGia",
        "TranDau",
        "TaiKhoan"
    ];

    if (!in_array($tenBang, $cacBangHopLe, true)) {
        return 0;
    }

    $result = $conn->query(
        "SELECT COUNT(*) AS tong FROM `$tenBang`"
    );

    if ($result) {
        $row = $result->fetch_assoc();
        return (int)$row["tong"];
    }

    return 0;
}

// Thống kê hệ thống
$soSinhVien = demBanGhi($conn, "SinhVien");
$soGiaiDau = demBanGhi($conn, "GiaiDau");
$soDoi = demBanGhi($conn, "DoiThamGia");
$soTran = demBanGhi($conn, "TranDau");
$soDangKyChoDuyet = 0;

// Đếm đăng ký đang chờ duyệt
$resultDangKy = $conn->query(
    "SELECT COUNT(*) AS tong
     FROM DangKyGiai
     WHERE TrangThai = 'Cho duyet'"
);

if ($resultDangKy) {
    $soDangKyChoDuyet =
        (int)$resultDangKy->fetch_assoc()["tong"];
}

// Lấy danh sách trận đấu sắp diễn ra
$sqlTran = "
    SELECT
        td.MaTran,
        td.ThoiGian,
        td.DiaDiem,
        td.TrangThai,
        gd.TenGiai,
        d1.TenDoi AS TenDoi1,
        d2.TenDoi AS TenDoi2
    FROM TranDau td
    JOIN GiaiDau gd ON td.MaGiai = gd.MaGiai
    JOIN DoiThamGia d1 ON td.MaDoi1 = d1.MaDoi
    JOIN DoiThamGia d2 ON td.MaDoi2 = d2.MaDoi
    WHERE td.ThoiGian >= NOW()
      AND (td.TrangThai IS NULL OR td.TrangThai <> 'Da ket thuc')
    ORDER BY td.ThoiGian ASC
    LIMIT 5
";

$dsTran = $conn->query($sqlTran);

// Tên tài khoản Admin
$tenAdmin = $_SESSION["TenDangNhap"] ?? "Quản trị viên";

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | SportsHub</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f6fb;
            color: #263445;
        }

        a {
            text-decoration: none;
        }

        .layout {
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            flex-shrink: 0;
            background: #102f67;
            color: white;
            padding: 23px 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 12px 23px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: #3478e8;
            font-size: 22px;
            font-weight: bold;
        }

        .brand-name {
            font-size: 21px;
            font-weight: bold;
        }

        .brand-caption {
            color: #b8c9e7;
            font-size: 10px;
            margin-top: 3px;
        }

        .menu-group {
            margin-top: 25px;
        }

        .menu-title {
            color: #9eb5dc;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 0 12px 10px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 43px;
            padding: 10px 12px;
            margin: 3px 0;
            border-radius: 8px;
            color: #dce7f8;
            font-size: 13px;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #1d58ad;
            color: white;
        }

        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 16px;
        }

        .menu-disabled {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 43px;
            padding: 10px 12px;
            color: #93a8c9;
            font-size: 13px;
            cursor: default;
        }

        .menu-status {
            margin-left: auto;
            font-size: 9px;
            color: #9eb5dc;
        }

        .sidebar-note {
            margin: 28px 8px 0;
            padding: 13px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 9px;
            color: #c5d4ec;
            font-size: 11px;
            line-height: 1.6;
        }

        /* MAIN */
        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            min-height: 72px;
            padding: 0 30px;
            background: white;
            border-bottom: 1px solid #e8edf4;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .topbar h2 {
            color: #203b66;
            font-size: 19px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .home-link {
            color: #1557d5;
            font-size: 13px;
            font-weight: bold;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            color: #42536d;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e5efff;
            color: #1359d8;
            font-weight: bold;
        }

        .content {
            max-width: 1450px;
            margin: auto;
            padding: 30px;
        }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            color: #173d78;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #718096;
            font-size: 13px;
            line-height: 1.7;
        }

        .date-label {
            color: #65758b;
            font-size: 12px;
            white-space: nowrap;
        }

        /* THONG KE */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 30px;
        }

        .stat-card {
            padding: 20px;
            background: white;
            border: 1px solid #e9eef5;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(20,50,90,.035);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #64748b;
            font-size: 12px;
            gap: 8px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: #edf4ff;
            font-size: 18px;
        }

        .stat-number {
            margin-top: 15px;
            color: #1e3d70;
            font-size: 29px;
            font-weight: bold;
        }

        .stat-note {
            margin-top: 5px;
            color: #8a97a9;
            font-size: 11px;
        }

        .pending-notice {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: -14px 0 30px;
            padding: 15px 18px;
            border: 1px solid #f2d18a;
            border-radius: 10px;
            background: #fff8e8;
            color: #76520d;
            text-decoration: none;
        }

        .pending-notice:hover {
            background: #fff3d4;
        }

        .pending-count {
            font-weight: bold;
        }

        .pending-badge {
            min-width: 22px;
            margin-left: auto;
            padding: 3px 7px;
            border-radius: 999px;
            background: #dc3545;
            color: white;
            font-size: 11px;
            font-weight: bold;
            text-align: center;
        }

        /* CHUC NANG */
        .section-heading {
            margin-bottom: 16px;
        }

        .section-heading h2 {
            color: #203b66;
            font-size: 18px;
        }

        .section-heading p {
            margin-top: 5px;
            color: #8995a5;
            font-size: 11px;
        }

        .modules {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 28px;
        }

        .module {
            min-height: 85px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px;
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 10px;
            color: #263445;
            transition: .2s;
        }

        .module:hover {
            border-color: #9dbcf0;
            box-shadow: 0 5px 15px rgba(30,80,150,.08);
            transform: translateY(-2px);
        }

        .module-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: #edf4ff;
            color: #1359d8;
            font-size: 19px;
        }

        .module-name {
            color: #28466f;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .module-desc {
            color: #8a96a7;
            font-size: 10px;
            line-height: 1.5;
        }

        .module-disabled {
            opacity: .65;
            cursor: default;
        }

        /* TABLE */
        .table-card {
            padding: 21px;
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 12px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 13px 11px;
            border-bottom: 1px solid #edf0f5;
            text-align: left;
            font-size: 12px;
        }

        th {
            background: #f5f8fd;
            color: #526783;
            font-size: 11px;
        }

        td {
            color: #48586d;
        }

        .status {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 20px;
            font-size: 10px;
            white-space: nowrap;
        }

        .status-wait {
            background: #eaf1ff;
            color: #275bb1;
        }

        .status-playing {
            background: #fff4d8;
            color: #946200;
        }

        .empty {
            padding: 24px;
            text-align: center;
            color: #8793a4;
        }

        .footer {
            padding: 23px 10px 0;
            text-align: center;
            color: #929eae;
            font-size: 11px;
        }

        @media (max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .modules {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 760px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
            }

            .menu-group {
                margin-top: 15px;
            }

            .sidebar-note {
                display: none;
            }

            .topbar {
                padding: 15px 18px;
                flex-wrap: wrap;
            }

            .content {
                padding: 22px 16px;
            }

            .welcome {
                display: block;
            }

            .date-label {
                display: block;
                margin-top: 12px;
            }
        }

        @media (max-width: 520px) {
            .stats,
            .modules {
                grid-template-columns: 1fr;
            }

            .topbar h2 {
                font-size: 16px;
            }

            .admin-info span:last-child {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- THANH MENU BEN TRAI -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-mark">S</div>

            <div>
                <div class="brand-name">SportsHub</div>
                <div class="brand-caption">KHU VUC QUAN TRI</div>
            </div>
        </div>

        <nav>

            <div class="menu-group">
                <div class="menu-title">TỔNG QUAN</div>

                <a href="index.php" class="menu-link active">
                    <span class="menu-icon">▦</span>
                    Bảng điều khiển
                </a>
            </div>

            <div class="menu-group">
                <div class="menu-title">QUẢN LÝ DỮ LIỆU</div>

                <a href="quan_ly_tai_khoan.php" class="menu-link">
                    <span class="menu-icon">♙</span>
                    Tài khoản
                </a>

                <a href="sinh_vien.php" class="menu-link">
                    <span class="menu-icon">👨‍🎓</span>
                    Sinh viên
                </a>

                <a href="../sinh-vien/danh_sach_thanh_vien.php" class="menu-link">
                    <span class="menu-icon">♧</span>
                    Thành viên tham gia
                </a>

                <a href="mon_the_thao.php" class="menu-link">
                    <span class="menu-icon">⚽</span>
                    Môn thể thao
                </a>

                <a href="giai_dau.php" class="menu-link">
                    <span class="menu-icon">🏆</span>
                    Giải đấu
                </a>

                <a href="doi_tham_gia.php" class="menu-link">
                    <span class="menu-icon">⚑</span>
                    Đội tham gia
                </a>

                <a href="dang_ky_giai.php" class="menu-link">
                    <span class="menu-icon">▤</span>
                    Đăng ký giải
                    <?php if ($soDangKyChoDuyet > 0): ?>
                        <span class="pending-badge" aria-label="<?= $soDangKyChoDuyet ?> yêu cầu chờ duyệt">
                            <?= number_format($soDangKyChoDuyet) ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>

            <div class="menu-group">
                <div class="menu-title">THI ĐẤU</div>

                <a href="tran_dau.php" class="menu-link">
                    <span class="menu-icon">▦</span>
                    Lịch thi đấu
                </a>

                <a href="ket_qua.php" class="menu-link">
                    <span class="menu-icon">🥇</span>
                    Kết quả thi đấu
                </a>
            </div>

        </nav>

        <div class="sidebar-note">
            <strong>Khu vực quản trị</strong><br>
            Quản lý hoạt động của hệ thống giải thể thao sinh viên.
        </div>

    </aside>

    <!-- NOI DUNG CHINH -->
    <div class="main">

        <header class="topbar">

            <h2>Bảng điều khiển</h2>

            <div class="topbar-right">

                <a href="../index.php" class="home-link">
                    Xem trang chủ ↗
                </a>

                <div class="admin-info">
                    <div class="avatar">A</div>
                    <span><?= e($tenAdmin) ?></span>
                </div>

                <a href="dang_xuat.php" class="home-link">
                    Đăng xuất
                </a>

            </div>

        </header>

        <main class="content">

            <section class="welcome">

                <div>
                    <h1>Tổng quan hệ thống</h1>

                    <p>
                        Chào mừng <?= e($tenAdmin) ?> đến với khu vực quản trị SportsHub.
                        <br>
                        Theo dõi và quản lý hoạt động của giải thể thao sinh viên.
                    </p>
                </div>

                <div class="date-label">
                    Ngày truy cập: <?= date("d/m/Y") ?>
                </div>

            </section>

            <!-- CAC THE THONG KE -->
            <section class="stats">

                <div class="stat-card">
                    <div class="stat-top">
                        Tổng số sinh viên
                        <div class="stat-icon">♙</div>
                    </div>

                    <div class="stat-number">
                        <?= number_format($soSinhVien) ?>
                    </div>

                    <div class="stat-note">
                        Sinh viên trong hệ thống
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        Tổng số giải đấu
                        <div class="stat-icon">🏆</div>
                    </div>

                    <div class="stat-number">
                        <?= number_format($soGiaiDau) ?>
                    </div>

                    <div class="stat-note">
                        Các giải thể thao đã tạo
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        Đội tham gia
                        <div class="stat-icon">⚑</div>
                    </div>

                    <div class="stat-number">
                        <?= number_format($soDoi) ?>
                    </div>

                    <div class="stat-note">
                        Các đội thuộc những giải đấu
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        Trận đấu
                        <div class="stat-icon">⚽</div>
                    </div>

                    <div class="stat-number">
                        <?= number_format($soTran) ?>
                    </div>

                    <div class="stat-note">
                        Tổng số trận đã lên lịch
                    </div>
                </div>

            </section>

            <?php if ($soDangKyChoDuyet > 0): ?>
                <a class="pending-notice" href="dang_ky_giai.php">
                    <span>
                        Có <span class="pending-count"><?= number_format($soDangKyChoDuyet) ?></span>
                        yêu cầu đăng ký đang chờ duyệt.
                    </span>
                    <strong>Xem danh sách →</strong>
                </a>
            <?php endif; ?>

            <!-- CHUC NANG QUAN LY -->
            <section>

                <div class="section-heading">
                    <h2>Chức năng quản lý</h2>
                    <p>Các chức năng dành cho người quản trị hệ thống.</p>
                </div>

                <div class="modules">

                    <a href="quan_ly_tai_khoan.php" class="module">
                        <div class="module-icon">♙</div>
                        <div>
                            <div class="module-name">Quản lý tài khoản</div>
                            <div class="module-desc">Quản lý tài khoản và vai trò người dùng</div>
                        </div>
                    </a>

                    <a href="sinh_vien.php" class="module">
                        <div class="module-icon">♧</div>
                        <div>
                            <div class="module-name">Quản lý sinh viên</div>
                            <div class="module-desc">Quản lý hồ sơ sinh viên</div>
                        </div>
                    </a>

                    <a href="../sinh-vien/danh_sach_thanh_vien.php" class="module">
                        <div class="module-icon">♧</div>
                        <div>
                            <div class="module-name">Danh sách thành viên</div>
                            <div class="module-desc">Xem thành viên theo môn thể thao và đội</div>
                        </div>
                    </a>

                    <a href="mon_the_thao.php" class="module">
                        <div class="module-icon">⚽</div>
                        <div>
                            <div class="module-name">Quản lý môn thể thao</div>
                            <div class="module-desc">Danh sách các môn thể thao</div>
                        </div>
                    </a>

                    <a href="giai_dau.php" class="module">
                        <div class="module-icon">🏆</div>
                        <div>
                            <div class="module-name">Quản lý giải đấu</div>
                            <div class="module-desc">Thông tin và thời gian tổ chức giải</div>
                        </div>
                    </a>

                    <a href="doi_tham_gia.php" class="module">
                        <div class="module-icon">⚑</div>
                        <div>
                            <div class="module-name">Quản lý đội tham gia</div>
                            <div class="module-desc">Thông tin các đội trong từng giải</div>
                        </div>
                    </a>

                    <a href="dang_ky_giai.php" class="module">
                        <div class="module-icon">▤</div>
                        <div>
                            <div class="module-name">Quản lý đăng ký giải</div>
                            <div class="module-desc">Duyệt đăng ký và phân công đội</div>
                        </div>
                    </a>

                    <a href="tran_dau.php" class="module">
                        <div class="module-icon">📅</div>
                        <div>
                            <div class="module-name">Quản lý lịch thi đấu</div>
                            <div class="module-desc">Sắp xếp thời gian và các cặp đấu</div>
                        </div>
                    </a>

                    <a href="ket_qua.php" class="module">
                        <div class="module-icon">🥇</div>
                        <div>
                            <div class="module-name">Quản lý kết quả</div>
                            <div class="module-desc">Cập nhật điểm số các trận đấu</div>
                        </div>
                    </a>

                </div>

            </section>

            <!-- TRAN DAU SAP TOI -->
            <section class="table-card">

                <div class="section-heading">
                    <h2>Các trận đấu sắp diễn ra</h2>
                    <p>Danh sách 5 trận đấu gần nhất theo thời gian.</p>
                </div>

                <div class="table-wrap">

                    <table>
                        <thead>
                            <tr>
                                <th>Mã trận</th>
                                <th>Giải đấu</th>
                                <th>Hai đội thi đấu</th>
                                <th>Thời gian</th>
                                <th>Địa điểm</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if ($dsTran && $dsTran->num_rows > 0): ?>

                                <?php while ($tran = $dsTran->fetch_assoc()): ?>

                                    <tr>
                                        <td>TR<?= e($tran["MaTran"]) ?></td>

                                        <td><?= e($tran["TenGiai"]) ?></td>

                                        <td>
                                            <?= e($tran["TenDoi1"]) ?>
                                            -
                                            <?= e($tran["TenDoi2"]) ?>
                                        </td>

                                        <td>
                                            <?= date(
                                                "d/m/Y H:i",
                                                strtotime($tran["ThoiGian"])
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= e($tran["DiaDiem"] ?: "Chưa cập nhật") ?>
                                        </td>

                                        <td>
                                            <?php
                                            $trangThai = $tran["TrangThai"] ?? "";
                                            $tenTrangThai = "Chưa diễn ra";
                                            $classTrangThai = "status-wait";

                                            if ($trangThai === "Dang dien ra") {
                                                $tenTrangThai = "Đang diễn ra";
                                                $classTrangThai = "status-playing";
                                            } elseif ($trangThai === "Da ket thuc") {
                                                $tenTrangThai = "Đã kết thúc";
                                            }
                                            ?>

                                            <span class="status <?= $classTrangThai ?>">
                                                <?= e($tenTrangThai) ?>
                                            </span>
                                        </td>
                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="6" class="empty">
                                        Chưa có trận đấu sắp diễn ra.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>
                    </table>

                </div>

            </section>

            <div class="footer">
                © <?= date("Y") ?> SportsHub - Hệ thống quản lý giải thể thao sinh viên
            </div>

        </main>

    </div>

</div>

</body>
</html>

<?php
$conn->close();
?>
