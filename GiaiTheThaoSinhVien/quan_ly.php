 
<!-- Phần Trung tâm quản lý -->

<style>
    .section-heading {
        margin: 35px 0 17px;
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 16px;
    }

    .section-heading h2 {
        margin: 0;
        color: #102b56;
        font-size: 21px;
        letter-spacing: -.55px;
    }

    .section-heading p {
        margin: 4px 0 0;
        color: #71809a;
        font-size: 13px;
    }

    /* Danh sách chức năng */
    .module-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .module-card {
        min-height: 202px;
        padding: 21px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        background: #ffffff;
        border: 1px solid #e8edf5;
        border-radius: 15px;
        box-shadow: 0 4px 14px rgba(24, 55, 100, .025);
        transition: .2s;
    }

    .module-card:hover {
        transform: translateY(-4px);
        border-color: #c9dcff;
        box-shadow: 0 12px 32px rgba(23, 55, 107, .07);
    }

    .module-icon {
        width: 43px;
        height: 43px;
        margin-bottom: 14px;
        display: grid;
        place-items: center;
        color: #1359d8;
        background: #eaf2ff;
        border-radius: 12px;
    }

    .module-icon svg {
        width: 21px;
        height: 21px;
    }

    .module-card h3 {
        margin: 0 0 6px;
        color: #102b56;
        font-size: 15px;
    }

    .module-card p {
        margin: 0 0 17px;
        color: #71809a;
        font-size: 13px;
        line-height: 1.55;
    }

    .module-link {
        margin-top: auto;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #1359d8;
        font-size: 12px;
        font-weight: 750;
    }

    .module-link svg {
        width: 14px;
        height: 14px;
        transition: transform .18s ease;
    }

    .module-link:hover svg {
        transform: translateX(3px);
    }

    /* Khung thông tin cuối trang */
    .info-strip {
        margin-top: 21px;
        padding: 18px 21px;
        display: flex;
        align-items: center;
        gap: 15px;
        background: #edf4ff;
        border: 1px solid #dce9ff;
        border-radius: 14px;
    }

    .info-icon {
        width: 40px;
        height: 40px;
        flex: 0 0 auto;
        display: grid;
        place-items: center;
        color: #1359d8;
        background: white;
        border-radius: 11px;
    }

    .info-icon svg {
        width: 20px;
        height: 20px;
    }

    .info-strip h2 {
        margin: 0 0 2px;
        color: #102b56;
        font-size: 14px;
    }

    .info-strip p {
        margin: 0;
        color: #627895;
        font-size: 12px;
    }

    /* Chân trang */
    .sports-footer {
        padding: 21px 24px;
        color: #8290a6;
        background: white;
        border-top: 1px solid #e8edf5;
        text-align: center;
        font-size: 12px;
    }

    .sports-footer p {
        margin: 2px 0;
    }

    .sports-footer strong {
        color: #153b75;
    }

    @media (max-width: 900px) {
        .module-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .module-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .module-card {
            min-height: auto;
        }

        .info-strip {
            align-items: flex-start;
            padding: 15px;
        }
    }
</style>

