
<style>
    .section-heading {
        margin: 35px 0 22px;
    }

    .section-heading h2 {
        font-size: 25px;
        color: #172b4d;
        margin-bottom: 8px;
    }

    .section-heading p {
        color: #718096;
        font-size: 14px;
    }

    .module-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .module-card {
        display: block;
        padding: 25px;
        background: #ffffff;
        border: 1px solid #e5eaf2;
        border-radius: 14px;
        text-decoration: none;
        color: #26344a;
        transition: 0.25s;
    }

    .module-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(21, 87, 192, 0.12);
        border-color: #1557c0;
    }

    .module-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf1ff;
        color: #1557c0;
        border-radius: 12px;
        margin-bottom: 18px;
    }

    .module-icon svg {
        width: 27px;
        height: 27px;
    }

    .module-card h3 {
        font-size: 17px;
        margin-bottom: 10px;
        color: #172b4d;
    }

    .module-card p {
        font-size: 14px;
        color: #718096;
        line-height: 1.6;
    }

    .module-link {
        display: inline-block;
        margin-top: 17px;
        color: #1557c0;
        font-size: 13px;
        font-weight: bold;
    }

    .info-strip {
        margin-top: 30px;
        padding: 23px;
        background: #eaf1ff;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .info-strip h3 {
        color: #1557c0;
        margin-bottom: 7px;
    }

    .info-strip p {
        color: #52627a;
        font-size: 14px;
        line-height: 1.6;
    }

    .info-strip a {
        display: inline-block;
        padding: 11px 18px;
        background: #1557c0;
        color: white;
        text-decoration: none;
        border-radius: 7px;
        white-space: nowrap;
    }

    .sports-footer {
        margin-top: 40px;
        padding: 25px 0;
        text-align: center;
        color: #718096;
        font-size: 13px;
        border-top: 1px solid #e5eaf2;
    }

    @media (max-width: 850px) {
        .module-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 550px) {
        .module-grid {
            grid-template-columns: 1fr;
        }

        .info-strip {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<!-- Trung tâm quản lý -->
<section class="management-section">

    <div class="section-heading">
        <h2>Trung tâm quản lý</h2>
        <p>
            Lựa chọn chức năng để quản lý và theo dõi các hoạt động
            của giải thể thao sinh viên.
        </p>
    </div>

    <div class="module-grid">

        <!-- Quản lý sinh viên -->
        <a href="sinh_vien.php" class="module-card">
            <span class="module-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-9a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 9v-1.5a3.5 3.5 0 0 0-2.8-3.43M15 3.2a4 4 0 0 1 0 7.6"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round"/>
                </svg>
            </span>
            <h3>Quản lý sinh viên</h3>
            <p>
                Thêm, sửa, xóa và tìm kiếm thông tin sinh viên
                tham gia các giải đấu thể thao.
            </p>
            <span class="module-link">Truy cập chức năng →</span>
        </a>

        <!-- Quản lý môn thi -->
        <a href="mon_thi.php" class="module-card">
            <span class="module-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 3v18M3 12h18M5 5l14 14M19 5 5 19"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round"/>
                </svg>
            </span>
            <h3>Quản lý môn thi</h3>
            <p>
                Quản lý các môn thể thao được tổ chức trong
                giải đấu sinh viên.
            </p>
            <span class="module-link">Truy cập chức năng →</span>
        </a>

        <!-- Đăng ký đội -->
        <a href="doi_thi.php" class="module-card">
            <span class="module-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linejoin="round"/>
                    <path d="M9 12h6m-3-3v6"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round"/>
                </svg>
            </span>
            <h3>Quản lý đội thi</h3>
            <p>
                Tạo đội thi, cập nhật thành viên và quản lý
                danh sách các đội tham gia giải.
            </p>
            <span class="module-link">Truy cập chức năng →</span>
        </a>

        <!-- Lịch thi đấu -->
        <a href="lich_thi_dau.php" class="module-card">
            <span class="module-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="5" width="18" height="16" rx="2"
                    stroke="currentColor" stroke-width="1.8"/>
                    <path d="M16 3v4M8 3v4M3 10h18"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round"/>
                </svg>
            </span>
            <h3>Lịch thi đấu</h3>
            <p>
                Sắp xếp thời gian, địa điểm và theo dõi
                lịch thi đấu của các đội.
            </p>
            <span class="module-link">Truy cập chức năng →</span>
        </a>

        <!-- Kết quả -->
        <a href="forms/ketqua.php" class="module-card">
            <span class="module-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M8 4h8v4a4 4 0 0 1-8 0V4Zm4 8v5m-4 3h8m-4-3v3M8 6H4v2a4 4 0 0 0 4 4m8-6h4v2a4 4 0 0 1-4 4"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <h3>Quản lý kết quả</h3>
            <p>
                Cập nhật tỷ số, thành tích và kết quả
                thi đấu của các đội.
            </p>
            <span class="module-link">Truy cập chức năng →</span>
        </a>

        <!-- Địa điểm thi đấu -->
        <a href="forms/them_giaodau.php" class="module-card">
            <span class="module-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"
                    stroke="currentColor" stroke-width="1.8"/>
                    <circle cx="12" cy="10" r="2.5"
                    stroke="currentColor" stroke-width="1.8"/>
                </svg>
            </span>
            <h3>Địa điểm thi đấu</h3>
            <p>
                Quản lý sân vận động, nhà thi đấu và
                địa điểm tổ chức các môn thể thao.
            </p>
            <span class="module-link">Truy cập chức năng →</span>
        </a>

    </div>

    <!-- Thông tin hệ thống -->
    <div class="info-strip">
        <div>
            <h3>SportsHub - Hệ thống quản lý giải đấu</h3>
            <p>
                Hỗ trợ quản lý sinh viên, đội thi, môn thi,
                lịch thi đấu và kết quả giải thể thao sinh viên.
            </p>
        </div>

        <a href="sinh_vien.php">
         Sinh viên
        </a>
    </div>

</section>

<footer class="sports-footer">
    © 2026 SportsHub - Hệ thống quản lý giải thể thao sinh viên
</footer>

