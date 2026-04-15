<?php
require_once __DIR__ . '/vendor/autoload.php';
use NumberFilter\NumberFilter;

$filter = new NumberFilter();

$filter->addNumber(5);
$filter->addNumber(8);
$filter->addNumber(12);
$filter->addNumber(7);
$filter->addNumber(3);
$filter->addNumber(10);
$filter->addNumber(15);

echo "Все числа: " . implode(', ', $filter->getAll()) . "\n";
echo "Четные: " . implode(', ', $filter->getEven()) . "\n";
echo "Нечетные: " . implode(', ', $filter->getOdd()) . "\n";
echo "Больше 8: " . implode(', ', $filter->getGreaterThan(8)) . "\n";