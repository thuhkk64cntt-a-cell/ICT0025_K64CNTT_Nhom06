
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1359d8">
    <title>SportsHub | Quản lý giải thể thao sinh viên</title>

    <style>
        :root {
            --blue-950: #102b56;
            --blue-700: #1359d8;
            --blue-600: #2471ef;
            --blue-100: #eaf2ff;
            --ink: #172b4d;
            --muted: #71809a;
            --line: #e8edf5;
            --background: #f5f8fd;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: var(--ink);
            background: var(--background);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            font-size: 15px;
            line-height: 1.6;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* Thanh điều hướng */
        .topbar {
            position: sticky;
            z-index: 5;
            top: 0;
            background: rgba(255, 255, 255, .96);
            border-bottom: 1px solid var(--line);
        }

        .topbar-inner {
            width: min(1600px, calc(100% - 40px));
            min-height: 100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            flex-shrink: 0;
            color: var(--blue-950);
            font-size: 21px;
            font-weight: 800;
        }

        .brand-mark {
            width: 56px;
            height: 56px;
            display: grid;
            place-items: center;
            color: white;
            background: linear-gradient(145deg, #428bff, #1454d4);
            border-radius: 13px;
            box-shadow: 0 7px 16px rgba(31, 99, 220, .24);
        }

        .brand-mark svg {
            width: 23px;
            height: 23px;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
        }

        .navbar a {
            padding: 14px 16px;
            color: #64728b;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 650;
            transition: .18s;
        }

        .navbar a:hover,
        .navbar a.active {
            color: var(--blue-700);
            background: var(--blue-100);
        }

        /* Nội dung chính */
        .page {
            width: min(1600px, calc(100% - 40px));
            margin: 46px auto 60px;
        }

        /* Banner giới thiệu */
        .hero {
            position: relative;
            overflow: hidden;
            min-height: 460px;
            padding: 56px 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            color: white;

            background:
                radial-gradient(
                    ellipse at 86% 20%,
                    rgba(119, 190, 255, .48),
                    transparent 28%
                ),
                radial-gradient(
                    ellipse at 77% 110%,
                    rgba(15, 45, 122, .65),
                    transparent 36%
                ),
                linear-gradient(
                    115deg,
                    #144bb1 0%,
                    #1769df 55%,
                    #3b94f4 100%
                );

            border-radius: 30px;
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
            box-shadow:
                0 0 0 32px rgba(255, 255, 255, .035),
                0 0 0 66px rgba(255, 255, 255, .03);
            content: "";
        }

        .hero-copy {
            position: relative;
            z-index: 1;
            max-width: 800px;
        }

        .eyebrow {
            margin: 0 0 18px;
            color: #d7e8ff;
            font-size: 15px;
            font-weight: 750;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .hero h1 {
            max-width: 800px;
            margin: 0;
            font-size: clamp(38px, 4vw, 56px);
            line-height: 1.16;
            letter-spacing: -1.5px;
        }

        .hero-description {
            max-width: 760px;
            margin: 18px 0 30px;
            color: #e5efff;
            font-size: 18px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 11px;
        }

        .button {
            min-height: 58px;
            padding: 14px 23px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 750;
            transition: transform .18s ease;
        }

        .button:hover {
            transform: translateY(-2px);
        }

        .button-light {
            color: var(--blue-700);
            background: white;
        }

        .button-ghost {
            color: white;
            border-color: rgba(255, 255, 255, .42);
            background: rgba(255, 255, 255, .1);
        }

        .button svg {
            width: 16px;
            height: 16px;
        }

        /* Hình quả bóng bên phải */
        .hero-art {
            position: relative;
            z-index: 1;
            width: 275px;
            height: 275px;
            margin-right: 45px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            color: white;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 50%;
            background: rgba(255, 255, 255, .1);
            box-shadow:
                0 0 0 19px rgba(255, 255, 255, .055),
                inset 0 0 42px rgba(255, 255, 255, .12);
        }

        .hero-art svg {
            width: 145px;
            height: 145px;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .topbar-inner {
                width: calc(100% - 32px);
                padding: 12px 0;
                align-items: flex-start;
                flex-direction: column;
                gap: 8px;
            }

            .navbar {
                width: 100%;
                justify-content: flex-start;
                overflow-x: auto;
                padding-bottom: 2px;
            }

            .navbar a {
                white-space: nowrap;
            }

            .page {
                width: calc(100% - 32px);
                margin-top: 24px;
            }

            .hero {
                min-height: 400px;
                padding: 38px;
            }

            .hero-art {
                width: 175px;
                height: 175px;
                margin-right: 12px;
            }
        }

        @media (max-width: 600px) {
            .hero {
                min-height: auto;
                padding: 28px 23px;
            }

            .hero h1 {
                font-size: 31px;
            }

            .hero-art {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- PHẦN 1: THANH MENU -->
    <header class="topbar">
        <div class="topbar-inner">

            <a class="brand" href="index.php">
                <span class="brand-mark">
                    <svg viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2.8 19.8 7v10L12 21.2 4.2 17V7L12 2.8Z"
                              stroke="currentColor"
                              stroke-width="1.7"
                              stroke-linejoin="round"/>
                        <path d="m8 8.3 8 7.4M16.5 7.8l-1.1 3.4-3.1 1.1-1 3.4-3.7.7"
                              stroke="currentColor"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </span>

                <span>SportsHub</span>
            </a>

            <nav class="navbar">

                <a class="active" href="index.php">Trang chủ</a>

                <a href="forms/dangky_sinhvien.php">
                    Sinh viên
                </a>

                <a href="forms/them_monthi.php">
                    Môn thể thao
                </a>

                <a href="forms/dangky_doi.php">
                    Đội thi đấu
                </a>

                <a href="forms/lich_thidau.php">
                    Lịch thi đấu
                </a>

                <a href="forms/ketqua.php">
                    Kết quả
                </a>

                <a href="forms/them_giaodau.php">
                    Giải đấu
                </a>

            </nav>
        </div>
    </header>

    <!-- NỘI DUNG CHÍNH -->
    <main class="page">

        <!-- PHẦN 2: BANNER -->
        <section class="hero">

            <div class="hero-copy">

                <p class="eyebrow">
                    Nền tảng thể thao sinh viên
                </p>

                <h1>
                    Cùng tạo nên những mùa giải đáng nhớ
                </h1>

                <p class="hero-description">
                    Quản lý giải đấu, đội thi và lịch thi đấu của nhà trường
                    trên một nền tảng thống nhất, dễ theo dõi.
                </p>

                <div class="hero-actions">

                    <a class="button button-light"
                       href="quan_ly.php">

                        Quản lý

                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M5 12h14m-6-6 6 6-6 6"
                                  stroke="currentColor"
                                  stroke-width="2"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>

                    </a>

                    <a class="button button-ghost"
                       href="forms/lich_thidau.php">

                        Xem lịch thi đấu

                    </a>

                </div>
            </div>

            <!-- Hình quả bóng -->
            <div class="hero-art">

                <svg viewBox="0 0 120 120"
                     fill="none"
                     xmlns="http://www.w3.org/2000/svg">

                    <circle cx="60" cy="60" r="44"
                            stroke="currentColor"
                            stroke-width="2.5"/>

                    <path d="m60 37 15.7 11.4-6 18.5H50.3l-6-18.5L60 37Z"
                          stroke="currentColor"
                          stroke-width="2.5"
                          stroke-linejoin="round"/>

                    <path d="m60 37 1-20m14.7 31.4 18.8-6.1M69.7 66.9l11.6 16m-31-16-11.6 16m5.6-34.5-18.8-6.1"
                          stroke="currentColor"
                          stroke-width="2.5"
                          stroke-linecap="round"/>

                </svg>

            </div>

        </section>

    </main>

</body>
</html>


