<?php
$sinhVien = [
    ["ten" => "Nguyễn Văn An", "diem" => 8],
    ["ten" => "Trần Thị Bình", "diem" => 7],
    ["ten" => "Lê Văn Cường", "diem" => 4],
    ["ten" => "Phạm Thị Dung", "diem" => 9],
    ["ten" => "Hoàng Minh Em", "diem" => 5],
    ["ten" => "Nguyễn Thị Hoa", "diem" => 3]
];

$gioi = 0;
$kha = 0;
$trungBinh = 0;
$yeu = 0;
$dat = 0;

foreach ($sinhVien as $sv) {
    $diem = $sv["diem"];

    if ($diem >= 8) {
        $gioi++;
    } elseif ($diem >= 6.5) {
        $kha++;
    } elseif ($diem >= 5) {
        $trungBinh++;
    } else {
        $yeu++;
    }

    if ($diem >= 5) {
        $dat++;
    }
}

echo "<h2>THỐNG KÊ ĐIỂM SINH VIÊN</h2>";
echo "Số sinh viên Giỏi: $gioi <br>";
echo "Số sinh viên Khá: $kha <br>";
echo "Số sinh viên Trung bình: $trungBinh <br>";
echo "Số sinh viên Yếu: $yeu <br>";

$tyLe = ($dat / count($sinhVien)) * 100;

echo "Số sinh viên đạt: $dat <br>";
echo "Tỷ lệ sinh viên đạt: " . $tyLe . "%";
?>