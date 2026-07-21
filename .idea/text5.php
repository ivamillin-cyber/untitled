<?php


$textStorage = [];

function add(array &$storage, string $title, string $text): void
{
    $storage[] = [
        'title' => $title,
        'text' => $text
    ];
}

function remove(int $index, array &$storage): bool
{
    if (isset($storage[$index])) {
        unset($storage[$index]);

        $storage = array_values($storage);
        return true;
    }
    return false;
}

function edit(int $index, string $title, string $text, array &$storage): bool
{
    if (isset($storage[$index])) {
        $storage[$index]['title'] = $title;
        $storage[$index]['text'] = $text;
        return true;
    }
    return false;
}

echo "=== Добавляем два текста ===\n";
add($textStorage, 'Первый заголовок', 'Текст первого элемента');
add($textStorage, 'Второй заголовок', 'Текст второго элемента');

echo "Содержимое массива после добавления:\n";
print_r($textStorage);

echo "\n=== Удаляем элементы ===\n";
echo "Удаление элемента с индексом 0: ";
var_dump(remove(0, $textStorage));

echo "Удаление элемента с индексом 5: ";
var_dump(remove(5, $textStorage));

echo "\nСодержимое массива после удаления:\n";
print_r($textStorage);

echo "\n=== Редактируем элемент ===\n";
echo "Редактирование элемента с индексом 0: ";
var_dump(edit(0, 'Обновлённый заголовок', 'Обновлённый текст', $textStorage));

echo "\nСодержимое массива после редактирования:\n";
print_r($textStorage);

echo "\n=== Редактируем несуществующий элемент ===\n";
echo "Редактирование элемента с индексом 5: ";
var_dump(edit(5, 'Заголовок', 'Текст', $textStorage));

echo "\nИтоговое содержимое массива:\n";
print_r($textStorage);

