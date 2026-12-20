<?php

declare(strict_types=1);

// Задание 1
// Выведи "Чётное", если число чётное, иначе "Нечётное"
// сделай чтобы была функция которая выполняет эту логику

function checkNumber(int $number): string
{
    if ($number % 2 == 0) {
        return $number . ': Чётное' . '<br>';
    } else {
        return $number . ': Нечётное' . '<br>';
    }
}

$n = 7;

echo checkNumber($n);
