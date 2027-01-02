
<?php
$sanPham = [
    ["ma" => "SP001", "ten" => "Bàn phím", "gia" => 500000, "soLuong" => 10],
    ["ma" => "SP002", "ten" => "Chuột máy tính", "gia" => 200000, "soLuong" => 3],
    ["ma" => "SP003", "ten" => "Màn hình", "gia" => 2500000, "soLuong" => 7],
    ["ma" => "SP004", "ten" => "Tai nghe", "gia" => 350000, "soLuong" => 4],
    ["ma" => "SP005", "ten" => "Lót chuột", "gia" => 50000, "soLuong" => 15]
];

$tongGiaTri = 0;

echo "<h2>DANH SÁCH SẢN PHẨM</h2>";

echo "<table border='1' cellpadding='8'>";

echo "<tr>
        <th>Mã SP</th>
        <th>Tên sản phẩm</th>
        <th>Đơn giá</th>
        <th>Số lượng tồn</th>
        <th>Thành tiền</th>
      </tr>";

foreach ($sanPham as $sp) {

    $thanhTien = $sp["gia"] * $sp["soLuong"];

    $tongGiaTri += $thanhTien;

    if ($sp["soLuong"] < 5) {
        echo "<tr style='background-color: #7da1d8;'>";
    } else {
        echo "<tr>";
    }

    echo "<td>" . $sp["ma"] . "</td>";
    echo "<td>" . $sp["ten"] . "</td>";
    echo "<td>" . number_format($sp["gia"]) . "</td>";
    echo "<td>" . $sp["soLuong"] . "</td>";
    echo "<td>" . number_format($thanhTien) . "</td>";

    echo "</tr>";
}

echo "</table>";

echo "<h3>Tổng giá trị tồn kho: "
    . number_format($tongGiaTri) . " VNĐ</h3>";
?>
