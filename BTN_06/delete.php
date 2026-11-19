<?php
session_start();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function e($value)
{
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$conn = null;
$loi = "";
$thongBao = "";

if (empty($_SESSION["csrf_delete"])) {
    $_SESSION["csrf_delete"] = bin2hex(random_bytes(32));
}

try {
    $conn = new mysqli("localhost", "root", "", "QuanLyGiaiTheThao");
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $ex) {
    $loi = "Không thể kết nối MySQL: " . $ex->getMessage();
}

if ($conn && $_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST["csrf_token"] ?? "";
    $maMon = filter_var(
        $_POST["ma_mon"] ?? "",
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    if (!hash_equals($_SESSION["csrf_delete"], $token)) {
        $loi = "Yêu cầu không hợp lệ. Vui lòng tải lại trang.";
    } elseif ($maMon === false) {
        $loi = "Mã môn thể thao không hợp lệ.";
    } else {
        try {
            $stmt = $conn->prepare(
                "UPDATE MonTheThao
                 SET TrangThai = 0
                 WHERE MaMon = ? AND TrangThai = 1"
            );
            $stmt->bind_param("i", $maMon);
            $stmt->execute();

            if ($stmt->affected_rows !== 1) {
                $stmt->close();
                $loi = "Không tìm thấy môn thể thao đang hoạt động cần xóa.";
            } else {
                $stmt->close();
                header("Location: delete.php?deleted=1");
                exit;
            }
        } catch (mysqli_sql_exception $ex) {
            $loi = "Không thể cập nhật trạng thái môn thể thao: " . $ex->getMessage();
        }
    }
}

if (isset($_GET["deleted"]) && $_GET["deleted"] === "1") {
    $thongBao = "Đã chuyển môn thể thao sang trạng thái Đã xóa. Dữ liệu vẫn được giữ trong MySQL.";
}

$dsMon = null;

if ($conn) {
    try {
        $dsMon = $conn->query(
            "SELECT MaMon, TenMon, TrangThai
             FROM MonTheThao
             ORDER BY MaMon"
        );
    } catch (mysqli_sql_exception $ex) {
        $loi = "Không thể tải danh sách môn thể thao: " . $ex->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xóa mềm môn thể thao</title>
    <style>
        body {
            max-width: 760px;
            margin: 40px auto;
            padding: 0 16px;
            color: #263445;
            font-family: Arial, sans-serif;
        }

        h1 {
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px 8px;
            border-bottom: 1px solid #e4e9f0;
            text-align: left;
        }

        button {
            padding: 8px 12px;
            border: 0;
            border-radius: 5px;
            color: white;
            background: #b42323;
            cursor: pointer;
        }

        .status-active {
            color: #17653a;
        }

        .status-deleted {
            color: #697586;
        }
    </style>
</head>
<body>
    <h1>Xóa mềm môn thể thao</h1>
    <p>Môn thể thao đã xóa vẫn được lưu trong MySQL và có thể xem trong danh sách.</p>

    <?php if ($loi !== ""): ?>
        <div class="message error"><?= e($loi) ?></div>
    <?php endif; ?>

    <?php if ($thongBao !== ""): ?>
        <div class="message success"><?= e($thongBao) ?></div>
    <?php endif; ?>

    <?php if ($dsMon && $dsMon->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Mã môn</th>
                    <th>Tên môn</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($mon = $dsMon->fetch_assoc()): ?>
                    <?php $dangHoatDong = (int)$mon["TrangThai"] === 1; ?>
                    <tr>
                        <td>MT<?= e($mon["MaMon"]) ?></td>
                        <td><?= e($mon["TenMon"]) ?></td>
                        <td class="<?= $dangHoatDong ? "status-active" : "status-deleted" ?>">
                            <?= $dangHoatDong ? "Đang hoạt động" : "Đã xóa" ?>
                        </td>
                        <td>
                            <?php if ($dangHoatDong): ?>
                                <form
                                    method="post"
                                    action="delete.php"
                                    onsubmit="return confirm('Chuyển môn này sang trạng thái Đã xóa? Dữ liệu vẫn được giữ lại.');">
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e($_SESSION["csrf_delete"]) ?>">
                                    <input
                                        type="hidden"
                                        name="ma_mon"
                                        value="<?= e($mon["MaMon"]) ?>">
                                    <button type="submit">Xóa mềm</button>
                                </form>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php elseif ($dsMon): ?>
        <p>Chưa có môn thể thao nào trong hệ thống.</p>
    <?php endif; ?>

    <?php if ($conn): ?>
        <?php $conn->close(); ?>
    <?php endif; ?>
</body>
</html>