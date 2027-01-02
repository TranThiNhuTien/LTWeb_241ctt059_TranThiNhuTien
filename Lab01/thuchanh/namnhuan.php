<?php
$nam = 2024;
echo "<h2> kiem tra năm nhuan</h2>";
echo "nam can kiem tra :$nam<br>";
if(($nam % 400 == 0)||($nam % 4== 0 && $nam % 100 !=0)){
echo "Nam$nam la nam nhuan";

} else{
    echo"Nam$nam khong phai la nam nhuan";
}
?>