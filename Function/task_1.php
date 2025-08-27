<?php

$textStorage = [];
function add(string $title, string $text, array &$textStorage): void
{
    $textStorage[] = ['title' => $title, 'text' => $text];
}
add('Кафе', 'Пицца-Фабрика', $textStorage);
add('Кафе', 'PurPur', $textStorage);
$result = add('Кафе', 'Пицца-Фабрика', $textStorage);
echo ($result); 


function remove(int $i, array &$textStorage): bool
{
    if (isset($textStorage[$i])) {
        unset($textStorage[$i]);
        return true;
    }
    return false;
}

remove(0, $textStorage);
remove(5, $textStorage);
var_dump(remove(0, $textStorage));

function edit(int $i, string $newTitle = '', string $newText = '', array &$textStorage): bool
{
    if (isset($textStorage[$i])) {
        if ($newTitle !== '') {
            $textStorage[$i]['title'] = $newTitle;
        }
        if ($newText !== '') {
            $textStorage[$i]['text'] = $newText;
        }
        return true;
    }
    return false;
}
$resultEdit = edit(1, 'Ресторан', '', $textStorage);
var_dump($result);

edit(1, 'Ресторан', '', $textStorage);
print_r($textStorage);
edit(3, 'Ресторан', '', $textStorage);
print_r($textStorage);

