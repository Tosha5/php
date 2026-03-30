<?php
function sumOfSecondaryDiagonal(array $matrix): int|float
{
    if (empty($matrix)) {
        return 0;
    }

    $rows = count($matrix);

    foreach ($matrix as $row) {
        if (count($row) !== $rows) {
            throw new InvalidArgumentException(
                "Матрица должна быть квадратной. Ожидается {$rows} столбцов, получено " . count($row)
            );
        }
    }
    
    $sum = 0;

    for ($i = 0; $i < $rows; $i++) {
        $j = $rows - 1 - $i;
        $sum += $matrix[$i][$j];
    }
    
    return $sum;
}
$matrix1 = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];
$result1 = sumOfSecondaryDiagonal($matrix1);
echo "Матрица 3x3:\n";
echo "Побочная диагональ: 3, 5, 7\n";
echo "Сумма: {$result1}\n\n";

$matrix2 = [
    [1, 2, 3, 4],
    [5, 6, 7, 8],
    [9, 10, 11, 12],
    [13, 14, 15, 16]
];
$result2 = sumOfSecondaryDiagonal($matrix2);
echo "Матрица 4x4:\n";
echo "Побочная диагональ: 4, 7, 10, 13\n";
echo "Сумма: {$result2}\n\n";

$matrix3 = [
    [1.1, 2.2, 3.3],
    [4.4, 5.5, 6.6],
    [7.7, 8.8, 9.9]
];
$result3 = sumOfSecondaryDiagonal($matrix3);
echo "Матрица 3x3 (float):\n";
echo "Побочная диагональ: 3.3, 5.5, 7.7\n";
echo "Сумма: {$result3}\n\n";