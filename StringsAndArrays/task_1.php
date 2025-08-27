<?php

$str = "Лето пришло";
$position = mb_strpos($str, ' ');
$position = mb_substr($str, 0, 4); 
echo "\n", $position;
$b = explode(" ", $str);
$c = $b[1];
echo "\n", $c;
