<?php
$diem = 8.5;
echo "<h2> xep loai hoc luc</h2>";
echo"diem trung binh: $diem<br>";
if ($diem>=8.0
){
    echo "xep loại gioi";

}elseif($diem>=6.5){
    echo "xep loại khá";

} elseif ($diem >= 5.0) {
    echo "Xep loai: Trung binh";
} else {
    echo "Xep loai: Yeu";
}
?>