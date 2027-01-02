<?php
$a = 1;
$b = -3;
$c = 2;

echo "<h2>GIẢI PHƯƠNG TRÌNH BẬC HAI</h2>";
echo "Phương trình: {$a}x² + {$b}x + {$c} = 0 <br>";

if ($a == 0) {
    if ($b == 0) {
        if ($c == 0) {
            echo "Phương trình có vô số nghiệm";
        } else {
            echo "Phương trình vô nghiệm";
        }
    } else {
        $x = -$c / $b;
        echo "Phương trình có nghiệm x = $x";
    }
} else {
    $delta = $b * $b - 4 * $a * $c;

    if ($delta < 0) {
        echo "Phương trình vô nghiệm";
    } elseif ($delta == 0) {
        $x = -$b / (2 * $a);
        echo "Phương trình có nghiệm kép x = $x";
    } else {
        $x1 = (-$b + sqrt($delta)) / (2 * $a);
        $x2 = (-$b - sqrt($delta)) / (2 * $a);

        echo "Nghiệm x1 = $x1 <br>";
        echo "Nghiệm x2 = $x2";
    }
}
?>