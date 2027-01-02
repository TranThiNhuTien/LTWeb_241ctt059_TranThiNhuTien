<?php
$sinhVien = [
    "Nguyễn Văn An",
    "Trần Thị Bình",
    "Lê Văn Cường",
    "Phạm Thị Dung",
    "Hoàng Minh Em"
];

echo "<h3>Danh sách sinh viên</h3>";
echo "<ul>";

foreach ($sinhVien as $ten) {
    echo "<li>" . htmlspecialchars($ten, ENT_QUOTES, "UTF-8") . "</li>";
}

echo "</ul>";
?>