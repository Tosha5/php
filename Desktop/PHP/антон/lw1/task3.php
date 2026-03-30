<?php
function determinePointPosition($x, $y): string {
    $x = (float)$x;
    $y = (float)$y;

    if ($x == 0.0 && $y == 0.0) {
        return "Точка находится в начале координат (0, 0)";
    }

    if ($y == 0.0) {
        return "Точка лежит на оси X (абсцисс)";
    }

    if ($x == 0.0) {
        return "Точка лежит на оси Y (ординат)";
    }

    if ($x > 0.0 && $y > 0.0) {
        return "Точка находится в I четверти";
    } elseif ($x < 0.0 && $y > 0.0) {
        return "Точка находится во II четверти";
    } elseif ($x < 0.0 && $y < 0.0) {
        return "Точка находится в III четверти";
    } else { // $x > 0.0 && $y < 0.0
        return "Точка находится в IV четверти";
    }
}

echo "=== Определение положения точки ===\n\n";

echo "Пример 1 (целые числа):\n";
$x = 5;
$y = 3;
echo "x = $x, y = $y\n";
echo determinePointPosition($x, $y) . "\n\n";

echo "Пример 2 (дробные числа):\n";
$x = -2.5;
$y = 4.7;
echo "x = $x, y = $y\n";
echo determinePointPosition($x, $y) . "\n\n";

echo "Пример 3 (на оси X):\n";
$x = -3;
$y = 0;
echo "x = $x, y = $y\n";
echo determinePointPosition($x, $y) . "\n\n";

echo "Пример 4 (на оси Y):\n";
$x = 0;
$y = 2;
echo "x = $x, y = $y\n";
echo determinePointPosition($x, $y) . "\n\n";

echo "Пример 5 (начало координат):\n";
$x = 0;
$y = 0;
echo "x = $x, y = $y\n";
echo determinePointPosition($x, $y) . "\n\n";

echo "Пример 6 (строковые числа):\n";
$x = "-1";
$y = "2";
echo "x = $x, y = $y\n";
echo determinePointPosition($x, $y) . "\n\n";

echo "Пример 7 (boolean):\n";
$x = true;  // true = 1
$y = false; // false = 0
echo "x = " . ($x ? 'true' : 'false') . ", y = " . ($y ? 'true' : 'false') . "\n";
echo determinePointPosition($x, $y) . "\n\n";
