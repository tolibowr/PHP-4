<?php

declare(strict_types=1);

// Задание 4
// Выведи "Зима", "Весна", "Лето" или "Осень" в зависимости от номера месяца
// сделай чтобы была функция которая выполняет эту логику

function findMonth(int $month): string
{
    $result = match ($month) {
    12, 1, 2 => 'Зима',
    3, 4, 5 => 'Весна',
    6, 7, 8 => 'Лето',
    9, 10, 11 => 'Осень',
    default => 'Unknown'
};

return date('F', strtotime($month . 'month')) . ": $result";
}

$month = 3;

echo findMonth($month);

?>