<?php
$soA = 15;
$soB = 5;
$phepToan = "+";

echo "<h2>May tinh PHP don gian</h2>";
if ($phepToan == "+") {
    $ketQua = $soA + $soB;
    echo "Ket qua: $ketQua";
} elseif ($phepToan == "-") {
    $ketQua = $soA - $soB;
    echo "Ket qua: $ketQua";
} elseif ($phepToan == "*") {
    $ketQua = $soA * $soB;
    echo "Ket qua: $ketQua";
} elseif ($phepToan == "/") {
    if ($soB == 0) {
        echo "Khong the chia cho 0";
    } else {
        $ketQua = $soA / $soB;
        echo "Ket qua: $ketQua";
    }
} else {
    echo "Phep toan khong hop le";
}
?>