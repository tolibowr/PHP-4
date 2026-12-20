<?php

declare(strict_types=1);

// Задание 5
// В зависимости от оператора выведи результат операции $a и $b
// Возможные значения: '+', '-', '*', '/'

$a = 10;
$b = 0;
$operator = '/'; 

$item = match ($operator) {
    '+' => $a + $b,
    '-' => $a - $b,
    '*' => $a * $b,
    '/' => ($b != 0) ? ($a / $b) : "Не делиться на $b!",
    default => 'Unknown'
};

echo "$a $operator $b = $item";

?>