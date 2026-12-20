<?php

declare(strict_types=1);

// Задание 14
// Сделай так, чтобы он стал [5, 4, 3, 2, 1]
// прописать логику самостоятельно, а не через готовую функцию

$arr = [11, 22, 33, 44, 55];
$arrCount = count($arr);
$array = [];

for ($i = 0; $i < $arrCount; $i++) {
    $array[] = $arr[$arrCount - $i - 1];
}


echo '<pre>';
print_r($array);
echo '</pre>';


?>