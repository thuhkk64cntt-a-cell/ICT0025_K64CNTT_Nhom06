<?php
session_start();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function e($value)
{
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$loi = "";
$thongBao = "";
$conn = null;
$maMon = 0;
$mon = null;
$dsMon = null;

if (empty($_SESSION["csrf_update"])) {
    $_SESSION["csrf_update"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $maMonNhap = filter_var(
        $_POST["ma_mon"] ?? "",
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );
} else {
    $maMonNhap = filter_var(
        $_GET["ma_mon"] ?? "",
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );
}

if ($maMonNhap !== false) {
    $maMon = (int)$maMonNhap;
}

try {
    $conn = new mysqli("localhost", "root", "", "QuanLyGiaiTheThao");
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $ex) {
    $loi = "Không thể kết nối MySQL: " . $ex->getMessage();
}

if ($conn && $_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST["csrf_token"] ?? "";
    $tenMon = trim($_POST["ten_mon"] ?? "");
    $moTa = trim($_POST["mo_ta"] ?? "");

    if (!hash_equals($_SESSION["csrf_update"], $token)) {
        $loi = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";
    } elseif ($maMon <= 0) {
        $loi = "Mã môn thể thao không hợp lệ.";
    } elseif ($tenMon === "") {
        $loi = "Vui lòng nhập tên môn thể thao.";
    } elseif (mb_strlen($tenMon, "UTF-8") > 100) {
        $loi = "Tên môn thể thao không được vượt quá 100 ký tự.";
    } else {
        try {
            $stmt = $conn->prepare(
                "UPDATE MonTheThao
                 SET TenMon = ?, MoTa = ?
                 WHERE MaMon = ? AND TrangThai = 1"
            );
            $stmt->bind_param("ssi", $tenMon, $moTa, $maMon);
            $stmt->execute();

            if ($stmt->affected_rows === 0) {
                $stmt->close();

                $stmtCheck = $conn->prepare(
                    "SELECT MaMon
                     FROM MonTheThao
                     WHERE MaMon = ? AND TrangThai = 1"
                );
                $stmtCheck->bind_param("i", $maMon);
                $stmtCheck->execute();
                $monConHoatDong = (bool)$stmtCheck->get_result()->fetch_assoc();
                $stmtCheck->close();

                if (!$monConHoatDong) {
                    $loi = "Không tìm thấy môn thể thao đang hoạt động cần sửa.";
                } else {
                    header("Location: Update.php?ma_mon=" . $maMon . "&updated=1");
                    exit;
                }
            } else {
                $stmt->close();
                header("Location: Update.php?ma_mon=" . $maMon . "&updated=1");
                exit;
            }
        } catch (mysqli_sql_exception $ex) {
            $loi = "Không thể cập nhật môn thể thao: " . $ex->getMessage();
        }
    }
}

if (isset($_GET["updated"]) && $_GET["updated"] === "1") {
    $thongBao = "Cập nhật môn thể thao thành công.";
}

if ($conn) {
    try {
        if ($maMon > 0) {
            $stmt = $conn->prepare(
                "SELECT MaMon, TenMon, MoTa
                 FROM MonTheThao
                 WHERE MaMon = ? AND TrangThai = 1"
            );
            $stmt->bind_param("i", $maMon);
            $stmt->execute();
            $mon = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$mon && $loi === "") {
                $loi = "Không tìm thấy môn thể thao đang hoạt động có mã này.";
            }
        }

        $dsMon = $conn->query(
            "SELECT MaMon, TenMon
             FROM MonTheThao
             WHERE TrangThai = 1
             ORDER BY MaMon"
        );
    } catch (mysqli_sql_exception $ex) {
        $loi = "Không thể tải dữ liệu môn thể thao: " . $ex->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật môn thể thao</title>
    <style>
        body {
            max-width: 760px;
            margin: 40px auto;
            padding: 0 16px;
            color: #263445;
            font-family: Arial, sans-serif;
        }

        h1, h2 {
            color: #173d78;
        }

        .message {
            margin: 16px 0;
            padding: 12px;
            border-radius: 6px;
        }

        .error {
            color: #8f1d1d;
            background: #ffebeb;
        }

        .success {
            color: #17653a;
            background: #e4f5eb;
        }

        label {
            display: block;
            margin: 14px 0 6px;
            font-weight: bold;
        }

        input, textarea {
            box-sizing: border-box;
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        button {
            margin-top: 16px;
            padding: 10px 16px;
            border: 0;
            border-radius: 6px;
            color: white;
            background: #1557d5;
            cursor: pointer;
        }

        ul {
            padding-left: 22px;
        }

        li {
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <h1>Cập nhật môn thể thao</h1>

    <?php if ($loi !== ""): ?>
        <div class="message error"><?= e($loi) ?></div>
    <?php endif; ?>

    <?php if ($thongBao !== ""): ?>
        <div class="message success"><?= e($thongBao) ?></div>
    <?php endif; ?>

    <?php if ($mon): ?>
        <h2>Đang sửa: <?= e($mon["TenMon"]) ?> (mã <?= e($mon["MaMon"]) ?>)</h2>
        <form method="post" action="Update.php?ma_mon=<?= e($maMon) ?>">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION["csrf_update"]) ?>">
            <input type="hidden" name="ma_mon" value="<?= e($maMon) ?>">

            <label for="ten_mon">Tên môn thể thao</label>
            <input
                type="text"
                id="ten_mon"
                name="ten_mon"
                maxlength="100"
                value="<?= e($mon["TenMon"]) ?>"
                required>

            <label for="mo_ta">Mô tả</label>
            <textarea id="mo_ta" name="mo_ta"><?= e($mon["MoTa"]) ?></textarea>

            <button type="submit">Lưu thay đổi</button>
            <a href="Update.php">Hủy</a>
        </form>
    <?php else: ?>
        <p>Chọn một môn thể thao bên dưới để mở biểu mẫu cập nhật.</p>
    <?php endif; ?>

    <h2>Danh sách môn đang hoạt động</h2>
    <?php if ($dsMon && $dsMon->num_rows > 0): ?>
        <ul>
            <?php while ($row = $dsMon->fetch_assoc()): ?>
                <li>
                    <a href="Update.php?ma_mon=<?= urlencode($row["MaMon"]) ?>">
                        MT<?= e($row["MaMon"]) ?> - <?= e($row["TenMon"]) ?>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>Chưa có môn thể thao đang hoạt động.</p>
    <?php endif; ?>

    <?php if ($conn): ?>
        <?php $conn->close(); ?>
    <?php endif; ?>
</body>
</html>
