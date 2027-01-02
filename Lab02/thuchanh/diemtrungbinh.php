
<?php
$sinhVien = [
    ["ten" => "Nguyễn Văn An", "diemQT" => 8, "diemThi" => 7],
    ["ten" => "Trần Thị Bình", "diemQT" => 7, "diemThi" => 8],
    ["ten" => "Lê Văn Cường", "diemQT" => 5, "diemThi" => 4],
    ["ten" => "Phạm Thị Dung", "diemQT" => 9, "diemThi" => 8],
    ["ten" => "Hoàng Minh Em", "diemQT" => 6, "diemThi" => 5],
    ["ten" => "Nguyễn Thị Hoa", "diemQT" => 4, "diemThi" => 3],
];

$diemCaoNhat = 0;
$diemThapNhat = 10;
$chuaDat = 0;

echo "<h2>BẢNG ĐIỂM SINH VIÊN</h2>";

echo "<table border='1' cellpadding='8'>";

echo "<tr>
        <th>Họ tên</th>
        <th>Điểm quá trình</th>
        <th>Điểm thi</th>
        <th>Điểm tổng kết</th>
        <th>Xếp loại</th>
      </tr>";

foreach ($sinhVien as $sv) {

    $diemTK = $sv["diemQT"] * 0.4 + $sv["diemThi"] * 0.6;

    if ($diemTK >= 8.5) {
        $xepLoai = "Giỏi";
    } elseif ($diemTK >= 7) {
        $xepLoai = "Khá";
    } elseif ($diemTK >= 5) {
        $xepLoai = "Trung bình";
    } else {
        $xepLoai = "Chưa đạt";
        $chuaDat++;
    }

    if ($diemTK > $diemCaoNhat) {
        $diemCaoNhat = $diemTK;
    }

    if ($diemTK < $diemThapNhat) {
        $diemThapNhat = $diemTK;
    }

    echo "<tr>";
    echo "<td>" . $sv["ten"] . "</td>";
    echo "<td>" . $sv["diemQT"] . "</td>";
    echo "<td>" . $sv["diemThi"] . "</td>";
    echo "<td>" . number_format($diemTK, 2) . "</td>";
    echo "<td>" . $xepLoai . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<p>Điểm cao nhất: " . number_format($diemCaoNhat, 2) . "</p>";
echo "<p>Điểm thấp nhất: " . number_format($diemThapNhat, 2) . "</p>";
echo "<p>Số sinh viên chưa đạt: " . $chuaDat . "</p>";

?>
