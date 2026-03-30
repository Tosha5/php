<?php
function isZigzag(array $array): bool
{
    $length = count($array);
    if ($length < 2) {
        return false;
    }

    foreach ($array as $index => $value) {
        if (!is_numeric($value)) {
            throw new InvalidArgumentException(
                "Элемент с индексом {$index} не является числом: " . gettype($value)
            );
        }
    }

    $expectIncrease = $array[1] > $array[0];

    if ($array[1] == $array[0]) {
        return false;
    }

    for ($i = 1; $i < $length - 1; $i++) {
        $current = $array[$i];
        $next = $array[$i + 1];
        if ($current == $next) {
            return false;
        }
        if ($expectIncrease) {
            if ($next <= $current) {
                return false;
            }
        } else {
            if ($next >= $current) {
                return false;
            }
        }
        $expectIncrease = !$expectIncrease;
    }
    
    return true;
}

$array1 = [1, 3, 2, 4, 3, 5, 4];
$result1 = isZigzag($array1);
echo "Массив: [" . implode(', ', $array1) . "]\n";
echo "Результат: " . ($result1 ? "является зигзагом " : "не является зигзагом ") . "\n\n";

$array2 = [5, 3, 4, 2, 3, 1, 2];
$result2 = isZigzag($array2);
echo "Массив: [" . implode(', ', $array2) . "]\n";
echo "Результат: " . ($result2 ? "является зигзагом " : "не является зигзагом ") . "\n\n";

$array3 = [1, 2, 2, 3, 4];
$result3 = isZigzag($array3);
echo "Массив: [" . implode(', ', $array3) . "]\n";
echo "Результат: " . ($result3 ? "является зигзагом " : "не является зигзагом ") . "\n\n";
