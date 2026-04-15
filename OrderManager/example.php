<?php
require_once __DIR__ . '/vendor/autoload.php';

use YourNamespace\OrderManager;

$orderManager = new OrderManager();

echo "=== Управление заказами ===\n\n";

echo "1. Создание заказов:\n";
$id1 = $orderManager->createOrder(1500.50);
echo "    Создан заказ #{$id1} на сумму 1500.50 руб.\n";

$id2 = $orderManager->createOrder('2300.00');
echo "    Создан заказ #{$id2} на сумму 2300.00 руб.\n";

$id3 = $orderManager->createOrder(780.30);
echo "    Создан заказ #{$id3} на сумму 780.30 руб.\n";

$id4 = $orderManager->createOrder(4500);
echo "    Создан заказ #{$id4} на сумму 4500 руб.\n\n";

echo "2. Изменение статусов:\n";

$orderManager->setStatus($id1, 'в работе');
echo "    Заказ #{$id1} → статус 'в работе'\n";

$orderManager->setStatus($id2, 'завершенный');
echo "    Заказ #{$id2} → статус 'завершенный'\n";

$orderManager->setStatus($id3, 'в работе');
echo "    Заказ #{$id3} → статус 'в работе'\n\n";

$testStatus = 'НОВЫЙ';
$newOrders = $orderManager->getOrdersByStatus($testStatus);
echo "   Поиск заказов со статусом 'НОВЫЙ': найдено " . count($newOrders) . " шт.\n";
echo "   (Нестрогое сравнение 'НОВЫЙ' == 'новый' → " . ('НОВЫЙ' == 'новый' ? 'true' : 'false') . ")\n\n";

echo "3. Получение заказов по статусам:\n";

$newOrders = $orderManager->getOrdersByStatus('новый');
echo "   Новые заказы (" . count($newOrders) . " шт.):\n";
foreach ($newOrders as $order) {
    echo "     - Заказ #{$order['id']}: {$order['amount']} руб.\n";
}

$inProgressOrders = $orderManager->getOrdersByStatus('в работе');
echo "   Заказы в работе (" . count($inProgressOrders) . " шт.):\n";
foreach ($inProgressOrders as $order) {
    echo "     - Заказ #{$order['id']}: {$order['amount']} руб.\n";
}

$completedOrders = $orderManager->getOrdersByStatus('завершенный');
echo "   Завершенные заказы (" . count($completedOrders) . " шт.):\n";
foreach ($completedOrders as $order) {
    echo "     - Заказ #{$order['id']}: {$order['amount']} руб.\n";
}