<!-- Tiêu đề trung tâm quản lý -->
<section id="management" aria-labelledby="modules-title">

    <div class="section-heading">
        <div>
            <h2 id="modules-title">Trung tâm quản lý</h2>
            <p>Truy cập nhanh các chức năng của hệ thống</p>
        </div>
    </div>

    <!-- Các chức năng quản lý -->
    <div class="module-grid">

        <!-- Quản lý sinh viên -->
        <article class="module-card">

            <span class="module-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-9a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 9v-1.5a3.5 3.5 0 0 0-2.8-3.43M15 3.2a4 4 0 0 1 0 7.6"
                          stroke="currentColor" stroke-width="1.8"
                          stroke-linecap="round"/>
                </svg>
            </span>

            <h3>Quản lý sinh viên</h3>

            <p>Lưu trữ thông tin và đăng ký tham gia giải của sinh viên.</p>

            <a class="module-link" href="forms/dangky_sinhvien.php">
                Truy cập chức năng
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M5 12h14m-6-6 6 6-6 6"
                          stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>

        </article>

        <!-- Quản lý môn thể thao -->
        <article class="module-card">

            <span class="module-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 3 21 8l-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5"
                          stroke="currentColor" stroke-width="1.8"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>

            <h3>Quản lý môn thể thao</h3>

            <p>Cập nhật danh sách các môn thể thao được tổ chức.</p>

            <a class="module-link" href="forms/them_monthi.php">
                Truy cập chức năng
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M5 12h14m-6-6 6 6-6 6"
                          stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>

        </article>

        <!-- Quản lý đội thi đấu -->
        <article class="module-card">

            <span class="module-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2m6.5-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-5.5a4 4 0 0 1 0 7.8M21 21v-2a4 4 0 0 0-3-3.87"
                          stroke="currentColor" stroke-width="1.8"
                          stroke-linecap="round"/>
                </svg>
            </span>

            <h3>Quản lý đội thi đấu</h3>

            <p>Đăng ký đội, đội trưởng và các thành viên tham gia.</p>

            <a class="module-link" href="forms/dangky_doi.php">
                Truy cập chức năng
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M5 12h14m-6-6 6 6-6 6"
                          stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>

        </article>

        <!-- Quản lý lịch thi đấu -->
        <article class="module-card">

            <span class="module-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="5" width="18" height="16" rx="2"
                          stroke="currentColor" stroke-width="1.8"/>
                    <path d="M16 3v4M8 3v4M3 10h18m-13 4h3m-3 3h7"
                          stroke="currentColor" stroke-width="1.8"
                          stroke-linecap="round"/>
                </svg>
            </span>

            <h3>Quản lý lịch thi đấu</h3>

            <p>Sắp xếp thời gian, địa điểm và theo dõi các trận đấu.</p>

            <a class="module-link" href="forms/lich_thidau.php">
                Truy cập chức năng
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M5 12h14m-6-6 6 6-6 6"
                          stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>

        </article>

        <!-- Quản lý kết quả -->
        <article class="module-card">

            <span class="module-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M5 20V9m7 11V4m7 16v-7M3 20h18"
                          stroke="currentColor" stroke-width="1.8"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>

            <h3>Quản lý kết quả</h3>

            <p>Cập nhật tỷ số, kết quả và thành tích của các đội.</p>

            <a class="module-link" href="forms/ketqua.php">
                Truy cập chức năng
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M5 12h14m-6-6 6 6-6 6"
                          stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>

        </article>

        <!-- Quản lý giải đấu -->
        <article class="module-card">

            <span class="module-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M8 21h8m-4-4v4m-7-8a8 8 0 1 1 14 0c-1.3 1.4-2 2.5-2 4H9c0-1.5-.7-2.6-2-4Z"
                          stroke="currentColor" stroke-width="1.8"
                          stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 5v4m-4-2 2 2m6-2-2 2"
                          stroke="currentColor" stroke-width="1.8"
                          stroke-linecap="round"/>
                </svg>
            </span>

            <h3>Quản lý giải đấu</h3>

            <p>Tổ chức thông tin giải đấu và thời gian diễn ra.</p>

            <a class="module-link" href="forms/them_giaodau.php">
                Truy cập chức năng
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M5 12h14m-6-6 6 6-6 6"
                          stroke="currentColor" stroke-width="2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>

        </article>

    </div>
</section>

<!-- Thông tin giới thiệu -->
<aside class="info-strip">

    <span class="info-icon">
        <svg viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="9"
                    stroke="currentColor" stroke-width="1.8"/>
            <path d="M12 11v5m0-8h.01"
                  stroke="currentColor" stroke-width="2"
                  stroke-linecap="round"/>
        </svg>
    </span>

    <div>
        <h2>Mọi hoạt động thể thao trong tầm tay</h2>

        <p>
            SportsHub hỗ trợ nhà trường quản lý các giải đấu sinh viên
            thuận tiện và khoa học.
        </p>
    </div>

</aside>

<!-- Chân trang -->
<footer class="sports-footer">

    <p>
        <strong>SportsHub</strong> ·
        Hệ thống quản lý giải thể thao sinh viên
    </p>

    <p>© 2026 - Bản quyền thuộc về nhà trường</p>

</footer>
