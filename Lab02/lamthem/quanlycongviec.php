<?php
$congViec = [
    ["ten" => "Học PHP", "hoanThanh" => true],
    ["ten" => "Làm bài tập", "hoanThanh" => false],
    ["ten" => "Ôn bài Lab02", "hoanThanh" => true],
    ["ten" => "Đẩy code lên GitHub", "hoanThanh" => false]
];

echo "<h2>QUẢN LÝ CÔNG VIỆC</h2>";

$soHoanThanh = 0;
$soChuaHoanThanh = 0;

foreach ($congViec as $cv) {
    echo "Công việc: " . $cv["ten"] . " - ";

    if ($cv["hoanThanh"] == true) {
        echo "Đã hoàn thành <br>";
        $soHoanThanh++;
    } else {
        echo "Chưa hoàn thành <br>";
        $soChuaHoanThanh++;
    }
}

echo "<hr>";
echo "Số công việc đã hoàn thành: $soHoanThanh <br>";
echo "Số công việc chưa hoàn thành: $soChuaHoanThanh";
?>