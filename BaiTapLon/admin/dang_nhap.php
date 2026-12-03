
<?php
session_start();

// Nếu Admin đã đăng nhập thì chuyển đến bảng điều khiển
if (isset($_SESSION["VaiTro"]) && $_SESSION["VaiTro"] === "QuanLy") {
    header("Location: index.php");
    exit;
}

// Kết nối cơ sở dữ liệu dùng chung
require_once __DIR__ . "/../includes/ket_noi.php";

$thongBaoLoi = "";

// Tạo mã bảo vệ biểu mẫu
if (empty($_SESSION["csrf_admin"])) {
    $_SESSION["csrf_admin"] = bin2hex(random_bytes(32));
}

// XỬ LÝ ĐĂNG NHẬP
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $tenDangNhap = trim($_POST["ten_dang_nhap"] ?? "");
    $matKhau = $_POST["mat_khau"] ?? "";
    $csrfToken = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_admin"], $csrfToken)) {
        $thongBaoLoi = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";

    } elseif ($tenDangNhap === "" || $matKhau === "") {
        $thongBaoLoi = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.";

    } else {

        // Tìm tài khoản trong bảng TaiKhoan
        $sql = "SELECT MaTK, TenDangNhap, MatKhauHash, VaiTro, TrangThai
                FROM TaiKhoan
                WHERE TenDangNhap = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $tenDangNhap);
        $stmt->execute();

        $result = $stmt->get_result();
        $taiKhoan = $result->fetch_assoc();

        $stmt->close();

        // Kiểm tra tài khoản, vai trò và trạng thái
        if (
            $taiKhoan &&
            $taiKhoan["VaiTro"] === "QuanLy" &&
            (int)$taiKhoan["TrangThai"] === 1 &&
            password_verify($matKhau, $taiKhoan["MatKhauHash"])
        ) {

            // Tạo session mới sau khi đăng nhập
            session_regenerate_id(true);

            $_SESSION["MaTK"] = $taiKhoan["MaTK"];
            $_SESSION["TenDangNhap"] = $taiKhoan["TenDangNhap"];
            $_SESSION["VaiTro"] = $taiKhoan["VaiTro"];

            // Tạo mã CSRF mới
            $_SESSION["csrf_admin"] = bin2hex(random_bytes(32));

            // Chuyển đến trang quản trị
            header("Location: index.php");
            exit;

        } else {
            $thongBaoLoi = "Tên đăng nhập hoặc mật khẩu không chính xác, hoặc tài khoản không có quyền Admin.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Đăng nhập Admin | SportsHub</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 38px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(20, 55, 100, 0.09);
        }

        .logo {
            text-align: center;
            color: #1557d5;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #7a8798;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .admin-icon {
            width: 65px;
            height: 65px;
            background: #eaf1ff;
            color: #1557d5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 20px;
        }

        h2 {
            text-align: center;
            color: #203b66;
            font-size: 23px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #34445a;
            font-size: 14px;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            height: 47px;
            padding: 0 13px;
            border: 1px solid #d8e0eb;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #1557d5;
            box-shadow: 0 0 0 3px rgba(21, 87, 213, .08);
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 48px;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #64748b;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-login {
            width: 100%;
            height: 48px;
            background: #1557d5;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 7px;
        }

        .btn-login:hover {
            background: #1049b6;
        }

        .error-message {
            background: #fff0f0;
            color: #bb2525;
            border-radius: 8px;
            padding: 12px;
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 23px;
            color: #1557d5;
            text-decoration: none;
            font-size: 13px;
        }

        .back-home:hover {
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            margin-top: 27px;
            font-size: 11px;
            color: #9aa6b5;
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="logo">SportsHub</div>

    <p class="subtitle">Hệ thống quản lý giải thể thao sinh viên</p>

    <div class="admin-icon">🛡</div>

    <h2>Đăng nhập quản trị</h2>

    <?php if ($thongBaoLoi !== ""): ?>
        <div class="error-message">
            <?= htmlspecialchars($thongBaoLoi, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_admin"], ENT_QUOTES, "UTF-8") ?>">

        <div class="form-group">
            <label for="ten_dang_nhap">Tên đăng nhập</label>

            <input
                type="text"
                id="ten_dang_nhap"
                name="ten_dang_nhap"
                placeholder="Nhập tên đăng nhập Admin"
                autocomplete="username"
                required>
        </div>

        <div class="form-group">
            <label for="mat_khau">Mật khẩu</label>

            <div class="password-box">
                <input
                    type="password"
                    id="mat_khau"
                    name="mat_khau"
                    placeholder="Nhập mật khẩu"
                    autocomplete="current-password"
                    required>

                <button
                    type="button"
                    class="show-password"
                    onclick="hienMatKhau()">
                    Hiện
                </button>
            </div>
        </div>

        <button type="submit" class="btn-login">
            Đăng nhập Admin
        </button>

    </form>

    <a href="../index.php" class="back-home">
        ← Quay lại trang chủ SportsHub
    </a>

    <div class="footer">
        © 2026 SportsHub - Khu vực quản trị hệ thống
    </div>

</div>

<script>
function hienMatKhau() {
    const input = document.getElementById("mat_khau");
    const button = document.querySelector(".show-password");

    if (input.type === "password") {
        input.type = "text";
        button.textContent = "Ẩn";
    } else {
        input.type = "password";
        button.textContent = "Hiện";
    }
}
</script>

</body>
</html>
