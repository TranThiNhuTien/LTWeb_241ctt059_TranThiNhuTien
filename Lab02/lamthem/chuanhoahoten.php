<?php
$hoTen = "   nGuYeN   vAn   aN   ";

echo "Họ tên ban đầu: $hoTen <br>";

$hoTen = trim($hoTen);
$hoTen = strtolower($hoTen);
$hoTen = ucwords($hoTen);

echo "Họ tên sau khi chuẩn hóa: $hoTen";
?>