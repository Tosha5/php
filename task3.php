<?php
function mergeUnique(array $a, array $b): array
{
    $result = [];

    foreach ($a as $value) {
        if (!isInArray($value, $result)) {
            $result[] = $value;
        }
    }

    foreach ($b as $value) {
        if (!isInArray($value, $result)) {
            $result[] = $value;
        }
    }
    
    return $result;
}

function isInArray($needle, array $haystack): bool
{
    foreach ($haystack as $value) {
        if ($needle === $value) {
            return true;
        }
    }
    return false;
}

function mergeUniqueAlt(array $a, array $b): array
{
    $result = [];

    $combined = [];
    foreach ($a as $value) {
        $combined[] = $value;
    }
    foreach ($b as $value) {
        $combined[] = $value;
    }

    foreach ($combined as $value) {
        $exists = false;
        foreach ($result as $existing) {
            if ($value === $existing) {
                $exists = true;
                break;
            }
        }
        if (!$exists) {
            $result[] = $value;
        }
    }
    
    return $result;
}

function mergeUniqueAssoc(array $a, array $b): array
{
    $result = [];

    foreach ($a as $key => $value) {
        $exists = false;
        foreach ($result as $existingValue) {
            if ($value === $existingValue) {
                $exists = true;
                break;
            }
        }
        if (!$exists) {
            $result[$key] = $value;
        }
    }

    foreach ($b as $key => $value) {
        $exists = false;
        foreach ($result as $existingValue) {
            if ($value === $existingValue) {
                $exists = true;
                break;
            }
        }
        if (!$exists) {
            $result[$key] = $value;
        }
    }
    
    return $result;
}

$a = [1, 2, 3, 4];
$b = [3, 4, 5, 6];
$result = mergeUnique($a, $b);
print_r($result);

$c = ['apple', 'banana', 'cherry'];
$d = ['banana', 'date', 'apple'];
$result2 = mergeUnique($c, $d);
print_r($result2);

$e = [1, '2', 3, 'hello'];
$f = [2, '3', 'hello', 'world'];
$result3 = mergeUnique($e, $f);
print_r($result3);

$g = [1, 1, 2, 3, 3];
$h = [2, 3, 4, 4, 5];
$result4 = mergeUnique($g, $h);
print_r($result4);

$i = ['a' => 1, 'b' => 2, 'c' => 3];
$j = ['d' => 2, 'e' => 3, 'f' => 4];
$result5 = mergeUniqueAssoc($i, $j);
print_r($result5);