<?php
$query = $_SERVER["QUERY_STRING"] ?? "";
$url = "admin/giai_dau.php";

if ($query !== "") {
    $url .= "?" . $query;
}

header("Location: " . $url);
exit;
