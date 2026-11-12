 
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1359d8">
    <title>SportsHub | Quản lý giải thể thao sinh viên</title>
    <style>
        :root {
            color-scheme: light;
            --blue-950: #102b56;
            --blue-900: #153b75;
            --blue-700: #1359d8;
            --blue-600: #2471ef;
            --blue-100: #eaf2ff;
            --ink: #172b4d;
            --muted: #71809a;
            --line: #e8edf5;
            --surface: #ffffff;
            --background: #f5f8fd;
            --shadow: 0 12px 32px rgba(23, 55, 107, .07);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            color: var(--ink);
            background: var(--background);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            font-size: 15px;
            line-height: 1.6;
        }

        a { color: inherit; text-decoration: none; }

        .topbar {
            position: sticky;
            z-index: 5;
            top: 0;
            background: rgba(255, 255, 255, .96);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(12px);
        }

        .topbar-inner {
            width: min(1200px, calc(100% - 48px));
            min-height: 76px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
            color: var(--blue-950);
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            color: white;
            background: linear-gradient(145deg, #428bff, #1454d4);
            border-radius: 13px;
            box-shadow: 0 7px 16px rgba(31, 99, 220, .24);
        }

        .brand-mark svg { width: 23px; height: 23px; }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
        }

        .navbar a {
            padding: 9px 12px;
            color: #64728b;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 650;
            transition: color .18s ease, background .18s ease;
        }

        .navbar a:hover, .navbar a.active {
            color: var(--blue-700);
            background: var(--blue-100);
        }

        .page {
            width: min(1200px, calc(100% - 48px));
            margin: 34px auto 60px;
        }

        .hero {
            position: relative;
            overflow: hidden;
            min-height: 300px;
            padding: 42px 48px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            color: white;
            background:
                radial-gradient(ellipse at 86% 20%, rgba(119, 190, 255, .48), transparent 28%),
                radial-gradient(ellipse at 77% 110%, rgba(15, 45, 122, .65), transparent 36%),
                linear-gradient(115deg, #144bb1 0%, #1769df 55%, #3b94f4 100%);
            border-radius: 22px;
            box-shadow: 0 18px 38px rgba(28, 91, 190, .19);
        }

        .hero::after {
            position: absolute;
            right: 20%;
            bottom: -132px;
            width: 360px;
            height: 360px;
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 50%;
            box-shadow: 0 0 0 32px rgba(255, 255, 255, .035), 0 0 0 66px rgba(255, 255, 255, .03);
            content: "";
        }

        .hero-copy { position: relative; z-index: 1; max-width: 650px; }

        .eyebrow {
            margin: 0 0 12px;
            color: #d7e8ff;
            font-size: 12px;
            font-weight: 750;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .hero h1 {
            max-width: 620px;
            margin: 0;
            font-size: clamp(30px, 4vw, 43px);
            line-height: 1.16;
            letter-spacing: -1.5px;
        }

        .hero-description {
            max-width: 570px;
            margin: 14px 0 23px;
            color: #e5efff;
            font-size: 15px;
        }

        .hero-actions { display: flex; flex-wrap: wrap; gap: 11px; }

        .button {
            min-height: 44px;
            padding: 10px 17px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 750;
            transition: transform .18s ease, background .18s ease;
        }

        .button:hover { transform: translateY(-2px); }
        .button-light { color: var(--blue-700); background: white; }
        .button-ghost { color: white; border-color: rgba(255, 255, 255, .42); background: rgba(255, 255, 255, .1); }
        .button svg { width: 16px; height: 16px; }

        .hero-art {
            position: relative;
            z-index: 1;
            width: 205px;
            height: 205px;
            margin-right: 35px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            color: white;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 50%;
            background: rgba(255, 255, 255, .1);
            box-shadow: 0 0 0 19px rgba(255, 255, 255, .055), inset 0 0 42px rgba(255, 255, 255, .12);
        }

        .hero-art svg { width: 112px; height: 112px; filter: drop-shadow(0 11px 9px rgba(4, 33, 95, .25)); }

        .section-heading {
            margin: 35px 0 17px;
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
        }

        .section-heading h2 {
            margin: 0;
            color: var(--blue-950);
            font-size: 21px;
            letter-spacing: -.55px;
        }

        .section-heading p { margin: 4px 0 0; color: var(--muted); font-size: 13px; }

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
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 15px;
            box-shadow: 0 4px 14px rgba(24, 55, 100, .025);
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .module-card:hover {
            transform: translateY(-4px);
            border-color: #c9dcff;
            box-shadow: var(--shadow);
        }

        .module-icon {
            width: 43px;
            height: 43px;
            margin-bottom: 14px;
            display: grid;
            place-items: center;
            color: var(--blue-700);
            background: var(--blue-100);
            border-radius: 12px;
        }

        .module-icon svg { width: 21px; height: 21px; }
        .module-card h3 { margin: 0 0 6px; color: var(--blue-950); font-size: 15px; }
        .module-card p { margin: 0 0 17px; color: var(--muted); font-size: 13px; line-height: 1.55; }

        .module-link {
            margin-top: auto;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--blue-700);
            font-size: 12px;
            font-weight: 750;
        }

        .module-link svg { width: 14px; height: 14px; transition: transform .18s ease; }
        .module-link:hover svg { transform: translateX(3px); }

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
            color: var(--blue-700);
            background: white;
            border-radius: 11px;
        }

        .info-icon svg { width: 20px; height: 20px; }
        .info-strip h2 { margin: 0 0 2px; color: var(--blue-950); font-size: 14px; }
        .info-strip p { margin: 0; color: #627895; font-size: 12px; }

        footer {
            padding: 21px 24px;
            color: #8290a6;
            background: white;
            border-top: 1px solid var(--line);
            text-align: center;
            font-size: 12px;
        }

        footer p { margin: 2px 0; }
        footer strong { color: var(--blue-900); }

        @media (max-width: 900px) {
            .topbar-inner { width: min(100% - 32px, 720px); padding: 12px 0; align-items: flex-start; flex-direction: column; gap: 8px; }
            .navbar { width: 100%; justify-content: flex-start; overflow-x: auto; padding-bottom: 2px; }
            .navbar a { white-space: nowrap; }
            .page { width: min(100% - 32px, 720px); margin-top: 24px; }
            .hero { padding: 34px; }
            .hero-art { width: 155px; height: 155px; margin-right: 15px; }
            .hero-art svg { width: 88px; height: 88px; }
            .module-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 600px) {
            .topbar-inner { width: calc(100% - 28px); }
            .brand { font-size: 15px; }
            .page { width: calc(100% - 28px); margin: 18px auto 38px; }
            .hero { min-height: auto; padding: 28px 23px; border-radius: 17px; }
            .hero h1 { font-size: 31px; letter-spacing: -1px; }
            .hero-description { font-size: 13px; }
            .hero-art { display: none; }
            .section-heading { align-items: flex-start; flex-direction: column; margin-top: 29px; }
            .module-grid { grid-template-columns: 1fr; gap: 12px; }
            .module-card { min-height: auto; }
            .info-strip { align-items: flex-start; padding: 15px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="index.php" aria-label="SportsHub - Trang chủ">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2.8 19.8 7v10L12 21.2 4.2 17V7L12 2.8Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="m8 8.3 8 7.4M16.5 7.8l-1.1 3.4-3.1 1.1-1 3.4-3.7.7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>SportsHub</span>
            </a>
            <nav class="navbar" aria-label="Điều hướng chính">
                <a class="active" href="index.php" aria-current="page">Trang chủ</a>
                <a href="forms/dangky_sinhvien.php">Sinh viên</a>
                <a href="forms/them_monthi.php">Môn thể thao</a>
                <a href="forms/dangky_doi.php">Đội thi đấu</a>
                <a href="forms/lich_thidau.php">Lịch thi đấu</a>
                <a href="forms/ketqua.php">Kết quả</a>
                <a href="forms/them_giaodau.php">Giải đấu</a>
            </nav>
        </div>
    </header>

    <main class="page">
        <section class="hero" aria-labelledby="welcome-title">
            <div class="hero-copy">
                <p class="eyebrow">Nền tảng thể thao sinh viên</p>
                <h1 id="welcome-title">Cùng tạo nên những mùa giải đáng nhớ</h1>
                <p class="hero-description">
                    Quản lý giải đấu, đội thi và lịch thi đấu của nhà trường trên một nền tảng thống nhất, dễ theo dõi.
                </p>
                <div class="hero-actions">
                    <a class="button button-light" href="forms/them_giaodau.php">
                        Quản lý giải đấu
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a class="button button-ghost" href="forms/lich_thidau.php">Xem lịch thi đấu</a>
                </div>
            </div>
            <div class="hero-art" aria-hidden="true">
                <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="60" cy="60" r="44" stroke="currentColor" stroke-width="2.5"/>
                    <path d="m60 37 15.7 11.4-6 18.5H50.3l-6-18.5L60 37Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
                    <path d="m60 37 1-20m14.7 31.4 18.8-6.1M69.7 66.9l11.6 16m-31-16-11.6 16m5.6-34.5-18.8-6.1" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </div>
        </section>

        <section aria-labelledby="modules-title">
            <div class="section-heading">
                <div>
                    <h2 id="modules-title">Trung tâm quản lý</h2>
                    <p>Truy cập nhanh các chức năng của hệ thống</p>
                </div>
            </div>

            <div class="module-grid">
                <article class="module-card">
                    <span class="module-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-9a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 9v-1.5a3.5 3.5 0 0 0-2.8-3.43M15 3.2a4 4 0 0 1 0 7.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </span>
                    <h3>Quản lý sinh viên</h3>
                    <p>Lưu trữ thông tin và đăng ký tham gia giải của sinh viên.</p>
                    <a class="module-link" href="forms/dangky_sinhvien.php">Truy cập chức năng <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </article>

                <article class="module-card">
                    <span class="module-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 21 8l-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <h3>Quản lý môn thể thao</h3>
                    <p>Cập nhật danh sách các môn thể thao được tổ chức.</p>
                    <a class="module-link" href="forms/them_monthi.php">Truy cập chức năng <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </article>

                <article class="module-card">
                    <span class="module-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2m6.5-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-5.5a4 4 0 0 1 0 7.8M21 21v-2a4 4 0 0 0-3-3.87" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </span>
                    <h3>Quản lý đội thi đấu</h3>
                    <p>Đăng ký đội, đội trưởng và các thành viên tham gia.</p>
                    <a class="module-link" href="forms/dangky_doi.php">Truy cập chức năng <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </article>

                <article class="module-card">
                    <span class="module-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M16 3v4M8 3v4M3 10h18m-13 4h3m-3 3h7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </span>
                    <h3>Quản lý lịch thi đấu</h3>
                    <p>Sắp xếp thời gian, địa điểm và theo dõi các trận đấu.</p>
                    <a class="module-link" href="forms/lich_thidau.php">Truy cập chức năng <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </article>

                <article class="module-card">
                    <span class="module-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M5 20V9m7 11V4m7 16v-7M3 20h18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <h3>Quản lý kết quả</h3>
                    <p>Cập nhật tỷ số, kết quả và thành tích của các đội.</p>
                    <a class="module-link" href="forms/ketqua.php">Truy cập chức năng <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </article>

                <article class="module-card">
                    <span class="module-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M8 21h8m-4-4v4m-7-8a8 8 0 1 1 14 0c-1.3 1.4-2 2.5-2 4H9c0-1.5-.7-2.6-2-4Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 5v4m-4-2 2 2m6-2-2 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </span>
                    <h3>Quản lý giải đấu</h3>
                    <p>Tổ chức thông tin giải đấu và thời gian diễn ra.</p>
                    <a class="module-link" href="forms/them_giaodau.php">Truy cập chức năng <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </article>
            </div>
        </section>

        <aside class="info-strip">
            <span class="info-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M12 11v5m0-8h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </span>
            <div>
                <h2>Mọi hoạt động thể thao trong tầm tay</h2>
                <p>SportsHub hỗ trợ nhà trường quản lý các giải đấu sinh viên thuận tiện và khoa học.</p>
            </div>
        </aside>
    </main>

    <footer>
        <p><strong>SportsHub</strong> · Hệ thống quản lý giải thể thao sinh viên</p>
        <p>© 2026 - Bản quyền thuộc về nhà trường</p>
    </footer>
</body>
</html>
