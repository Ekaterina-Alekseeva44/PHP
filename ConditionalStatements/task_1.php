<?php

$a = 2;
$b = 10 * rand(1, 3);
$result = $a * $b;
var_dump($a);
var_dump($b);

if ($result < 100) {
    echo "меньше 100";
} elseif ($result < 200) {
    echo "больше или равно 100, но меньше 200";
} else {
    echo "больше 199";
}






