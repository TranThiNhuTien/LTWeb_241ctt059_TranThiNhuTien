
<?php
function laSoNguyenTo($n) {
    if ($n < 2) {
        return false;
    }

    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }

    return true;
}
// In các số nguyên tố từ 1 đến 100
echo "<h2>CÁC SỐ NGUYÊN TỐ TỪ 1 ĐẾN 100</h2>";

$dem = 0;

for ($n = 1; $n <= 100; $n++) {
    if (laSoNguyenTo($n)) {
        echo $n . " ";
        $dem++;

        if ($dem % 10 == 0) {
            echo "<br>";
        }
    }
}
// Hàm đếm số nguyên tố trong đoạn
function demSoNguyenTo($a, $b) {
    $dem = 0;

    for ($i = $a; $i <= $b; $i++) {
        if (laSoNguyenTo($i)) {
            $dem++;
        }
    }

    return $dem;
}
echo "<br><br>Số lượng số nguyên tố từ 1 đến 100: ";
echo demSoNguyenTo(1, 100);
?>
