<?php
function tinhTong($soA, $soB) {
    $ketQua = $soA + $soB;
    return $ketQua;
}

function tinhTongMang($mang) {
    $tong = 0;

    foreach ($mang as $so) {
        $tong += $so;
    }

    return $tong;
}
$x = 15;
$y = 25;
echo "Tổng của $x và $y là: " . tinhTong($x, $y) . "<br>";
$danhSachSo = [10, 20, 30, 40];
echo "Tổng mảng: " . tinhTongMang($danhSachSo);
?>