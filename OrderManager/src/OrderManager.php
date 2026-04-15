<?php
namespace YourNamespace;

class OrderManager
{
    private array $orders = [];
    private int $nextId = 1;

    public function createOrder(float|int|string $amount): int
    {
        if (!is_numeric($amount)) {
            throw new \InvalidArgumentException('Amount must be a number');
        }
        
        $amount = $amount + 0;
        
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Amount must be greater than 0');
        }
        
        $orderId = $this->nextId++;
        
        $this->orders[$orderId] = [
            'id' => $orderId,
            'amount' => $amount,
            'status' => 'новый'
        ];
        
        return $orderId;
    }

    public function setStatus(int|string $id, string $status): bool
    {
        $id = $id + 0;
        if ($this->orders[$id] == null) {
            throw new \InvalidArgumentException("Order with ID {$id} not found");
        }

        $allowedStatuses = ['новый', 'в работе', 'завершенный'];
        
        $statusValid = false;
        foreach ($allowedStatuses as $allowed) {
            if ($status == $allowed) {
                $statusValid = true;
                break;
            }
        }
        
        if (!$statusValid) {
            throw new \InvalidArgumentException("Invalid status. Allowed: " . implode(', ', $allowedStatuses));
        }
        
        $this->orders[$id]['status'] = $status;
        return true;
    }

    public function getOrdersByStatus(string $status): array
    {
        $result = [];
        
        foreach ($this->orders as $order) {
            if ($order['status'] == $status) {
                $result[] = $order;
            }
        }
        
        return $result;
    }

    public function getAllOrders(): array
    {
        return array_values($this->orders);
    }

    public function getOrder(int|string $id): ?array
    {
        $id = $id + 0;

        if ($this->orders[$id] != null) {
            return $this->orders[$id];
        }
        
        return null;
    }

    public function getTotalAmountByStatus(string $status): float|int
    {
        $total = 0;
        $orders = $this->getOrdersByStatus($status);
        
        foreach ($orders as $order) {
            $total += $order['amount'];
        }
        
        return $total;
    }

    public function getNextId(): int
    {
        return $this->nextId;
    }

    public function getCountByStatus(string $status): int
    {
        return count($this->getOrdersByStatus($status));
    }
    public function getAllStatuses(): array
    {
        return ['новый', 'в работе', 'завершенный'];
    }
    public function orderExists(int|string $id): bool
    {
        $id = $id + 0;
        // Нестрогая проверка
        return $this->orders[$id] != null;
    }
}