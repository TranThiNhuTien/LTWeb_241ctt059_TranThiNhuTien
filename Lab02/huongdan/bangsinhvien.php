<?php
$danhSach = [
    "SV001" => ["ten" => "Nguyễn Văn An", "tuoi" => 20, "diem" => 8.5],
    "SV002" => ["ten" => "Trần Thị Bình", "tuoi" => 19, "diem" => 7.2],
    "SV003" => ["ten" => "Lê Minh Cường", "tuoi" => 21, "diem" => 9.1]
];

$tong = 0;
$stt = 1;

echo "<h3>Danh sách sinh viên</h3>";
echo "<table border='1' cellpadding='6' cellspacing='0'>";

echo "<tr>
        <th>STT</th>
        <th>Mã SV</th>
        <th>Họ tên</th>
        <th>Tuổi</th>
        <th>Điểm</th>
      </tr>";

foreach ($danhSach as $maSV => $sv) {
    echo "<tr>";
    echo "<td>$stt</td>";
    echo "<td>$maSV</td>";
    echo "<td>{$sv['ten']}</td>";
    echo "<td>{$sv['tuoi']}</td>";
    echo "<td>{$sv['diem']}</td>";
    echo "</tr>";

    $tong += $sv["diem"];
    $stt++;
}

echo "</table>";

$dtb = $tong / count($danhSach);

echo "<p>Điểm trung bình: " . number_format($dtb, 2) . "</p>";
?>