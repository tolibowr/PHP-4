<?php

declare(strict_types=1);

// Задание 13
// Найди и выведи максимальное число
// прописать логику самостоятельно, а не через готовую функцию

$arr = [15, 3, 27, 8, 19];
$max = null;

foreach ($arr as $item) {
    if ($item > $max) {
        $max = $item;
    }
}

echo 'Max: ' . $max;

?>