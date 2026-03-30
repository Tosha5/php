<?php
function isArraySortedAscending(array $array): bool
{
    $length = count($array);

    if ($length <= 1) {
        return true;
    }

    for ($i = 1; $i < $length; $i++) {
        if ($array[$i] < $array[$i - 1]) {
            return false;
        }
    }

    return true;
}

$sortedInts = [1, 2, 3, 4, 5];
$result1 = isArraySortedAscending($sortedInts);
echo "Массив [1, 2, 3, 4, 5]: " . ($result1 ? "отсортирован" : "не отсортирован") . "\n";

$unsortedInts = [1, 3, 2, 4, 5];
$result2 = isArraySortedAscending($unsortedInts);
echo "Массив [1, 3, 2, 4, 5]: " . ($result2 ? "отсортирован" : "не отсортирован") . "\n";

$sortedFloats = [1.1, 2.2, 3.3, 4.4, 5.5];
$result3 = isArraySortedAscending($sortedFloats);
echo "Массив [1.1, 2.2, 3.3, 4.4, 5.5]: " . ($result3 ? "отсортирован" : "не отсортирован") . "\n";

$sortedStrings = ["apple", "banana", "cherry", "date"];
$result4 = isArraySortedAscending($sortedStrings);
echo "Массив ['apple', 'banana', 'cherry', 'date']: " . ($result4 ? "отсортирован" : "не отсортирован") . "\n";