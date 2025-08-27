<?php

$a = rand(1, 9);
$b = rand(1, 3);
$result = $a * $b;
$result += rand(0, 100);

switch (true) {
    case ($result >= 0 && $result < 100):
        echo "Больше или равно 0, но меньше 100";
        break;
    case ($result >= 100 && $result < 200):
        echo "Больше или равно 100, но меньше 200";
        break;
    case ($result >= 200 && $result < 300):
        echo "Больше или равно 200, но меньше 300";
        break; 
    default:  
        echo "Больше или равно 300";
        break;    
}

