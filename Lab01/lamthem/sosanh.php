<?php
echo "<h2>So sanh == va ===</h2>";

$a = 10;
$b = "10";

$c = true;
$d = 1;

$e = false;
$f = 0;

$g = null;
$h = "";

echo "<table border='1' cellpadding='10'>";

echo "<tr>
<th>Gia tri</th>
<th>==</th>
<th>===</th>
</tr>";

echo "<tr><td>10 va '10'</td>
<td>" . ($a == $b ? "True" : "False") . "</td>
<td>" . ($a === $b ? "True" : "False") . "</td></tr>";

echo "<tr><td>true va 1</td>
<td>" . ($c == $d ? "True" : "False") . "</td>
<td>" . ($c === $d ? "True" : "False") . "</td></tr>";

echo "<tr><td>false va 0</td>
<td>" . ($e == $f ? "True" : "False") . "</td>
<td>" . ($e === $f ? "True" : "False") . "</td></tr>";

echo "<tr><td>null va chuoi rong</td>
<td>" . ($g == $h ? "True" : "False") . "</td>
<td>" . ($g === $h ? "True" : "False") . "</td></tr>";

echo "</table>";

echo "<h3>Nhan xet</h3>";
echo "<p>Toan tu == chi so sanh gia tri.</p>";
echo "<p>Toan tu === so sanh ca gia tri va kieu du lieu.</p>";
echo "<p>Vi vay, === chat che hon ==.</p>";
?>