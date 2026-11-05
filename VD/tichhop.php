<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$trangThai = 9;

if ($trangThai == 1) {
    echo "Mới tạo";
} elseif ($trangThai == 2) {
    echo "Đang xử lý";
} else {
    echo "Không xác định";
}
?>

      <?php
     $soluong=5;
     $i=1;
     while ($i  <=$soluong) {
        echo "công việc " . $i . "<br>";
        $i++;
       
     }
    ?>
</body>
</html>