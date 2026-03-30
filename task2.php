<?php

function filterByPriceRange(array $products, float $min, float $max): array
{
    return array_filter($products, function($product) use ($min, $max) {
        return $product['price'] >= $min && $product['price'] <= $max;
    });
}
$products = [
    ['name' => 'Laptop', 'price' => 1000],
    ['name' => 'Mouse', 'price' => 25.5],
    ['name' => 'Keyboard', 'price' => 75.99],
    ['name' => 'Monitor', 'price' => 300],
];

$filtered = filterByPriceRange($products, 50, 200);
print_r($filtered);