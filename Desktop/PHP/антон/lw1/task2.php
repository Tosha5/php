<?php

declare(strict_types=1);
function calculateDiscount(float $sum): float {
    if ($sum >= 10000) {
        return $sum * 0.20;
    } elseif ($sum >= 5000) {
        return $sum * 0.10; 
    } else {
        return 0.0; 
    }
}
function calculateFinalPrice(float $sum): float {
    return $sum - calculateDiscount($sum);
}
$purchaseAmount = 7500.00;
$discountAmount = calculateDiscount($purchaseAmount);
$finalAmount = calculateFinalPrice($purchaseAmount);

echo "Сумма покупки: " . number_format($purchaseAmount, 2) . " руб.\n";
echo "Сумма скидки: " . number_format($discountAmount, 2) . " руб.\n";
echo "Итоговая сумма: " . number_format($finalAmount, 2) . " руб.\n";
echo "\n--- Тестовые случаи ---\n";
$testAmounts = [3000.00, 5000.00, 7500.00, 10000.00, 15000.00];

foreach ($testAmounts as $amount) {
    $final = calculateFinalPrice($amount);
    $discount = calculateDiscount($amount);
    $percent = $discount > 0 ? ($discount / $amount * 100) . '%' : '0%';
    
    echo "Сумма: " . number_format($amount, 2) . " руб. → ";
    echo "Скидка: " . $percent . " → ";
    echo "Итого: " . number_format($final, 2) . " руб.\n";
}