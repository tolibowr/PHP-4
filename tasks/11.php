<?php

declare(strict_types=1);

// Задание 11
// Выведи все элементы массива
// $array = [1, 2, 3, 4, 5];

$array = [];

for ($i = 1; $i <= 5; $i++) {
    $array[] = $i;
}

foreach ($array as $item) {
    echo $item . '<br>';
}

?>