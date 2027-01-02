<?php
$canNang = 60;
$chieuCao = 1.65;

$bmi = $canNang / ($chieuCao * $chieuCao);

echo "<h2>TINH CHI SO BMI</h2>";
echo "Can nang: $canNang kg <br>";
echo "Chieu cao: $chieuCao m <br>";
echo "Chi so BMI: " . number_format($bmi, 1) . "<br>";

if ($bmi < 18.5) {
    $xeploai = "Gay";
} elseif ($bmi < 25) {
    $xeploai = "Binh thuong";
} elseif ($bmi < 30) {
    $xeploai = "Thua can";
} else {
    $xeploai = "Beo phi";
}

echo "Phan loai: $xeploai";
?>