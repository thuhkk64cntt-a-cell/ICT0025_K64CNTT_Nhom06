<?php
function hienThiAnToan($giaTri) {
    return htmlspecialchars($giaTri, ENT_QUOTES, 'UTF-8');
}

// Chỉ nhận chuỗi; bỏ qua giá trị không đúng kiểu.
$tuKhoa = isset($_GET['tu_khoa']) && is_string($_GET['tu_khoa'])
    ? trim($_GET['tu_khoa']) : '';
$ten = isset($_POST['ten_cv']) && is_string($_POST['ten_cv'])
    ? trim($_POST['ten_cv']) : '';
$daGuiPost = $_SERVER['REQUEST_METHOD'] === 'POST';

// Chỉ để quan sát; không dùng REQUEST để quyết định hành động.
$giaTriRequest = $_REQUEST['tu_khoa'] ?? $_REQUEST['ten_cv'] ?? null;
?>
<!doctype html>
<html lang="vi">
<head><meta charset="utf-8"><title>Thử form PHP</title></head>
<body>
    <h1>Thử GET và POST</h1>
    <form method="get" action="vi_du_form.php">
        <label>Từ khóa: <input type="text" name="tu_khoa"></label>
        <button type="submit">Tìm thử</button>
    </form>
    <p>GET nhận: <?= hienThiAnToan($tuKhoa) ?></p>

    <form method="post" action="vi_du_form.php">
        <label>Tên công việc: <input type="text" name="ten_cv"></label>
        <button type="submit">Gửi thử</button>
    </form>
    <?php if ($daGuiPost): ?>
        <?php if ($ten === ''): ?>
            <p>Vui lòng nhập tên công việc.</p>
        <?php else: ?>
            <p>POST nhận: <?= hienThiAnToan($ten) ?></p>
        <?php endif; ?>
    <?php endif; ?>

    <p>Quan sát REQUEST:
        <?= is_string($giaTriRequest) ? hienThiAnToan($giaTriRequest) : '(không có giá trị chuỗi)' ?>
    </p>
</body>
</html>

