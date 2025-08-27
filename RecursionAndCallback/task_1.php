<?php

$searchRoot = 'test_search';
$searchName = 'test.txt';
$searchResult = [];

function findFile(string $searchRoot, string $searchName, array &$searchResult): void
{
    $files = scandir($searchRoot);
    foreach ($files as $file) {
        $fullPath = $searchRoot . DIRECTORY_SEPARATOR . $file;;

        if (is_dir($fullPath)) {
            if ($file !== '.' && $file !== '..') {
                findFile($fullPath, $searchName, $searchResult);
            }
        } else {
            if ($file === $searchName) {
                $searchResult[] = $fullPath;
            }
        }
    }
}

findFile($searchRoot, $searchName, $searchResult);

$searchResult = array_filter($searchResult, function($file) {
    return filesize($file) > 0;
});

if (empty($searchResult)) {
    echo 'Поиск не дал результатов';
} else {
    print_r($searchResult);
}

