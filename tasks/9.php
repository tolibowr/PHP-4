<?php

declare(strict_types=1);

// Задание 9
// Выведи таблицу умножения от 1 до 10 для числа $n
// в консоли должна выводиться матрица размера n

$n = 7;

for ($row = 1; $row <= $n; $row++) {
    for ($col = 1; $col <= $n; $col++) {
        echo ($row * $col) . "\t";
    }
    echo PHP_EOL;
}

