
<?php
$ban = [
    "Tuấn" => 21,
    "Tú" => 19,
    "Tâm" => 22,
    "Tùng" => 20
];

function inMang($array) {
    echo "<h3>Danh sách bạn bè</h3>";

    foreach ($array as $ten => $tuoi) {
        echo "Tên: $ten - Tuổi: $tuoi <br>";
    }
}

function timTen($array, $ten) {
    return array_key_exists($ten, $array);
}

$tenCanTim = "Tâm";

echo "<h2>TÌM KIẾM TRÊN MẢNG</h2>";

if (timTen($ban, $tenCanTim)) {
    echo "Tìm thấy tên $tenCanTim trong danh sách!<br>";
} else {
    echo "Không tìm thấy tên $tenCanTim trong danh sách!<br>";
}

inMang($ban);
?>
