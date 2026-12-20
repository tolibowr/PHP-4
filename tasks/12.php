<?php

declare(strict_types=1);

// Задание 12
// Найди сумму всех чисел в массиве
// прописать логику самостоятельно, а не через готовую функцию

$arr = [2, 4, 6, 8];
$result = null;

foreach ($arr as $item) {
    $result += $item;
}

echo $result;

?>