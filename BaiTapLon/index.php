<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2864d2">
    <title>SportHub — Giải thể thao sinh viên</title>
    <style>
        :root {
            --blue: #2864d2;
            --blue-deep: #1d50b3;
            --pale-blue: #dce8ff;
            --white: #fff;
            --font: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            background: var(--blue);
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--white);
            background: var(--blue);
            font-family: var(--font);
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1518px, calc(100% - 120px));
            margin-inline: auto;
        }

        .header {
            position: relative;
            z-index: 2;
        }

        .nav {
            min-height: 64px;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 30px;
        }

        .brand {
            justify-self: start;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-size: 23px;
            font-weight: 900;
            letter-spacing: -1px;
            white-space: nowrap;
        }

        .brand-mark {
            width: 47px;
            height: 47px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            color: var(--blue-deep);
            background: var(--pale-blue);
            font-size: 24px;
            font-weight: 900;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 44px;
            font-size: 16px;
            font-weight: 750;
        }

        .nav-links a,
        .hero-more {
            transition: opacity .18s ease;
        }

        .nav-links a:hover,
        .hero-more:hover {
            opacity: .78;
        }

        .nav-cta,
        .hero-cta {
            min-height: 60px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 0 25px;
            border-radius: 13px;
            color: var(--blue-deep);
            background: var(--pale-blue);
            font-size: 16px;
            font-weight: 850;
            transition: transform .18s ease, background .18s ease;
        }

        .nav-cta {
            justify-self: end;
        }

        .nav-cta:hover,
        .hero-cta:hover {
            transform: translateY(-2px);
            background: #edf3ff;
        }

        .hero {
            position: relative;
            overflow: hidden;
            min-height: calc(100vh - 64px);
            display: flex;
            align-items: center;
            background:
                radial-gradient(ellipse at 79% 74%, rgba(114, 173, 255, .29), transparent 34%),
                var(--blue);
        }

        .hero::before {
            position: absolute;
            top: 18%;
            right: -9%;
            width: min(710px, 52vw);
            aspect-ratio: 1;
            border: 1px solid rgba(202, 222, 255, .15);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .hero-inner {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: 38px;
            padding-block: 70px 82px;
        }

        .hero-copy {
            position: relative;
            z-index: 2;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            margin: 0 0 35px;
            color: var(--pale-blue);
            font-size: 15px;
            font-weight: 850;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .eyebrow::before {
            width: 30px;
            height: 3px;
            background: currentColor;
            content: "";
        }

        h1 {
            max-width: 760px;
            margin: 0 0 25px;
            font-size: clamp(52px, 5.2vw, 84px);
            font-weight: 900;
            letter-spacing: -5px;
            line-height: 1.08;
        }

        h1 span {
            color: var(--pale-blue);
        }

        .description {
            max-width: 625px;
            margin: 0 0 40px;
            color: rgba(255, 255, 255, .86);
            font-size: 17px;
            line-height: 1.9;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 30px;
        }

        .hero-more {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            font-weight: 800;
        }

        .hero-more span {
            font-size: 20px;
        }

        .hero-art {
            position: relative;
            min-height: 490px;
            display: grid;
            place-items: center;
        }

        .orbit {
            position: absolute;
            width: min(460px, 100%);
            aspect-ratio: 1;
            border: 1px solid rgba(198, 221, 255, .2);
            border-radius: 50%;
        }

        .orbit::before,
        .orbit::after {
            position: absolute;
            border: 1px solid rgba(198, 221, 255, .16);
            border-radius: 50%;
            content: "";
        }

        .orbit::before {
            inset: 40px;
        }

        .orbit::after {
            inset: 80px;
        }

        .ball {
            position: relative;
            z-index: 1;
            width: min(335px, 68vw);
            aspect-ratio: 1;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: linear-gradient(145deg, #f3f6ff 3%, #dce7ff 58%, #b8cdf7 100%);
            box-shadow: 0 28px 85px rgba(14, 53, 131, .25);
        }

        .ball svg {
            width: 75%;
            height: 75%;
            overflow: visible;
        }

        .floating-card {
            position: absolute;
            right: -2px;
            bottom: 42px;
            z-index: 2;
            width: 304px;
            padding: 19px 22px 20px;
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 16px;
            background: var(--blue-deep);
            box-shadow: 0 18px 44px rgba(12, 49, 126, .22);
        }

        .floating-card small {
            display: block;
            margin-bottom: 12px;
            color: var(--pale-blue);
            font-size: 12px;
            font-weight: 850;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .live-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            margin-right: 8px;
            border: 4px solid rgba(220, 232, 255, .48);
            border-radius: 50%;
            background: var(--pale-blue);
            box-sizing: content-box;
            vertical-align: -2px;
        }

        .floating-card strong {
            font-size: 16px;
            font-weight: 800;
        }

        @media (max-width: 1050px) {
            .container {
                width: min(100% - 64px, 900px);
            }

            .nav-links {
                gap: 22px;
                font-size: 14px;
            }

            .hero-inner {
                grid-template-columns: 1fr .85fr;
                gap: 12px;
            }

            h1 {
                font-size: clamp(50px, 6vw, 68px);
                letter-spacing: -3.5px;
            }

            .hero-art {
                min-height: 390px;
            }

            .floating-card {
                right: -10px;
                width: 260px;
            }
        }

        @media (max-width: 700px) {
            .container {
                width: calc(100% - 36px);
            }

            .nav {
                min-height: 66px;
                grid-template-columns: 1fr auto;
                gap: 12px;
                padding-block: 9px;
            }

            .brand {
                gap: 8px;
                font-size: 18px;
            }

            .brand-mark {
                width: 39px;
                height: 39px;
                border-radius: 13px;
            }

            .nav-links {
                order: 3;
                grid-column: 1 / -1;
                justify-content: space-between;
                gap: 10px;
                padding-block: 11px 3px;
                border-top: 1px solid rgba(255, 255, 255, .19);
                font-size: 12px;
            }

            .nav-cta {
                min-height: 40px;
                padding-inline: 13px;
                border-radius: 10px;
                font-size: 12px;
            }

            .hero {
                min-height: calc(100vh - 112px);
            }

            .hero-inner {
                grid-template-columns: 1fr;
                gap: 0;
                padding-block: 48px 40px;
            }

            .eyebrow {
                margin-bottom: 24px;
                font-size: 11px;
            }

            .eyebrow::before {
                width: 23px;
            }

            h1 {
                max-width: 540px;
                margin-bottom: 18px;
                font-size: clamp(43px, 11vw, 64px);
                letter-spacing: -2.8px;
                line-height: 1.07;
            }

            .description {
                margin-bottom: 25px;
                font-size: 13px;
                line-height: 1.75;
            }

            .hero-actions {
                gap: 18px;
            }

            .hero-cta {
                min-height: 49px;
                padding-inline: 17px;
                font-size: 13px;
            }

            .hero-more {
                font-size: 12px;
            }

            .hero-art {
                min-height: 290px;
                margin-top: 22px;
            }

            .orbit {
                width: 270px;
            }

            .ball {
                width: 205px;
            }

            .floating-card {
                right: 0;
                bottom: 0;
                width: min(245px, 75%);
                padding: 14px 16px;
                border-radius: 13px;
            }

            .floating-card small {
                margin-bottom: 8px;
                font-size: 9px;
            }

            .floating-card strong {
                font-size: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container nav">
            <a class="brand" href="index.php" aria-label="SportHub - Trang chủ">
                <span class="brand-mark" aria-hidden="true">S</span>
                <span>SPORTHUB</span>
            </a>
            <nav class="nav-links" aria-label="Điều hướng chính">
                <a href="index.php">Trang chủ</a>
                <a href="sinh-vien/index.php">Sinh viên</a>
                <a href="admin/dang_nhap.php">Quản trị</a>
            </nav>
            <a class="nav-cta" href="sinh-vien/dang_nhap.php">Tham gia ngay <span aria-hidden="true">↗</span></a>
        </div>
    </header>

    <main>
        <section class="hero" id="hero">
            <div class="container hero-inner">
                <div class="hero-copy">
                    <p class="eyebrow">Sân chơi của sinh viên</p>
                    <h1>Bứt phá giới hạn.<br><span>Chạm tới vinh quang.</span></h1>
                    <p class="description">
                        Nơi đam mê thể thao gặp tinh thần đồng đội. Chọn môn yêu thích,
                        kết nối cùng bạn bè và tận hưởng mùa giải của riêng bạn.
                    </p>
                    <div class="hero-actions">
                        <a class="hero-cta" href="sinh-vien/index.php">
                            Khu vực sinh viên <span aria-hidden="true">→</span>
                        </a>
                        <a class="hero-more" href="admin/dang_nhap.php">
                            Khu vực quản trị <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </div>
                <div class="hero-art" aria-hidden="true">
                    <div class="orbit"></div>
                    <div class="ball">
                        <svg viewBox="0 0 220 220" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="110" cy="110" r="82" stroke="#5875A5" stroke-width="3"/>
                            <path d="M92 29L126 89L181 51M192 83L126 89L111 132L163 181M28 119L81 98L126 89M45 169L111 132L105 192M111 132L163 181M81 98L92 29M126 89L192 127L163 181M28 119L45 169" stroke="#5875A5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="floating-card">
                        <small><span class="live-dot"></span>Phong trào sinh viên</small>
                        <strong>Năng động · Kết nối · Bứt phá</strong>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>