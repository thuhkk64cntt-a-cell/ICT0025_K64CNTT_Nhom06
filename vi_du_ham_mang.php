<?php
function nhanTrangThai($ma) {
    if ($ma === 1) {
        return 'Mới tạo';
    }
    return 'Đang xử lý';
}

$congViec = [
    ['ten' => 'Đọc bài', 'trang_thai' => 1],
    ['ten' => 'Chạy ví dụ', 'trang_thai' => 2],
    ['ten' => 'Ghi câu hỏi', 'trang_thai' => 1],
];

foreach ($congViec as $viec) {
    echo htmlspecialchars($viec['ten'], ENT_QUOTES, 'UTF-8') . ' — ';
    echo htmlspecialchars(nhanTrangThai($viec['trang_thai']), ENT_QUOTES, 'UTF-8') . '<br>';
}
