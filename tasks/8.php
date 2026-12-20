<?php

declare(strict_types=1);

// Задание 8
// Вычисли 5! = 5 * 4 * 3 * 2 * 1

$n = 5;

for ($a = 1, $i = 2; $i <= $n; $i++) {
    echo $a *= $i . "<br>";
}

?>