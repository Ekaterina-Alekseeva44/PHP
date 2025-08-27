<?php

$list = [
    'a' => 'Розовый', 
    'b' => 'Сиреневый',
    'c' => 'Бежевый',
];

$list1 = array_keys($list);
$list2 = implode(' ', $list1);
echo $list2;

