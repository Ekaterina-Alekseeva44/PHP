<?php

$list = [
    '1' => 'Напитки',
    '2' => 'Фрукты',
    '3' => 'Торты',
    '4' => 'Напитки',
    '5' => 'Торты',
];

$arrayLength = count($list);
echo $arrayLength;  //5
$list2 = array_flip($list);  //меняет местами ключи и значения
var_dump($list2);
$arrayLength2 = count($list2);
echo $arrayLength2; //3,т.к flip удалит повтор.значения ключей

if ($arrayLength != $arrayLength2) {
    echo "Размеры массивов не равны";
} else {
    echo "Размеры массивов равны";
}

$list3 = array_values($list2); 
var_dump($list3);
$list4[] = 'Шоколадки';
$list5 = array_merge($list4, $list);
$list6 = array_merge($list5, array_values($list));
var_dump($list6);











