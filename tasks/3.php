<?php

declare(strict_types=1);

// Задание 3
// Найди и выведи максимальное число
// прописать логику самостоятельно, а не через готовый max()

$a = 12;
$b = 7;
$c = 20;
$max = null;

foreach ([$a, $b, $c] as $item) {
    if ($item > $max) {
        $max = $item;
    }
}

echo 'Max: ' . $max;

?>