<?php
function isPalindrome(int $number): bool 
{
    $str = (string)$number;
    $reversed = strrev($str);
    if ($str === $reversed) {
        return true;
    } else {
        return false;
    }
}
$numbers = [12321, 12345, 1221, 123, 1, 0, -121];

foreach ($numbers as $num) {
    if (isPalindrome($num)) {
        echo "$num - это палиндром\n";
    } else {
        echo "$num - НЕ палиндром\n";
    }
}