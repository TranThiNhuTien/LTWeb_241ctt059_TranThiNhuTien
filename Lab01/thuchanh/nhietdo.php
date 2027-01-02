<?php
$celsius = 37;

$fahrenheit = $celsius * 9 / 5 + 32;
$kelvin = $celsius + 273.15;

echo "<h2>Chuong trinh doi nhiet do</h2>";
echo "<p>Do C: " . $celsius . "</p>";
echo "<p>Do F: " . number_format($fahrenheit, 2) . "</p>";
echo "<p>Do K: " . number_format($kelvin, 2) . "</p>";
?>