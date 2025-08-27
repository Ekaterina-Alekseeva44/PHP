<?php

$list = [
    '1' => 'Напитки',
    '2' => 'Фрукты',
    '3' => 'Торты',
    '4' => 'Напитки',
    '5' => 'Торты',
];

$arrayLength = count($list);
echo $arrayLength;
$list2 = array_flip($list);
var_dump($list2);
$arrayLength2 = count($list2);
echo $arrayLength2;

if ($arrayLength != $arrayLength2) {
    echo "Размеры массивов не равны";
} else {
    echo "Размеры массивов равны";
}






