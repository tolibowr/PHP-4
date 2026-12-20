<?php

declare(strict_types=1);

// Задание 10
// Выведи первые 10 чисел Фибоначчи: 0, 1, 1, 2, 3, 5, 8,

$n = 10;

$prev = 0;
$current = 1;

for ($i = 2; $i <= $n; $i++) {

    $newCurrent = $prev;
    $prev = $current + $prev;
    $current = $newCurrent;

    echo $current . '<br>';
}

?>